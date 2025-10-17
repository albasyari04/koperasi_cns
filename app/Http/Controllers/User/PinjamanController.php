<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Http\Requests\User\StorePinjamanRequest;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $query = $anggota->pinjaman();

        // Filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $pinjaman = $query->latest()->paginate(10);

        $pinjamanAktif = $anggota->pinjaman()->aktif()->first();
        $totalPinjaman = $anggota->pinjaman()->disetujui()->sum('jumlah_pinjaman');
        $sisaPinjaman = $anggota->sisaPinjaman();

        return view('user.pinjaman.index', compact(
            'pinjaman',
            'pinjamanAktif',
            'totalPinjaman',
            'sisaPinjaman'
        ));
    }

    public function create()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        // Cek apakah ada pinjaman aktif
        $pinjamanAktif = $anggota->pinjaman()->aktif()->exists();
        if ($pinjamanAktif) {
            return redirect()->route('user.pinjaman.index')
                ->with('error', 'Anda masih memiliki pinjaman aktif. Tidak dapat mengajukan pinjaman baru.');
        }

        // Cek total simpanan untuk batas maksimal pinjaman
        $totalSimpanan = $anggota->totalSimpanan();
        $maksimalPinjaman = $totalSimpanan * 3; // 3x total simpanan

        return view('user.pinjaman.create', compact('maksimalPinjaman', 'totalSimpanan'));
    }

    public function store(StorePinjamanRequest $request)
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        // Validasi tambahan
        $totalSimpanan = $anggota->totalSimpanan();
        $maksimalPinjaman = $totalSimpanan * 3;

        if ($request->jumlah_pinjaman > $maksimalPinjaman) {
            return back()->with('error', 'Jumlah pinjaman melebihi batas maksimal (3x total simpanan).');
        }

        Pinjaman::create([
            'anggota_id' => $anggota->id,
            'jumlah_pinjaman' => $request->jumlah_pinjaman,
            'bunga' => $request->bunga,
            'tenor' => $request->tenor,
            'tujuan_pinjaman' => $request->tujuan_pinjaman,
            'status' => 'pengajuan',
            'tanggal_pengajuan' => now(),
            'penjamin' => $request->penjamin,
            'kontak_penjamin' => $request->kontak_penjamin,
        ]);

        return redirect()->route('user.pinjaman.index')
            ->with('success', 'Pengajuan pinjaman berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function show(Pinjaman $pinjaman)
    {
        // Authorization
        $this->authorize('view', $pinjaman);

        $pinjaman->load(['disetujuiOleh', 'angsuran.diterimaOleh']);
        
        $totalDibayar = $pinjaman->angsuran()->lunas()->sum('total_bayar');
        $sisaPinjaman = $pinjaman->jumlah_pinjaman - $totalDibayar;
        $angsuranBerikutnya = $pinjaman->angsuran()->belumBayar()->orderBy('tanggal_jatuh_tempo')->first();

        return view('user.pinjaman.show', compact(
            'pinjaman',
            'totalDibayar',
            'sisaPinjaman',
            'angsuranBerikutnya'
        ));
    }

    public function angsuran(Pinjaman $pinjaman)
    {
        // Authorization
        $this->authorize('view', $pinjaman);

        $angsuran = $pinjaman->angsuran()
            ->with(['diterimaOleh'])
            ->orderBy('tanggal_jatuh_tempo')
            ->paginate(12);

        $totalDibayar = $pinjaman->angsuran()->lunas()->sum('total_bayar');
        $sisaPinjaman = $pinjaman->jumlah_pinjaman - $totalDibayar;

        return view('user.pinjaman.angsuran', compact(
            'pinjaman',
            'angsuran',
            'totalDibayar',
            'sisaPinjaman'
        ));
    }

    public function bayarAngsuran(Angsuran $angsuran)
    {
        // Authorization
        $this->authorize('bayar', $angsuran);

        if ($angsuran->status === 'lunas') {
            return back()->with('error', 'Angsuran ini sudah lunas.');
        }

        return view('user.pinjaman.bayar-angsuran', compact('angsuran'));
    }

    public function prosesBayarAngsuran(Request $request, Angsuran $angsuran)
    {
        // Authorization
        $this->authorize('bayar', $angsuran);

        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:' . $angsuran->jumlah_angsuran,
            'bukti_bayar' => 'required|image|max:2048',
            'metode_bayar' => 'required|string',
        ]);

        // Upload bukti bayar
        $buktiBayarPath = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $angsuran->update([
            'total_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => now(),
            'status' => 'pending',
            'metode_bayar' => $request->metode_bayar,
            'bukti_bayar' => $buktiBayarPath,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('user.pinjaman.angsuran', $angsuran->pinjaman_id)
            ->with('success', 'Pembayaran angsuran berhasil diajukan. Menunggu verifikasi admin.');
    }

    public function pengajuan()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $pengajuan = $anggota->pinjaman()
            ->pengajuan()
            ->latest()
            ->paginate(10);

        return view('user.pinjaman.pengajuan', compact('pengajuan'));
    }

    public function aktif()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $pinjamanAktif = $anggota->pinjaman()
            ->aktif()
            ->latest()
            ->paginate(10);

        return view('user.pinjaman.aktif', compact('pinjamanAktif'));
    }

    public function riwayat()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $riwayat = $anggota->pinjaman()
            ->selesai()
            ->orWhere(function($query) {
                $query->ditolak();
            })
            ->latest()
            ->paginate(15);

        return view('user.pinjaman.riwayat', compact('riwayat'));
    }
}