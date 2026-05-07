<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function pos()
    {
        $title = 'Point of Sales';
        $products = Product::query()
            ->where('status', 'active')
            ->select(['id', 'sku', 'barcode', 'name', 'price', 'stock'])
            ->orderBy('name')
            ->get();

        return view('admin/points_of_sale', compact('title', 'products'));
    }

    public function index()
    {
        $title = 'Penjualan';
        return view('admin/sales', compact('title'));
    }

    public function history()
    {
        $title = 'Transaction History';
        return view('admin/transaction_history', compact('title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'redeem_points' => 'nullable|integer|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,qris',
            'member_id' => 'nullable|string|exists:members,id',
        ]);

        $sale = DB::transaction(function () use ($validated) {
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->unique()
                ->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $details = [];
            $movementRows = [];
            $subtotal = 0;
            $member = null;

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);
                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak valid.',
                    ]);
                }

                $qty = (int) $item['quantity'];
                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk {$product->name} tidak mencukupi.",
                    ]);
                }

                $lineSubtotal = $qty * (float) $product->price;
                $subtotal += $lineSubtotal;

                $details[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $lineSubtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $stockBefore = (int) $product->stock;
                $stockAfter = $stockBefore - $qty;

                $movementRows[] = [
                    'product_id' => $product->id,
                    'direction' => 'out',
                    'source_type' => 'sale',
                    'source_id' => null,
                    'reference_number' => null,
                    'quantity' => $qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'movement_date' => now(),
                    'user_id' => auth()->id(),
                    'notes' => 'Penjualan POS',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $product->stock = $stockAfter;
                $product->save();
            }

            $manualDiscount = (int) min((float) ($validated['discount'] ?? 0), $subtotal);
            $redeemPoints = (int) ($validated['redeem_points'] ?? 0);
            $pointDiscountAmount = 0;

            if (!empty($validated['member_id'])) {
                $member = Member::query()->lockForUpdate()->find($validated['member_id']);
            }

            if ($redeemPoints > 0 && !$member) {
                throw ValidationException::withMessages([
                    'member_id' => 'Redeem poin memerlukan member yang valid.',
                ]);
            }

            if ($redeemPoints > 0) {
                if ($redeemPoints % 10 !== 0) {
                    throw ValidationException::withMessages([
                        'redeem_points' => 'Poin yang ditukar harus kelipatan 10.',
                    ]);
                }

                if ($redeemPoints > (int) $member->points) {
                    throw ValidationException::withMessages([
                        'redeem_points' => 'Poin member tidak mencukupi.',
                    ]);
                }

                $maxRedeemablePoints = (int) floor(max(0, $subtotal - $manualDiscount) / 1000) * 10;
                if ($redeemPoints > $maxRedeemablePoints) {
                    throw ValidationException::withMessages([
                        'redeem_points' => 'Poin yang ditukar melebihi batas diskon transaksi.',
                    ]);
                }

                $pointDiscountAmount = (int) (($redeemPoints / 10) * 1000);
            }

            $totalAmount = $subtotal - $manualDiscount - $pointDiscountAmount;
            $paidAmount = (float) $validated['paid_amount'];

            if ($paidAmount < $totalAmount) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Uang dibayar belum mencukupi total transaksi.',
                ]);
            }

            $pointsEarned = $member ? (int) floor($totalAmount / 10000) : 0;

            $sale = Sale::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'sale_date' => now(),
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'] ?? null,
                'total_amount' => $totalAmount,
                'manual_discount' => $manualDiscount,
                'points_redeemed' => $redeemPoints,
                'point_discount_amount' => $pointDiscountAmount,
                'points_earned' => $pointsEarned,
                'paid_amount' => $paidAmount,
                'change_amount' => $paidAmount - $totalAmount,
                'payment_method' => $validated['payment_method'],
            ]);

            if ($member) {
                $member->points = ((int) $member->points - $redeemPoints) + $pointsEarned;
                $member->level = $this->determineMemberLevel((int) $member->points);
                $member->save();
            }

            foreach ($details as &$detail) {
                $detail['sale_id'] = $sale->id;
            }
            unset($detail);

            DB::table('sale_details')->insert($details);

            foreach ($movementRows as &$movementRow) {
                $movementRow['source_id'] = $sale->id;
                $movementRow['reference_number'] = $sale->invoice_number;
            }
            unset($movementRow);

            DB::table('stock_movements')->insert($movementRows);

            return $sale;
        });

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'sale_id' => $sale->id,
            'invoice_number' => $sale->invoice_number,
            'total_amount' => (float) $sale->total_amount,
            'manual_discount' => (int) $sale->manual_discount,
            'points_redeemed' => (int) $sale->points_redeemed,
            'point_discount_amount' => (int) $sale->point_discount_amount,
            'points_earned' => (int) $sale->points_earned,
            'paid_amount' => (float) $sale->paid_amount,
            'change_amount' => (float) $sale->change_amount,
            'receipt_url' => route('sales.receipt', $sale->id),
        ], 201);
    }

    public function data(Request $request)
    {
        $query = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->select([
                'products.name as product_name',
                'sale_details.quantity',
                'sale_details.subtotal as total_price',
                'sales.sale_date',
            ]);

        if ($request->filled('date_from')) {
            $dateFrom = Carbon::parse($request->date_from)->startOfDay();
            $query->where('sales.sale_date', '>=', $dateFrom);
        }

        if ($request->filled('date_to')) {
            $dateTo = Carbon::parse($request->date_to)->endOfDay();
            $query->where('sales.sale_date', '<=', $dateTo);
        }

        $sales = $query->orderByDesc('sales.sale_date')->get();

        return datatables()
            ->of($sales)
            ->addIndexColumn()
            ->editColumn('total_price', function ($sale) {
                return number_format((float) $sale->total_price, 0, ',', '.');
            })
            ->editColumn('sale_date', function ($sale) {
                return Carbon::parse($sale->sale_date)->format('d-m-Y H:i');
            })
            ->make(true);
    }

    public function historyData(Request $request)
    {
        $query = Sale::query()
            ->with(['user', 'member']);

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', Carbon::parse($request->date_from)->startOfDay());
        }

        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        return datatables()
            ->of($query->orderByDesc('sale_date'))
            ->addIndexColumn()
            ->addColumn('cashier_name', function (Sale $sale) {
                return $sale->user?->name ?? '-';
            })
            ->addColumn('member_name', function (Sale $sale) {
                return $sale->member?->name ?? '-';
            })
            ->editColumn('total_amount', function (Sale $sale) {
                return number_format((float) $sale->total_amount, 0, ',', '.');
            })
            ->editColumn('manual_discount', function (Sale $sale) {
                return number_format((float) $sale->manual_discount, 0, ',', '.');
            })
            ->editColumn('point_discount_amount', function (Sale $sale) {
                return number_format((float) $sale->point_discount_amount, 0, ',', '.');
            })
            ->editColumn('points_redeemed', function (Sale $sale) {
                return number_format((int) $sale->points_redeemed, 0, ',', '.');
            })
            ->editColumn('points_earned', function (Sale $sale) {
                return number_format((int) $sale->points_earned, 0, ',', '.');
            })
            ->editColumn('sale_date', function (Sale $sale) {
                return Carbon::parse($sale->sale_date)->format('d-m-Y H:i');
            })
            ->addColumn('action', function (Sale $sale) {
                return '<a target="_blank" href="' . route('sales.receipt', $sale->id) . '" class="btn btn-sm btn-primary">Nota</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function print(Request $request)
    {
        $query = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->select([
                'products.name as product_name',
                'sale_details.quantity',
                'sale_details.subtotal as total_price',
                'sales.sale_date',
            ]);

        $dateFrom = null;
        $dateTo = null;

        if ($request->filled('date_from')) {
            $dateFrom = Carbon::parse($request->date_from)->startOfDay();
            $query->where('sales.sale_date', '>=', $dateFrom);
        }

        if ($request->filled('date_to')) {
            $dateTo = Carbon::parse($request->date_to)->endOfDay();
            $query->where('sales.sale_date', '<=', $dateTo);
        }

        $sales = $query->orderByDesc('sales.sale_date')->get();

        return view('admin/sales_print', [
            'title' => 'Laporan Penjualan',
            'sales' => $sales,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function receipt(Sale $sale)
    {
        $sale->load('user', 'member');

        $details = DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->where('sale_details.sale_id', $sale->id)
            ->select([
                'products.name as product_name',
                'sale_details.quantity',
                'sale_details.price',
                'sale_details.subtotal',
            ])
            ->get();

        $subtotal = (float) $details->sum('subtotal');
        $total = (float) $sale->total_amount;
        $discount = max(0, $subtotal - $total);

        return view('admin/sales_receipt', [
            'sale' => $sale,
            'details' => $details,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ]);
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $invoiceNumber = 'INV-' . now()->format('Ymd-His') . '-' . random_int(100, 999);
            $exists = Sale::query()->where('invoice_number', $invoiceNumber)->exists();
        } while ($exists);

        return $invoiceNumber;
    }

    private function determineMemberLevel(int $points): string
    {
        if ($points >= 500) {
            return 'gold';
        }

        if ($points >= 100) {
            return 'silver';
        }

        return 'regular';
    }
}
