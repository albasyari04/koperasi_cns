<?php

namespace App\Services;

use App\Models\Simpanan;
use App\Models\Anggota;
use App\Models\Transaksi;
use App\Models\KategoriTransaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SimpananService
{
    /**
     * Buat simpanan baru
     */
    public function createSimpanan(array $data): Simpanan
    {
        return DB::transaction(function () use ($data) {
            $simpanan = Simpanan::create([
                'anggota_id' => $data['anggota_id'],
                'jenis_simpanan' => $data['jenis_simpanan'],
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'] ?? Carbon::now(),
                'keterangan' => $data['keterangan'] ?? null,
                'status' => 'disetujui',
                'approved_by' => auth()->id(),
                'approved_at' => Carbon::now(),
                'metode_bayar' => $data['metode_bayar'] ?? 'tunai'
            ]);

            // Buat transaksi otomatis untuk simpanan
            $this->createTransaksiFromSimpanan($simpanan);

            return $simpanan;
        });
    }

    /**
     * Buat transaksi dari simpanan
     */
    private function createTransaksiFromSimpanan(Simpanan $simpanan): void
    {
        $kategori = KategoriTransaksi::where('nama', 'like', '%simpanan%')
            ->where('jenis', 'pemasukan')
            ->first();

        if ($kategori) {
            Transaksi::create([
                'kategori_transaksi_id' => $kategori->id,
                'jenis' => 'pemasukan',
                'jumlah' => $simpanan->jumlah,
                'tanggal' => $simpanan->tanggal,
                'keterangan' => 'Simpanan ' . $simpanan->jenis_simpanan . ' - ' . $simpanan->anggota->user->name,
                'user_id' => auth()->id(),
                'status' => 'disetujui',
                'approved_by' => auth()->id(),
                'approved_at' => Carbon::now(),
                'metode_bayar' => $simpanan->metode_bayar,
                'penerima' => $simpanan->anggota->user->name
            ]);
        }
    }

    /**
     * Hitung total simpanan anggota
     */
    public function getTotalSimpananAnggota(int $anggotaId): array
    {
        return [
            'pokok' => Simpanan::where('anggota_id', $anggotaId)
                ->where('jenis_simpanan', 'pokok')
                ->where('status', 'disetujui')
                ->sum('jumlah'),
            
            'wajib' => Simpanan::where('anggota_id', $anggotaId)
                ->where('jenis_simpanan', 'wajib')
                ->where('status', 'disetujui')
                ->sum('jumlah'),
            
            'sukarela' => Simpanan::where('anggota_id', $anggotaId)
                ->where('jenis_simpanan', 'sukarela')
                ->where('status', 'disetujui')
                ->sum('jumlah'),
            
            'total' => Simpanan::where('anggota_id', $anggotaId)
                ->where('status', 'disetujui')
                ->sum('jumlah')
        ];
    }

    /**
     * Get simpanan by jenis dengan pagination
     */
    public function getSimpananByJenis(string $jenis, int $perPage = 15)
    {
        return Simpanan::with(['anggota.user', 'approvedBy'])
            ->where('jenis_simpanan', $jenis)
            ->where('status', 'disetujui')
            ->orderBy('tanggal', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get riwayat simpanan anggota
     */
    public function getRiwayatSimpanan(int $anggotaId, int $perPage = 15)
    {
        return Simpanan::with(['approvedBy'])
            ->where('anggota_id', $anggotaId)
            ->where('status', 'disetujui')
            ->orderBy('tanggal', 'desc')
            ->paginate($perPage);
    }

    /**
     * Verifikasi simpanan
     */
    public function verifikasiSimpanan(int $simpananId, string $status, string $catatan = null): bool
    {
        return DB::transaction(function () use ($simpananId, $status, $catatan) {
            $simpanan = Simpanan::with('anggota.user')->findOrFail($simpananId);
            
            if ($simpanan->status === 'pending') {
                $updateData = [
                    'status' => $status,
                    'approved_by' => auth()->id(),
                    'approved_at' => Carbon::now()
                ];

                if ($catatan) {
                    $updateData['keterangan'] = $simpanan->keterangan . "\nCatatan verifikasi: " . $catatan;
                }

                $simpanan->update($updateData);

                if ($status === 'disetujui') {
                    $this->createTransaksiFromSimpanan($simpanan);
                }

                return true;
            }

            return false;
        });
    }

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
            'periode' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];

        // Group by jenis untuk chart data
        $chartData = [
            'pokok' => $simpanan->where('jenis_simpanan', 'pokok')->sum('jumlah'),
            'wajib' => $simpanan->where('jenis_simpanan', 'wajib')->sum('jumlah'),
            'sukarela' => $simpanan->where('jenis_simpanan', 'sukarela')->sum('jumlah')
        ];

        return [
            'data' => $simpanan,
            'summary' => $summary,
            'chart_data' => $chartData
        ];
    }

    /**
     * Get simpanan pending untuk verifikasi
     */
    public function getSimpananPending(int $perPage = 15)
    {
        return Simpanan::with(['anggota.user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Hitung total simpanan semua anggota
     */
    public function getTotalSimpananKoperasi(): array
    {
        return [
            'pokok' => Simpanan::pokok()->disetujui()->sum('jumlah'),
            'wajib' => Simpanan::wajib()->disetujui()->sum('jumlah'),
            'sukarela' => Simpanan::sukarela()->disetujui()->sum('jumlah'),
            'total' => Simpanan::disetujui()->sum('jumlah')
        ];
    }
}