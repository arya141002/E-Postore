<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $title = 'Produk';
        $categories = Category::all();
        
        return view('admin/produk', compact('title', 'categories'));
    }

    public function data()
    {
        $produk = Product::with('category')->get();
        return datatables()
            ->of($produk)
            ->addIndexColumn()
            ->addColumn('category', function($produk) {
                return $produk->category ? $produk->category->name : '';
            })
            ->addColumn('action', function($produk) {
                return '
                    <button type="button" class="btn btn-sm btn-warning" onclick="editForm(`'. route('produk.filter', $produk->id) .'`)"><i class="typcn typcn-edit"></i></button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteData(`'. route('produk.destroy', $produk->id) .'`)"><i class="typcn typcn-trash"></i></button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'minimum_stock' => 'required|integer',
        ]);

        $produk = Product::create([
            'category_id' => $request->category_id,
            'sku' => $request->sku,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'minimum_stock' => $request->minimum_stock,
        ]);

        return response()->json(['message' => 'Produk berhasil disimpan', 'produk' => $produk], 201);
    }

    public function checkBarcode(Request $request)
    {
        $exists = Product::where('product_code', $request->barcode)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    public function filter($id)
    {
        $produk = Product::findOrFail($id);
        return response()->json($produk);
    }

    public function update(Request $request, $id)
    {
        $produk = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku,' . $produk->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'minimum_stock' => 'required|integer',
        ]);

        $produk->update([
            'category_id' => $request->category_id,
            'sku' => $request->sku,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'minimum_stock' => $request->minimum_stock,
        ]);

        return response()->json(['message' => 'Produk berhasil diperbarui', 'produk' => $produk]);
    }

    public function destroy($id)
    {
        $produk = Product::findOrFail($id);
        $produk->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}
