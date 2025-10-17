<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $totalSimpanan = $anggota->totalSimpanan();
        $simpananTerakhir = $anggota->simpanan()->disetujui()->latest()->take(5)->get();
        
        $pinjamanAktif = $anggota->pinjaman()->aktif()->first();
        $angsuranMenunggu = $anggota->angsuranMenunggu();
        $angsuranTerakhir = $anggota->angsuran()->latest()->take(5)->get();

        // Notifikasi untuk user
        $notifikasi = [
            'simpanan_pending' => $anggota->simpanan()->pending()->count(),
            'pinjaman_pending' => $anggota->pinjaman()->pengajuan()->count(),
            'angsuran_jatuh_tempo' => $anggota->angsuran()->jatuhTempo()->count(),
        ];

        return view('user.dashboard.index', compact(
            'anggota',
            'totalSimpanan',
            'simpananTerakhir',
            'pinjamanAktif',
            'angsuranMenunggu',
            'angsuranTerakhir',
            'notifikasi'
        ));
    }

    public function getChartData()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $bulan = now()->subMonths(5);
        $data = [];

        for ($i = 0; $i < 6; $i++) {
            $tanggal = $bulan->copy()->addMonths($i);
            
            $simpanan = $anggota->simpanan()
                ->disetujui()
                ->whereYear('tanggal', $tanggal->year)
                ->whereMonth('tanggal', $tanggal->month)
                ->sum('jumlah');
            
            $angsuran = $anggota->angsuran()
                ->whereYear('tanggal_bayar', $tanggal->year)
                ->whereMonth('tanggal_bayar', $tanggal->month)
                ->sum('total_bayar');

            $data[] = [
                'bulan' => $tanggal->format('M Y'),
                'simpanan' => $simpanan,
                'angsuran' => $angsuran
            ];
        }

        return response()->json($data);
    }
}