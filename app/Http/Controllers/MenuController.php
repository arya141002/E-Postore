<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        $title = "Manajemen Menu";
        return view('admin.menu', compact('menus', 'title'));
    }

    public function data()
    {
        $menus = Menu::all();
        if ($menus->isEmpty()) {
            return response()->json(['message' => 'No menu data found'], 404);
        }
        return DataTables::of($menus)
        ->addColumn('action', function($row){
            return '<button class="btn btn-sm btn-primary" onclick="editMenu(' . $row->id . ')"><i class="typcn typcn-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteMenu(' . $row->id . ')"><i class="typcn typcn-trash"></i></button>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'route_name' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'order' => 'required|integer',
        ]);

        $menu = Menu::create([
            'label' => $request->label,
            'route_name' => $request->route_name,
            'icon' => $request->icon,
            'order' => $request->order,
        ]);

        return response()->json(['message' => 'Menu berhasil disimpan', 'menu' => $menu], 201);
    }

    public function filter($id){
        $menu = Menu::find($id);
        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }
        return response()->json($menu);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);
        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

        $request->validate([
            'label' => 'required|string|max:255',
            'route_name' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'order' => 'required|integer',
        ]);

        $menu->update([
            'label' => $request->label,
            'route_name' => $request->route_name,
            'icon' => $request->icon,
            'order' => $request->order,
        ]);

        return response()->json(['message' => 'Menu berhasil diperbarui', 'menu' => $menu]);
    }

    public function destroy($id)
    {
        $menu = Menu::find($id);
        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

        $menu->delete();
        return response()->json(['message' => 'Menu berhasil dihapus']);
    }
}
