<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Models\Anggota;
use App\Http\Requests\Admin\StoreSimpananRequest;
use Illuminate\Http\Request;

class SimpananController extends Controller
{
    public function index(Request $request)
    {
        $query = Simpanan::with(['anggota.user']);

        // Filter jenis simpanan
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis_simpanan', $request->jenis);
        }

        // Filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('anggota.user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $simpanan = $query->latest()->paginate(10);

        return view('admin.simpanan.index', compact('simpanan'));
    }

    public function create()
    {
        $anggota = Anggota::aktif()->with('user')->get();
        return view('admin.simpanan.create', compact('anggota'));
    }

    public function store(StoreSimpananRequest $request)
    {
        Simpanan::create([
            'anggota_id' => $request->anggota_id,
            'jenis_simpanan' => $request->jenis_simpanan,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'metode_bayar' => $request->metode_bayar,
        ]);

        return redirect()->route('admin.simpanan.index')
            ->with('success', 'Simpanan berhasil ditambahkan.');
    }

    public function show(Simpanan $simpanan)
    {
        $simpanan->load(['anggota.user', 'approvedBy']);
        return view('admin.simpanan.show', compact('simpanan'));
    }

    public function verifikasi()
    {
        $simpananPending = Simpanan::with(['anggota.user'])
            ->pending()
            ->latest()
            ->paginate(10);

        return view('admin.simpanan.verifikasi', compact('simpananPending'));
    }

    public function approve(Simpanan $simpanan)
    {
        $simpanan->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Simpanan berhasil disetujui.');
    }

    public function reject(Simpanan $simpanan)
    {
        $simpanan->update([
            'status' => 'ditolak',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Simpanan berhasil ditolak.');
    }

    public function pokok()
    {
        $simpananPokok = Simpanan::with(['anggota.user'])
            ->pokok()
            ->disetujui()
            ->latest()
            ->paginate(10);

        $totalPokok = Simpanan::pokok()->disetujui()->sum('jumlah');

        return view('admin.simpanan.pokok', compact('simpananPokok', 'totalPokok'));
    }

    public function wajib()
    {
        $simpananWajib = Simpanan::with(['anggota.user'])
            ->wajib()
            ->disetujui()
            ->latest()
            ->paginate(10);

        $totalWajib = Simpanan::wajib()->disetujui()->sum('jumlah');

        return view('admin.simpanan.wajib', compact('simpananWajib', 'totalWajib'));
    }

    public function sukarela()
    {
        $simpananSukarela = Simpanan::with(['anggota.user'])
            ->sukarela()
            ->disetujui()
            ->latest()
            ->paginate(10);

        $totalSukarela = Simpanan::sukarela()->disetujui()->sum('jumlah');

        return view('admin.simpanan.sukarela', compact('simpananSukarela', 'totalSukarela'));
    }

    public function laporan(Request $request)
    {
        $query = Simpanan::with(['anggota.user'])->disetujui();

        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis_simpanan', $request->jenis);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $simpanan = $query->latest()->get();
        $total = $simpanan->sum('jumlah');

        return view('admin.simpanan.laporan', compact('simpanan', 'total'));
    }
}