<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Ambil Semua Data Member
    public function index()
    {
        $members = Member::all();
        return response()->json([
            'success' => true,
            'data' => $members
        ], 200);
    }

    // Simpan Member Baru (Create)
    public function store(Request $request)
    {
        $request->validate([
            'id_member' => 'required|unique:members',
            'nama' => 'required',
            'email' => 'required|email|unique:members',
        ]);

        $member = Member::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data Member Berhasil Disimpan',
            'data' => $member
        ], 201);
    }

    // Tampilkan Detail Satu Member (Read)
    public function show($id)
    {
        $member = Member::find($id);
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $member], 200);
    }

    // Update Data Member (Update)
    public function update(Request $request, $id)
    {
        $member = Member::find($id);
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $member->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data Member Berhasil Diperbarui',
            'data' => $member
        ], 200);
    }

    // Hapus Data Member (Delete)
    public function destroy($id)
    {
        $member = Member::find($id);
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $member->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data Member Berhasil Dihapus'
        ], 200);
    }
}