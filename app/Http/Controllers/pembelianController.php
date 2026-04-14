<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use App\Models\Pembeli;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PembeliExport;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = Pembelian::latest()->get();
        return view('pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $produk = Produk::all();
        return view('pembelian.create', compact('produk'));
    }

public function store(Request $request)
    {
        //Validasi Input Dasar
    $request->validate([
        'total_harga' => 'required|numeric',
        'total_bayar' => 'required|numeric',
        'status' => 'required|in:member,non-member',
        'produk' => 'required|array',
        'pakai_poin' => 'nullable|integer|min:0',
        'point_of_sale' => 'nullable|integer|min:0', // Tambahkan ini
    ]);

        DB::beginTransaction();

        try {
            //Proses Logika Pembeli (Member)
            $pembeli_id = null;

            if ($request->status === 'member' && $request->filled('no_hp')) {
                // Cari data pembeli berdasarkan no_hp. 
                $pembeli = Pembeli::firstOrNew(['no_hp' => $request->no_hp]);

                // Update data pembeli
                $pembeli->nama_pembeli = $request->nama_pembeli;
                $pembeli->status = 'member';
                
                // Tambahkan poin. 
                $poin_input = $request->filled('point_of_sale') ? $request->point_of_sale : 0;
                $pembeli->point_of_sale = ($pembeli->point_of_sale ?? 0) + $poin_input;
                
                $pembeli->save(); // Simpan ke tabel pembeli

                $pembeli_id = $pembeli->id;
            }

                $poin_dipakai = $request->pakai_poin ?? 0;
                 $poin_tersedia = $request->point_of_sale ?? 0;
    
                if ($poin_dipakai > $poin_tersedia) {
                    return back()->withErrors(['pakai_poin' => 'Poin yang dipakai tidak boleh lebih dari poin tersedia']);
                }

            $total_asli = $request->total_harga;

            // diskon member
            $diskon_member = ($request->status === 'member') ? ($total_asli * 0.1) : 0;

            // diskon poin
            $poin_dipakai = $request->pakai_poin ?? 0;
            $diskon_poin = $poin_dipakai; // 1 poin = 1 rupiah

            // total diskon gabungan
            $total_diskon = $diskon_member + $diskon_poin;

            // total akhir
            $total_final = $total_asli - $total_diskon;
            if ($total_final < 0) $total_final = 0;

            // kembalian
            $kembalian = $request->total_bayar - $total_final;

            if (isset($pembeli) && $poin_dipakai > 0) {
            $pembeli->point_of_sale -= $poin_dipakai;
            if ($pembeli->point_of_sale < 0) {
                $pembeli->point_of_sale = 0;
            }
            $pembeli->save();
            }             

            $pembelian = Pembelian::create([
                'nama_pelanggan' => $request->nama_pembeli,
                'total_harga' => $total_asli,
                'total_akhir' => $total_final,
                'total_bayar' => $request->total_bayar,
                'kembalian'   => $kembalian,
                'diskon'   => $total_diskon, // Jika tabel pembelian punya kolom diskon
            ]);

            //  Simpan ke tabel Detail Pembelian
            foreach ($request->produk as $p) {
                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'produk_id' => $p['id'],
                    'qty' => $p['qty'],
                    'harga' => $p['harga'],
                    'subtotal' => $p['qty'] * $p['harga'],
                ]);

                // Mengurangi stok produk saat dibeli
                $produk = Produk::find($p['id']);
                $produk->decrement('stok', $p['qty']);
            }

            

            DB::commit(); // Semua sukses? Simpan permanen ke database!

            return redirect()->route('pembelian.show', $pembelian->id)->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack(); // Ada yang error? Batalkan semua proses simpan!
            return back()->with('error', 'Terjadi kesalahan saat menyimpan transaksi: ' . $e->getMessage());
        }
    }

    // Tambahkan di dalam class PembelianController
public function cekMember($no_hp)
{
    $pembeli = \App\Models\Pembeli::where('no_hp', $no_hp)->first();

    if ($pembeli) {
        return response()->json([
            'exists' => true,
            'nama' => $pembeli->nama_pembeli,
            'poin' => $pembeli->point_of_sale
        ]);
    }

    return response()->json([
        'exists' => false,
        'message' => 'Belum jadi member. Silahkan isi nama untuk daftar baru.'
    ]);
}

    public function show($id)
{
    $pembelian = Pembelian::with('detail.produk')->findOrFail($id);
    return view('pembelian.struk', compact('pembelian'));
}

    public function struk($id)
    {
        
        $pembelian = Pembelian::with('detail.produk')->findOrFail($id);
        return view('pembelian.struk', compact('pembelian'));
    }

    public function destroy($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $pembelian->delete();
        return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil dihapus');
    }

    public function exportPdf($id)
    {
        $pembelian = Pembelian::with('detail.produk')->findOrFail($id);

        $pdf = Pdf::loadView('pembelian.pdf', compact('pembelian'));

        return $pdf->download('struk-pembelian.pdf');
    }

        public function exportExcel()
        {
        $judul = 'Laporan Detail Pembelian - ' . now()->format('d M Y');
    
            return Excel::download(
                new PembeliExport($judul), 
                'laporan-pembelian-' . now()->format('Y-m-d') . '.xlsx'
            );
        }
}