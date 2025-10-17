<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Transaksi;
use App\Models\Angsuran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::aktif()->count();
        $totalSimpanan = Simpanan::disetujui()->sum('jumlah');
        $totalPinjamanAktif = Pinjaman::aktif()->sum('jumlah_pinjaman');
        $totalPemasukanBulanIni = Transaksi::pemasukan()
            ->disetujui()
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');
        
        // Angsuran jatuh tempo
        $angsuranJatuhTempo = Angsuran::jatuhTempo()->count();
        
        // Statistik simpanan 6 bulan terakhir
        $statistikSimpanan = Simpanan::disetujui()
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('MONTH(created_at) as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->get();

        // Pinjaman pending
        $pinjamanPending = Pinjaman::pengajuan()->count();

        return view('admin.dashboard.index', compact(
            'totalAnggota',
            'totalSimpanan',
            'totalPinjamanAktif',
            'totalPemasukanBulanIni',
            'angsuranJatuhTempo',
            'statistikSimpanan',
            'pinjamanPending'
        ));
    }

    public function getChartData()
    {
        $bulan = now()->subMonths(11);
        $data = [];

        for ($i = 0; $i < 12; $i++) {
            $tanggal = $bulan->copy()->addMonths($i);
            $pemasukan = Transaksi::pemasukan()
                ->disetujui()
                ->whereYear('tanggal', $tanggal->year)
                ->whereMonth('tanggal', $tanggal->month)
                ->sum('jumlah');
            
            $pengeluaran = Transaksi::pengeluaran()
                ->disetujui()
                ->whereYear('tanggal', $tanggal->year)
                ->whereMonth('tanggal', $tanggal->month)
                ->sum('jumlah');

            $data[] = [
                'bulan' => $tanggal->format('M Y'),
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran
            ];
        }

        return response()->json($data);
    }
}