<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Http\Requests\User\StoreSimpananRequest;
use Illuminate\Http\Request;

class SimpananController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $query = $anggota->simpanan();

        // Filter jenis simpanan
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis_simpanan', $request->jenis);
        }

        // Filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $simpanan = $query->latest()->paginate(10);

        $totalPokok = $anggota->simpanan()->pokok()->disetujui()->sum('jumlah');
        $totalWajib = $anggota->simpanan()->wajib()->disetujui()->sum('jumlah');
        $totalSukarela = $anggota->simpanan()->sukarela()->disetujui()->sum('jumlah');

        return view('user.simpanan.index', compact(
            'simpanan',
            'totalPokok',
            'totalWajib',
            'totalSukarela'
        ));
    }

    public function create()
    {
        return view('user.simpanan.create');
    }

    public function store(StoreSimpananRequest $request)
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        // Validasi simpanan pokok (hanya sekali)
        if ($request->jenis_simpanan === 'pokok') {
            $existingPokok = $anggota->simpanan()->pokok()->disetujui()->exists();
            if ($existingPokok) {
                return back()->with('error', 'Simpanan pokok sudah pernah dilakukan.');
            }
        }

        Simpanan::create([
            'anggota_id' => $anggota->id,
            'jenis_simpanan' => $request->jenis_simpanan,
            'jumlah' => $request->jumlah,
            'tanggal' => now(),
            'keterangan' => $request->keterangan,
            'status' => 'pending',
            'metode_bayar' => $request->metode_bayar,
        ]);

        return redirect()->route('user.simpanan.index')
            ->with('success', 'Simpanan berhasil diajukan. Menunggu verifikasi admin.');
    }

    public function show(Simpanan $simpanan)
    {
        // Authorization
        $this->authorize('view', $simpanan);

        $simpanan->load(['anggota.user', 'approvedBy']);
        return view('user.simpanan.show', compact('simpanan'));
    }

    public function pokok()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $simpananPokok = $anggota->simpanan()
            ->pokok()
            ->latest()
            ->paginate(10);

        $totalPokok = $anggota->simpanan()->pokok()->disetujui()->sum('jumlah');

        return view('user.simpanan.pokok', compact('simpananPokok', 'totalPokok'));
    }

    public function wajib()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $simpananWajib = $anggota->simpanan()
            ->wajib()
            ->latest()
            ->paginate(10);

        $totalWajib = $anggota->simpanan()->wajib()->disetujui()->sum('jumlah');

        return view('user.simpanan.wajib', compact('simpananWajib', 'totalWajib'));
    }

    public function sukarela()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $simpananSukarela = $anggota->simpanan()
            ->sukarela()
            ->latest()
            ->paginate(10);

        $totalSukarela = $anggota->simpanan()->sukarela()->disetujui()->sum('jumlah');

        return view('user.simpanan.sukarela', compact('simpananSukarela', 'totalSukarela'));
    }

    public function riwayat()
    {
        $user = auth()->user();
        $anggota = $user->anggota;

        $riwayat = $anggota->simpanan()
            ->with(['approvedBy'])
            ->latest()
            ->paginate(15);

        return view('user.simpanan.riwayat', compact('riwayat'));
    }
}