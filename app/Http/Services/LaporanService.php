<?php

namespace App\Services;

use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Transaksi;
use App\Models\Anggota;
use App\Models\Angsuran;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanService
{
    /**
     * Generate laporan simpanan
     */
    public function generateLaporanSimpanan(string $startDate, string $endDate): array
    {
        $simpanan = Simpanan::with(['anggota.user', 'approvedBy'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->get();

        $summary = [
            'total_pokok' => $simpanan->where('jenis_simpanan', 'pokok')->sum('jumlah'),
            'total_wajib' => $simpanan->where('jenis_simpanan', 'wajib')->sum('jumlah'),
            'total_sukarela' => $simpanan->where('jenis_simpanan', 'sukarela')->sum('jumlah'),
            'total_keseluruhan' => $simpanan->sum('jumlah'),
            'total_transaksi' => $simpanan->count(),
            'rata_rata' => $simpanan->avg('jumlah'),
            'periode' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];

        // Data untuk chart
        $chartData = $this->generateChartDataSimpanan($simpanan, $startDate, $endDate);

        return [
            'data' => $simpanan,
            'summary' => $summary,
            'chart_data' => $chartData
        ];
    }

    /**
     * Generate laporan pinjaman
     */
    public function generateLaporanPinjaman(string $startDate, string $endDate): array
    {
        $pinjaman = Pinjaman::with(['anggota.user', 'disetujuiOleh', 'angsuran'])
            ->whereBetween('tanggal_pengajuan', [$startDate, $endDate])
            ->orderBy('tanggal_pengajuan')
            ->get();

        $summary = [
            'total_pinjaman' => $pinjaman->sum('jumlah_pinjaman'),
            'total_disetujui' => $pinjaman->where('status', 'disetujui')->sum('jumlah_pinjaman'),
            'total_aktif' => $pinjaman->where('status', 'aktif')->sum('jumlah_pinjaman'),
            'total_lunas' => $pinjaman->where('status', 'lunas')->sum('jumlah_pinjaman'),
            'total_ditolak' => $pinjaman->where('status', 'ditolak')->sum('jumlah_pinjaman'),
            'total_pengajuan' => $pinjaman->where('status', 'pengajuan')->count(),
            'total_anggota_pinjaman' => $pinjaman->unique('anggota_id')->count(),
            'rata_rata_pinjaman' => $pinjaman->avg('jumlah_pinjaman'),
            'periode' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];

        // Data performa pembayaran
        $performa = $this->calculatePerformaPembayaran($pinjaman);

        return [
            'data' => $pinjaman,
            'summary' => $summary,
            'performa' => $performa
        ];
    }

    /**
     * Generate laporan kas
     */
    public function generateLaporanKas(string $startDate, string $endDate): array
    {
        $transaksi = Transaksi::with(['kategori', 'user'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->get();

        $pemasukan = $transaksi->where('jenis', 'pemasukan');
        $pengeluaran = $transaksi->where('jenis', 'pengeluaran');

        // Hitung saldo berjalan
        $saldo = 0;
        $transaksiWithSaldo = $transaksi->map(function($item) use (&$saldo) {
            if ($item->jenis === 'pemasukan') {
                $saldo += $item->jumlah;
            } else {
                $saldo -= $item->jumlah;
            }
            $item->saldo = $saldo;
            return $item;
        });

        $summary = [
            'total_pemasukan' => $pemasukan->sum('jumlah'),
            'total_pengeluaran' => $pengeluaran->sum('jumlah'),
            'saldo_akhir' => $saldo,
            'total_transaksi' => $transaksi->count(),
            'periode' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];

        // Data untuk chart kas
        $chartData = $this->generateChartDataKas($transaksi, $startDate, $endDate);

        return [
            'data' => $transaksiWithSaldo,
            'summary' => $summary,
            'chart_data' => $chartData
        ];
    }

    /**
     * Generate laporan laba rugi
     */
    public function generateLaporanLabaRugi(string $startDate, string $endDate): array
    {
        $transaksi = Transaksi::with('kategori')
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();

        // Kelompokkan pemasukan
        $pemasukan = [
            'simpanan' => $transaksi->where('jenis', 'pemasukan')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'simpanan') !== false;
                })->sum('jumlah'),
            'angsuran' => $transaksi->where('jenis', 'pemasukan')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'angsuran') !== false;
                })->sum('jumlah'),
            'bunga' => $transaksi->where('jenis', 'pemasukan')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'bunga') !== false || 
                           stripos($transaksi->keterangan, 'denda') !== false;
                })->sum('jumlah'),
            'lainnya' => $transaksi->where('jenis', 'pemasukan')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'simpanan') === false &&
                           stripos($transaksi->keterangan, 'angsuran') === false &&
                           stripos($transaksi->keterangan, 'bunga') === false &&
                           stripos($transaksi->keterangan, 'denda') === false;
                })->sum('jumlah')
        ];

        // Kelompokkan pengeluaran
        $pengeluaran = [
            'operasional' => $transaksi->where('jenis', 'pengeluaran')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'gaji') !== false ||
                           stripos($transaksi->keterangan, 'operasional') !== false ||
                           stripos($transaksi->keterangan, 'biaya') !== false;
                })->sum('jumlah'),
            'pinjaman' => $transaksi->where('jenis', 'pengeluaran')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'pinjaman') !== false;
                })->sum('jumlah'),
            'lainnya' => $transaksi->where('jenis', 'pengeluaran')
                ->filter(function($transaksi) {
                    return stripos($transaksi->keterangan, 'gaji') === false &&
                           stripos($transaksi->keterangan, 'operasional') === false &&
                           stripos($transaksi->keterangan, 'biaya') === false &&
                           stripos($transaksi->keterangan, 'pinjaman') === false;
                })->sum('jumlah')
        ];

        $totalPemasukan = array_sum($pemasukan);
        $totalPengeluaran = array_sum($pengeluaran);
        $labaRugi = $totalPemasukan - $totalPengeluaran;

        return [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'laba_rugi' => $labaRugi,
            'periode' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];
    }

    /**
     * Generate laporan neraca
     */
    public function generateLaporanNeraca(string $date): array
    {
        $date = Carbon::parse($date);

        // Aset
        $aset = [
            'kas' => Transaksi::where('status', 'disetujui')
                ->whereDate('tanggal', '<=', $date)
                ->get()
                ->reduce(function($carry, $transaksi) {
                    if ($transaksi->jenis === 'pemasukan') {
                        return $carry + $transaksi->jumlah;
                    } else {
                        return $carry - $transaksi->jumlah;
                    }
                }, 0),
            'piutang' => Pinjaman::whereIn('status', ['aktif', 'disetujui'])
                ->whereDate('tanggal_pengajuan', '<=', $date)
                ->get()
                ->sum('sisaPinjaman'),
            'simpanan_anggota' => Simpanan::where('status', 'disetujui')
                ->whereDate('tanggal', '<=', $date)
                ->sum('jumlah')
        ];

        // Kewajiban
        $kewajiban = [
            'simpanan_wajib_bayar' => Simpanan::where('status', 'disetujui')
                ->whereDate('tanggal', '<=', $date)
                ->sum('jumlah'), // Dalam koperasi, simpanan anggota adalah kewajiban
            'pinjaman_berjalan' => Pinjaman::whereIn('status', ['aktif', 'disetujui'])
                ->whereDate('tanggal_pengajuan', '<=', $date)
                ->sum('jumlah_pinjaman')
        ];

        $totalAset = array_sum($aset);
        $totalKewajiban = array_sum($kewajiban);
        $modal = $totalAset - $totalKewajiban;

        return [
            'aset' => $aset,
            'kewajiban' => $kewajiban,
            'total_aset' => $totalAset,
            'total_kewajiban' => $totalKewajiban,
            'modal' => $modal,
            'tanggal' => $date->format('Y-m-d')
        ];
    }

    /**
     * Generate chart data untuk simpanan
     */
    private function generateChartDataSimpanan($simpanan, string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        $chartData = [];
        $current = $start->copy();

        while ($current <= $end) {
            $monthYear = $current->format('Y-m');
            $chartData[$monthYear] = [
                'pokok' => 0,
                'wajib' => 0,
                'sukarela' => 0,
                'total' => 0
            ];
            $current->addMonth();
        }

        foreach ($simpanan as $item) {
            $monthYear = Carbon::parse($item->tanggal)->format('Y-m');
            if (isset($chartData[$monthYear])) {
                $chartData[$monthYear][$item->jenis_simpanan] += $item->jumlah;
                $chartData[$monthYear]['total'] += $item->jumlah;
            }
        }

        return $chartData;
    }

    /**
     * Generate chart data untuk kas
     */
    private function generateChartDataKas($transaksi, string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        $chartData = [];
        $current = $start->copy();

        while ($current <= $end) {
            $date = $current->format('Y-m-d');
            $chartData[$date] = [
                'pemasukan' => 0,
                'pengeluaran' => 0,
                'saldo' => 0
            ];
            $current->addDay();
        }

        $saldo = 0;
        foreach ($transaksi as $item) {
            $date = $item->tanggal->format('Y-m-d');
            if (isset($chartData[$date])) {
                if ($item->jenis === 'pemasukan') {
                    $chartData[$date]['pemasukan'] += $item->jumlah;
                    $saldo += $item->jumlah;
                } else {
                    $chartData[$date]['pengeluaran'] += $item->jumlah;
                    $saldo -= $item->jumlah;
                }
                $chartData[$date]['saldo'] = $saldo;
            }
        }

        return $chartData;
    }

    /**
     * Calculate performa pembayaran pinjaman
     */
    private function calculatePerformaPembayaran($pinjaman): array
    {
        $totalAngsuran = 0;
        $totalTerbayar = 0;
        $totalTertunggak = 0;

        foreach ($pinjaman as $p) {
            $totalAngsuran += $p->angsuran->count();
            $totalTerbayar += $p->angsuran->where('status', 'lunas')->count();
            $totalTertunggak += $p->angsuran->whereIn('status', ['telat', 'belum_bayar'])
                ->filter(function($angsuran) {
                    return $angsuran->tanggal_jatuh_tempo < now();
                })->count();
        }

        return [
            'total_angsuran' => $totalAngsuran,
            'total_terbayar' => $totalTerbayar,
            'total_tertunggak' => $totalTertunggak,
            'persentase_terbayar' => $totalAngsuran > 0 ? ($totalTerbayar / $totalAngsuran) * 100 : 0
        ];
    }
}