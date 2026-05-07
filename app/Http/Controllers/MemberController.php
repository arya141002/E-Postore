<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $title = 'Member';
        return view('admin/member', compact('title'));
    }

    public function data()
    {
        $members = Member::query()->orderByDesc('created_at');

        return datatables()
            ->of($members)
            ->addIndexColumn()
            ->addColumn('action', function (Member $member) {
                return '
                    <button type="button" class="btn btn-sm btn-warning" onclick="editForm(`' . route('member.filter', $member->id) . '`)"><i class="typcn typcn-edit"></i></button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteData(`' . route('member.destroy', $member->id) . '`)"><i class="typcn typcn-trash"></i></button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|string|max:30|unique:members,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'points' => 'nullable|integer|min:0',
            'level' => ['required', Rule::in(['regular', 'silver', 'gold'])],
        ]);

        $member = Member::create([
            'id' => $validated['id'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'points' => $validated['points'] ?? 0,
            'level' => $validated['level'],
        ]);

        return response()->json(['message' => 'Member berhasil ditambahkan.', 'member' => $member], 201);
    }

    public function filter($id)
    {
        return response()->json(Member::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'points' => 'nullable|integer|min:0',
            'level' => ['required', Rule::in(['regular', 'silver', 'gold'])],
        ]);

        $member->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'points' => $validated['points'] ?? $member->points,
            'level' => $validated['level'],
        ]);

        return response()->json(['message' => 'Member berhasil diperbarui.', 'member' => $member]);
    }

    public function destroy($id)
    {
        Member::findOrFail($id)->delete();
        return response()->json(['message' => 'Member berhasil dihapus.']);
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'member_id' => 'required|string|exists:members,id',
        ]);

        $member = Member::findOrFail($request->member_id);

        return response()->json([
            'id' => $member->id,
            'name' => $member->name,
            'points' => (int) $member->points,
            'level' => $member->level,
        ]);
    }
}
