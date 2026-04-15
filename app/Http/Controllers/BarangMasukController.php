<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $riwayat = BarangMasuk::with('produk')->latest()->get();
        return view('barang_masuk.index', compact('riwayat'));
    }

    public function create()
    {
        $produk = Produk::all();
        return view('barang_masuk.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Catat di tabel barang_masuk
            BarangMasuk::create([
                'produk_id' => $request->produk_id,
                'jumlah' => $request->jumlah,
            ]);

            // 2. Update stok di tabel produk (Increment)
            $produk = Produk::findOrFail($request->produk_id);
            $produk->increment('stok', $request->jumlah);

            DB::commit();
            return redirect()->route('barang-masuk.index')->with('success', 'Stok berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambahkan stok: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $log = BarangMasuk::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Jika log dihapus, opsional: kurangi kembali stok (namun ini berisiko jika stok sudah terjual)
            // Di sini kita hanya hapus log nya saja agar histori bersih jika ada salah input
            $log->delete();
            
            DB::commit();
            return redirect()->route('barang-masuk.index')->with('success', 'Riwayat barang masuk berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus riwayat.');
        }
    }
}
