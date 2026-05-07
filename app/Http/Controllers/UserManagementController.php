<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $title = 'User Management';
        return view('admin/user_management', compact('title'));
    }

    public function data()
    {
        $users = User::query()->orderByDesc('id');

        return datatables()
            ->of($users)
            ->addIndexColumn()
            ->addColumn('action', function (User $user) {
                return '
                    <button type="button" class="btn btn-sm btn-warning" onclick="editForm(`' . route('user_management.filter', $user->id) . '`)"><i class="typcn typcn-edit"></i></button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteData(`' . route('user_management.destroy', $user->id) . '`)"><i class="typcn typcn-trash"></i></button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'nullable|email|max:255|unique:users,email',
            'role' => ['required', Rule::in(['admin', 'cashier'])],
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        return response()->json([
            'message' => 'User berhasil ditambahkan.',
            'user' => $user,
        ], 201);
    }

    public function filter($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'role' => ['required', Rule::in(['admin', 'cashier'])],
            'password' => 'nullable|string|min:6',
        ]);

        $payload = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return response()->json([
            'message' => 'User berhasil diperbarui.',
            'user' => $user,
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return response()->json([
                'message' => 'User yang sedang login tidak bisa dihapus.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.',
        ]);
    }
}
