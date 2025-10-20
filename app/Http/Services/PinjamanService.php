<?php

namespace App\Services;

use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Models\Anggota;
use App\Models\Transaksi;
use App\Models\KategoriTransaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PinjamanService
{
    /**
     * Ajukan pinjaman baru
     */
    public function ajukanPinjaman(array $data): Pinjaman
    {
        return DB::transaction(function () use ($data) {
            // Hitung angsuran per bulan dan total pinjaman
            $bungaPerBulan = $data['bunga'] / 100;
            $totalBunga = $data['jumlah_pinjaman'] * $bungaPerBulan * $data['tenor'];
            $totalPinjaman = $data['jumlah_pinjaman'] + $totalBunga;
            $angsuranPerBulan = $totalPinjaman / $data['tenor'];

            $pinjaman = Pinjaman::create([
                'anggota_id' => $data['anggota_id'],
                'jumlah_pinjaman' => $data['jumlah_pinjaman'],
                'bunga' => $data['bunga'],
                'tenor' => $data['tenor'],
                'angsuran_per_bulan' => $angsuranPerBulan,
                'total_pinjaman' => $totalPinjaman,
                'tujuan_pinjaman' => $data['tujuan_pinjaman'],
                'status' => 'pengajuan',
                'tanggal_pengajuan' => Carbon::now(),
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'penjamin' => $data['penjamin'],
                'kontak_penjamin' => $data['kontak_penjamin'],
            ]);

            return $pinjaman;
        });
    }

    /**
     * Setujui pinjaman
     */
    public function setujuiPinjaman(int $pinjamanId, string $catatan = null): Pinjaman
    {
        return DB::transaction(function () use ($pinjamanId, $catatan) {
            $pinjaman = Pinjaman::with('anggota')->findOrFail($pinjamanId);
            
            $updateData = [
                'status' => 'disetujui',
                'tanggal_disahkan' => Carbon::now(),
                'disetujui_oleh' => auth()->id(),
                'tanggal_jatuh_tempo' => Carbon::now()->addMonths($pinjaman->tenor)
            ];

            if ($catatan) {
                $updateData['catatan_admin'] = $pinjaman->catatan_admin . "\nCatatan persetujuan: " . $catatan;
            }

            $pinjaman->update($updateData);

            // Generate jadwal angsuran
            $this->generateJadwalAngsuran($pinjaman);

            // Buat transaksi pencairan dana
            $this->createTransaksiPencairan($pinjaman);

            return $pinjaman;
        });
    }

    /**
     * Tolak pinjaman
     */
    public function tolakPinjaman(int $pinjamanId, string $alasan): Pinjaman
    {
        $pinjaman = Pinjaman::findOrFail($pinjamanId);
        
        $pinjaman->update([
            'status' => 'ditolak',
            'disetujui_oleh' => auth()->id(),
            'catatan_admin' => $pinjaman->catatan_admin . "\nAlasan penolakan: " . $alasan
        ]);

        return $pinjaman;
    }

    /**
     * Generate jadwal angsuran
     */
    private function generateJadwalAngsuran(Pinjaman $pinjaman): void
    {
        $tanggalMulai = $pinjaman->tanggal_disahkan ?? Carbon::now();
        
        for ($i = 1; $i <= $pinjaman->tenor; $i++) {
            Angsuran::create([
                'pinjaman_id' => $pinjaman->id,
                'angsuran_ke' => $i,
                'jumlah_angsuran' => $pinjaman->angsuran_per_bulan,
                'denda' => 0,
                'total_bayar' => $pinjaman->angsuran_per_bulan,
                'tanggal_jatuh_tempo' => $tanggalMulai->copy()->addMonths($i),
                'status' => 'belum_bayar',
            ]);
        }
    }

    /**
     * Buat transaksi pencairan dana
     */
    private function createTransaksiPencairan(Pinjaman $pinjaman): void
    {
        $kategori = KategoriTransaksi::where('nama', 'like', '%pinjaman%')
            ->where('jenis', 'pengeluaran')
            ->first();

        if ($kategori) {
            Transaksi::create([
                'kategori_transaksi_id' => $kategori->id,
                'jenis' => 'pengeluaran',
                'jumlah' => $pinjaman->jumlah_pinjaman,
                'tanggal' => Carbon::now(),
                'keterangan' => 'Pencairan pinjaman - ' . $pinjaman->kode_pinjaman . ' - ' . $pinjaman->anggota->user->name,
                'user_id' => auth()->id(),
                'status' => 'disetujui',
                'approved_by' => auth()->id(),
                'approved_at' => Carbon::now(),
                'metode_bayar' => 'transfer',
                'penerima' => $pinjaman->anggota->user->name
            ]);
        }
    }

    /**
     * Bayar angsuran
     */
    public function bayarAngsuran(int $angsuranId, array $data): Angsuran
    {
        return DB::transaction(function () use ($angsuranId, $data) {
            $angsuran = Angsuran::with('pinjaman.anggota')->findOrFail($angsuranId);
            
            // Hitung denda jika terlambat
            $denda = 0;
            if ($angsuran->isTerlambat()) {
                $denda = $angsuran->hitungDenda();
            }

            $totalBayar = $angsuran->jumlah_angsuran + $denda;

            $angsuran->update([
                'denda' => $denda,
                'total_bayar' => $totalBayar,
                'tanggal_bayar' => Carbon::now(),
                'status' => 'lunas',
                'metode_bayar' => $data['metode_bayar'],
                'diterima_oleh' => auth()->id(),
                'keterangan' => $data['keterangan'] ?? null
            ]);

            // Buat transaksi untuk pembayaran angsuran
            $this->createTransaksiAngsuran($angsuran);

            // Update status pinjaman jika semua angsuran sudah lunas
            $this->updateStatusPinjaman($angsuran->pinjaman_id);

            return $angsuran;
        });
    }

    /**
     * Buat transaksi untuk pembayaran angsuran
     */
    private function createTransaksiAngsuran(Angsuran $angsuran): void
    {
        $kategori = KategoriTransaksi::where('nama', 'like', '%angsuran%')
            ->where('jenis', 'pemasukan')
            ->first();

        if ($kategori) {
            Transaksi::create([
                'kategori_transaksi_id' => $kategori->id,
                'jenis' => 'pemasukan',
                'jumlah' => $angsuran->total_bayar,
                'tanggal' => Carbon::now(),
                'keterangan' => 'Angsuran ke-' . $angsuran->angsuran_ke . ' - ' . $angsuran->pinjaman->kode_pinjaman,
                'user_id' => auth()->id(),
                'status' => 'disetujui',
                'approved_by' => auth()->id(),
                'approved_at' => Carbon::now(),
                'metode_bayar' => $angsuran->metode_bayar,
                'penerima' => $angsuran->pinjaman->anggota->user->name
            ]);
        }
    }

    /**
     * Update status pinjaman
     */
    private function updateStatusPinjaman(int $pinjamanId): void
    {
        $pinjaman = Pinjaman::withCount(['angsuran as total_angsuran', 'angsuran as angsuran_lunas' => function($query) {
            $query->where('status', 'lunas');
        }])->findOrFail($pinjamanId);

        if ($pinjaman->angsuran_lunas == $pinjaman->total_angsuran) {
            $pinjaman->update(['status' => 'lunas']);
        } else {
            $pinjaman->update(['status' => 'aktif']);
        }
    }

    /**
     * Get pinjaman aktif
     */
    public function getPinjamanAktif(int $perPage = 15)
    {
        return Pinjaman::with(['anggota.user', 'disetujuiOleh'])
            ->whereIn('status', ['aktif', 'disetujui'])
            ->orderBy('tanggal_pengajuan', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get pinjaman menunggak
     */
    public function getPinjamanMenunggak()
    {
        return Angsuran::with(['pinjaman.anggota.user'])
            ->where('status', 'telat')
            ->orWhere(function($query) {
                $query->where('status', 'belum_bayar')
                      ->where('tanggal_jatuh_tempo', '<', Carbon::now());
            })
            ->orderBy('tanggal_jatuh_tempo')
            ->get()
            ->groupBy('pinjaman_id');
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
            'periode' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];

        return [
            'data' => $pinjaman,
            'summary' => $summary
        ];
    }

    /**
     * Hitung statistik pinjaman
     */
    public function getStatistikPinjaman(): array
    {
        return [
            'total_pengajuan' => Pinjaman::where('status', 'pengajuan')->count(),
            'total_aktif' => Pinjaman::where('status', 'aktif')->count(),
            'total_lunas' => Pinjaman::where('status', 'lunas')->count(),
            'total_ditolak' => Pinjaman::where('status', 'ditolak')->count(),
            'total_nominal_aktif' => Pinjaman::where('status', 'aktif')->sum('jumlah_pinjaman'),
            'total_angsuran_bulan_ini' => Angsuran::whereMonth('tanggal_jatuh_tempo', Carbon::now()->month)
                ->whereYear('tanggal_jatuh_tempo', Carbon::now()->year)
                ->sum('jumlah_angsuran')
        ];
    }
}