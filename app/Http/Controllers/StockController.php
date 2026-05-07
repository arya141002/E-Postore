<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function card()
    {
        $title = 'Stock Card';
        $products = Product::query()->orderBy('name')->get(['id', 'sku', 'name']);

        return view('admin/stock_card', compact('title', 'products'));
    }

    public function cardData(Request $request)
    {
        $query = DB::table('stock_movements')
            ->join('products', 'stock_movements.product_id', '=', 'products.id')
            ->leftJoin('users', 'stock_movements.user_id', '=', 'users.id')
            ->select([
                'stock_movements.id',
                'stock_movements.direction',
                'stock_movements.source_type',
                'stock_movements.reference_number',
                'stock_movements.quantity',
                'stock_movements.stock_before',
                'stock_movements.stock_after',
                'stock_movements.movement_date',
                'stock_movements.notes',
                'products.sku',
                'products.name as product_name',
                'users.name as user_name',
            ]);

        if ($request->filled('product_id')) {
            $query->where('stock_movements.product_id', $request->product_id);
        }

        if ($request->filled('date_from')) {
            $query->where('stock_movements.movement_date', '>=', Carbon::parse($request->date_from)->startOfDay());
        }

        if ($request->filled('date_to')) {
            $query->where('stock_movements.movement_date', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        return datatables()
            ->of($query->orderByDesc('stock_movements.movement_date'))
            ->addIndexColumn()
            ->editColumn('direction', function ($row) {
                return $row->direction === 'in' ? 'IN' : 'OUT';
            })
            ->editColumn('source_type', function ($row) {
                return strtoupper($row->source_type);
            })
            ->editColumn('movement_date', function ($row) {
                return Carbon::parse($row->movement_date)->format('d-m-Y H:i');
            })
            ->make(true);
    }

    public function opname()
    {
        $title = 'Stock Opname';
        $products = Product::query()
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'stock']);

        return view('admin/stock_opname', compact('title', 'products'));
    }

    public function storeOpname(Request $request)
    {
        $validated = $request->validate([
            'opname_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.physical_stock' => 'required|integer|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $opnameNumber = $this->generateOpnameNumber();
            $opnameDate = Carbon::parse($validated['opname_date'] ?? now());

            $opnameId = DB::table('stock_opnames')->insertGetId([
                'opname_number' => $opnameNumber,
                'opname_date' => $opnameDate,
                'user_id' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $productIds = collect($validated['items'])->pluck('product_id')->unique()->values();
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $detailRows = [];
            $movementRows = [];

            foreach ($validated['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                if (!$product) {
                    continue;
                }

                $systemStock = (int) $product->stock;
                $physicalStock = (int) $item['physical_stock'];
                $difference = $physicalStock - $systemStock;

                $detailRows[] = [
                    'stock_opname_id' => $opnameId,
                    'product_id' => $product->id,
                    'system_stock' => $systemStock,
                    'physical_stock' => $physicalStock,
                    'difference' => $difference,
                    'notes' => $item['notes'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if ($difference !== 0) {
                    $movementRows[] = [
                        'product_id' => $product->id,
                        'direction' => $difference > 0 ? 'in' : 'out',
                        'source_type' => 'opname',
                        'source_id' => $opnameId,
                        'reference_number' => $opnameNumber,
                        'quantity' => abs($difference),
                        'stock_before' => $systemStock,
                        'stock_after' => $physicalStock,
                        'movement_date' => $opnameDate,
                        'user_id' => auth()->id(),
                        'notes' => $item['notes'] ?? 'Penyesuaian stock opname',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $product->stock = $physicalStock;
                    $product->save();
                }
            }

            if (!empty($detailRows)) {
                DB::table('stock_opname_details')->insert($detailRows);
            }

            if (!empty($movementRows)) {
                DB::table('stock_movements')->insert($movementRows);
            }
        });

        return redirect()->route('stock.opname')->with('success', 'Stock opname berhasil disimpan.');
    }

    private function generateOpnameNumber(): string
    {
        do {
            $number = 'OPN-' . now()->format('Ymd-His') . '-' . random_int(100, 999);
            $exists = DB::table('stock_opnames')->where('opname_number', $number)->exists();
        } while ($exists);

        return $number;
    }
}
