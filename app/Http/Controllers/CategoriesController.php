<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index()
    {
        $title = 'Kategori';
        $categories = Category::all();
        return view('admin/kategori', compact('title', 'categories'));
    }

    public function data()
    {
        $categories = Category::with('parent')->get();
        return DataTables::of($categories)
        ->addColumn('parent_name', function($row){
            return $row->parent ? $row->parent->name : 'No Parent';
        })
        ->addColumn('action', function($row){
            return '<button class="btn btn-sm btn-primary" onclick="editCategory(' . $row->id . ')"><i class="typcn typcn-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteCategory(' . $row->id . ')"><i class="typcn typcn-trash"></i></button>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'parent_id' => $request->parent_id,
            'description' => $request->description,
        ]);

        return response()->json(['message' => 'Kategori berhasil disimpan', 'category' => $category], 201);
    }

    public function filter($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'parent_id' => $request->parent_id,
            'description' => $request->description,
        ]);

        return response()->json(['message' => 'Kategori berhasil diperbarui', 'category' => $category]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }
}
