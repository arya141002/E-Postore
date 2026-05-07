<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    public function index()
    {
        $title = 'Purchase';
        return view('admin/purchase', compact('title'));
    }

    public function data(Request $request)
    {
        $query = Purchase::query()->with(['product', 'user']);

        if ($request->filled('date_from')) {
            $query->where('purchase_date', '>=', Carbon::parse($request->date_from)->startOfDay());
        }

        if ($request->filled('date_to')) {
            $query->where('purchase_date', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->addColumn('product_name', function (Purchase $purchase) {
                return $purchase->product?->name ?? '-';
            })
            ->addColumn('cashier_name', function (Purchase $purchase) {
                return $purchase->user?->name ?? '-';
            })
            ->editColumn('unit_price', function (Purchase $purchase) {
                return number_format((float) $purchase->unit_price, 0, ',', '.');
            })
            ->editColumn('total_price', function (Purchase $purchase) {
                return number_format((float) $purchase->total_price, 0, ',', '.');
            })
            ->editColumn('purchase_date', function (Purchase $purchase) {
                return Carbon::parse($purchase->purchase_date)->format('d-m-Y H:i');
            })
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_date' => 'nullable|date',
            'supplier_name' => 'nullable|string|max:255',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            $product = Product::query()
                ->where('id', $validated['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan.',
                ]);
            }

            $qty = (int) $validated['quantity'];
            $unitPrice = (float) $validated['unit_price'];
            $totalPrice = $qty * $unitPrice;

            $stockBefore = (int) $product->stock;
            $stockAfter = $stockBefore + $qty;

            $purchase = Purchase::create([
                'invoice_number' => $this->generatePurchaseNumber(),
                'purchase_date' => $validated['purchase_date'] ?? now(),
                'supplier_name' => $validated['supplier_name'] ?? null,
                'product_id' => $product->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'user_id' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $product->stock = $stockAfter;
            $product->save();

            DB::table('stock_movements')->insert([
                'product_id' => $product->id,
                'direction' => 'in',
                'source_type' => 'purchase',
                'source_id' => $purchase->id,
                'reference_number' => $purchase->invoice_number,
                'quantity' => $qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'movement_date' => Carbon::parse($purchase->purchase_date),
                'user_id' => auth()->id(),
                'notes' => $purchase->notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $purchase;
        });

        return response()->json([
            'message' => 'Purchase berhasil disimpan.',
            'purchase_id' => $purchase->id,
            'invoice_number' => $purchase->invoice_number,
        ], 201);
    }

    private function generatePurchaseNumber(): string
    {
        do {
            $number = 'PO-' . now()->format('Ymd-His') . '-' . random_int(100, 999);
            $exists = Purchase::query()->where('invoice_number', $number)->exists();
        } while ($exists);

        return $number;
    }
}
