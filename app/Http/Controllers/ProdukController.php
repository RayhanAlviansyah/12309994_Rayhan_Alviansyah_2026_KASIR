<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProdukImport;
use App\Exports\ProdukExport;


class ProdukController extends Controller
{
    // tampil data
    public function index()
    {
        $produk = Produk::all();
        return view('product.index', compact('produk'));
    }

    // form create
    public function create()
    {
        return view('product.create');
    }

    // simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'gambar' => 'required|image',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        $gambar = $request->file('gambar')->store('produk', 'public');

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'gambar' => $gambar,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    // form edit
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('product.edit', compact('produk'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
        ]);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('produk', 'public');
            $produk->gambar = $gambar;
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
    }

    // hapus
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }

    // update stok (modal)
    public function updateStok(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'stok' => 'required|numeric'
        ]);

        $produk->update([
            'stok' => $request->stok
        ]);

        return redirect()->back()->with('success', 'Stok berhasil diupdate');
    }
        public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        Excel::import(new ProdukImport, $request->file('file'));

        return back()->with('success', 'Data berhasil diimport!');
    }

    public function exportExcel()
        {
        $judul = 'Laporan Stok Produk - ' . now()->format('d M Y H:i');
    
    return Excel::download(
        new ProdukExport($judul),
        'laporan-produk-' . now()->format('Y-m-d-His') . '.xlsx'
    );
        }
}