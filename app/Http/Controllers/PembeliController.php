<?php

namespace App\Http\Controllers;

use App\Models\pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    public function index()
    {
        $members = pembeli::where('status', 'member')->get();
        return view('pembeli.index', compact('members'));
    }

    public function create()
    {
        return view('pembeli.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15|unique:pembeli,no_hp',
        ]);

        pembeli::create([
            'nama_pembeli' => $request->nama_pembeli,
            'no_hp' => $request->no_hp,
            'status' => 'member',
            'point_of_sale' => 0
        ]);

        return redirect()->route('pembeli.index')->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $member = pembeli::findOrFail($id);
        return view('pembeli.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = pembeli::findOrFail($id);

        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15|unique:pembeli,no_hp,' . $id,
            'point_of_sale' => 'required|integer|min:0',
        ]);

        $member->update([
            'nama_pembeli' => $request->nama_pembeli,
            'no_hp' => $request->no_hp,
            'point_of_sale' => $request->point_of_sale,
        ]);

        return redirect()->route('pembeli.index')->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $member = pembeli::findOrFail($id);
        $member->delete();

        return redirect()->route('pembeli.index')->with('success', 'Member berhasil dihapus.');
    }
}
