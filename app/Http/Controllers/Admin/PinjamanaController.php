<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;
use App\Models\Anggota;
use App\Models\Angsuran;
use App\Http\Requests\Admin\StorePinjamanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pinjaman::with(['anggota.user', 'disetujuiOleh']);

        // Filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_pinjaman', 'like', "%{$search}%")
                  ->orWhere('tujuan_pinjaman', 'like', "%{$search}%")
                  ->orWhereHas('anggota.user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $pinjaman = $query->latest()->paginate(10);

        return view('admin.pinjaman.index', compact('pinjaman'));
    }

    public function create()
    {
        $anggota = Anggota::aktif()->with('user')->get();
        return view('admin.pinjaman.create', compact('anggota'));
    }

    public function store(StorePinjamanRequest $request)
    {
        DB::transaction(function () use ($request) {
            $pinjaman = Pinjaman::create([
                'anggota_id' => $request->anggota_id,
                'jumlah_pinjaman' => $request->jumlah_pinjaman,
                'bunga' => $request->bunga,
                'tenor' => $request->tenor,
                'tujuan_pinjaman' => $request->tujuan_pinjaman,
                'status' => 'disetujui',
                'tanggal_pengajuan' => now(),
                'tanggal_disahkan' => now(),
                'disetujui_oleh' => auth()->id(),
                'catatan_admin' => $request->catatan_admin,
                'penjamin' => $request->penjamin,
                'kontak_penjamin' => $request->kontak_penjamin,
            ]);

            // Generate angsuran
            $pinjaman->generateAngsuran();
        });

        return redirect()->route('admin.pinjaman.index')
            ->with('success', 'Pinjaman berhasil dibuat.');
    }

    public function show(Pinjaman $pinjaman)
    {
        $pinjaman->load(['anggota.user', 'disetujuiOleh', 'angsuran']);
        return view('admin.pinjaman.show', compact('pinjaman'));
    }

    public function pengajuan()
    {
        $pengajuan = Pinjaman::with(['anggota.user'])
            ->pengajuan()
            ->latest()
            ->paginate(10);

        return view('admin.pinjaman.pengajuan', compact('pengajuan'));
    }

    public function approve(Pinjaman $pinjaman)
    {
        DB::transaction(function () use ($pinjaman) {
            $pinjaman->update([
                'status' => 'disetujui',
                'tanggal_disahkan' => now(),
                'disetujui_oleh' => auth()->id(),
            ]);

            // Generate angsuran
            $pinjaman->generateAngsuran();
        });

        return back()->with('success', 'Pinjaman berhasil disetujui.');
    }

    public function reject(Pinjaman $pinjaman)
    {
        $pinjaman->update([
            'status' => 'ditolak',
            'disetujui_oleh' => auth()->id(),
        ]);

        return back()->with('success', 'Pinjaman berhasil ditolak.');
    }

    public function angsuran(Pinjaman $pinjaman)
    {
        $pinjaman->load(['angsuran.diterimaOleh']);
        return view('admin.pinjaman.angsuran', compact('pinjaman'));
    }

    public function bayarAngsuran(Request $request, Angsuran $angsuran)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:' . $angsuran->jumlah_angsuran,
            'metode_bayar' => 'required|string',
        ]);

        $angsuran->update([
            'total_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => now(),
            'status' => 'lunas',
            'metode_bayar' => $request->metode_bayar,
            'diterima_oleh' => auth()->id(),
        ]);

        return back()->with('success', 'Angsuran berhasil dibayar.');
    }

    public function menunggak()
    {
        $angsuranMenunggak = Angsuran::with(['pinjaman.anggota.user'])
            ->telat()
            ->orWhere(function($query) {
                $query->jatuhTempo();
            })
            ->latest()
            ->paginate(10);

        return view('admin.pinjaman.menunggak', compact('angsuranMenunggak'));
    }

    public function laporan(Request $request)
    {
        $query = Pinjaman::with(['anggota.user', 'angsuran']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal_pengajuan', [$request->start_date, $request->end_date]);
        }

        $pinjaman = $query->latest()->get();
        $totalPinjaman = $pinjaman->sum('jumlah_pinjaman');
        $totalAktif = $pinjaman->where('status', 'aktif')->sum('jumlah_pinjaman');

        return view('admin.pinjaman.laporan', compact('pinjaman', 'totalPinjaman', 'totalAktif'));
    }
}