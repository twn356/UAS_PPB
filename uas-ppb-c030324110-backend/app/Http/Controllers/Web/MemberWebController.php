<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberWebController extends Controller
{
    // Menampilkan halaman dashboard + tabel data member
    public function index()
    {
        $members = Member::latest()->get();
        return view('dashboard', compact('members'));
    }

    // Menyimpan data dari form input member web
    public function store(Request $request)
    {
        $request->validate([
            'id_member' => 'required|unique:members',
            'nama' => 'required',
            'email' => 'required|email|unique:members',
        ]);

        Member::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Data Member berhasil ditambahkan!');
    }

    // Menampilkan form edit member
    public function edit($id)
    {
        try {
            $member = Member::findOrFail($id);
            return response()->json($member, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Member tidak ditemukan'], 404);
        }
    }

    // Mengupdate data member
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        
        $request->validate([
            'id_member' => 'required|unique:members,id_member,' . $id,
            'nama' => 'required',
            'email' => 'required|email|unique:members,email,' . $id,
        ]);

        $member->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Data Member berhasil diperbarui!');
    }

    // Menghapus data member dari web
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('dashboard')->with('success', 'Data Member berhasil dihapus!');
    }
}