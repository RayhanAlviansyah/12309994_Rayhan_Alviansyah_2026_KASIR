<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pembelian;
use App\Models\DetailPembelian;
use App\Models\BarangMasuk;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = \Carbon\Carbon::today();
        
        // Stats for current day
        $totalPenjualan = pembelian::whereDate('created_at', $today)->sum('total_akhir');
        $totalBarang = DetailPembelian::join('pembelian', 'detail_pembelian.pembelian_id', '=', 'pembelian.id')
                        ->whereDate('pembelian.created_at', $today)
                        ->sum('detail_pembelian.qty');
        $totalPembeli = pembelian::whereDate('created_at', $today)->count();

        // Data for Chart (Last 7 Days)
        $salesData = [];
        $salesLabels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = \Carbon\Carbon::today()->subDays($i);
            $salesLabels[] = $date->translatedFormat('d M');
            $salesData[] = pembelian::whereDate('created_at', $date)->sum('total_akhir');
        }

        return view('dashboard', compact('totalPenjualan', 'totalBarang', 'totalPembeli', 'salesData', 'salesLabels'));
    }
}
