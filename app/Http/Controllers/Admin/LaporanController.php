<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Transaksi;
use App\Models\Anggota;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    protected $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function index()
    {
        return view('admin.laporan.index');
    }

    public function simpanan(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $laporan = $this->laporanService->generateLaporanSimpanan($startDate, $endDate);

        return view('admin.laporan.simpanan', compact('laporan', 'startDate', 'endDate'));
    }

    public function pinjaman(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $laporan = $this->laporanService->generateLaporanPinjaman($startDate, $endDate);

        return view('admin.laporan.pinjaman', compact('laporan', 'startDate', 'endDate'));
    }

    public function kas(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $laporan = $this->laporanService->generateLaporanKas($startDate, $endDate);

        return view('admin.laporan.kas', compact('laporan', 'startDate', 'endDate'));
    }

    public function labaRugi(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $laporan = $this->laporanService->generateLaporanLabaRugi($startDate, $endDate);

        return view('admin.laporan.laba-rugi', compact('laporan', 'startDate', 'endDate'));
    }

    public function neraca(Request $request)
    {
        $date = $request->date ?? now()->format('Y-m-d');

        $laporan = $this->laporanService->generateLaporanNeraca($date);

        return view('admin.laporan.neraca', compact('laporan', 'date'));
    }

    public function cetakSimpanan(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $laporan = $this->laporanService->generateLaporanSimpanan($startDate, $endDate);

        return view('admin.laporan.cetak.simpanan', compact('laporan', 'startDate', 'endDate'));
    }

    public function cetakPinjaman(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $laporan = $this->laporanService->generateLaporanPinjaman($startDate, $endDate);

        return view('admin.laporan.cetak.pinjaman', compact('laporan', 'startDate', 'endDate'));
    }
}