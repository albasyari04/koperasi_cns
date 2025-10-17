<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\KategoriTransaksi;
use App\Http\Requests\Admin\StoreTransaksiRequest;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['kategori', 'user', 'approvedBy']);

        // Filter jenis transaksi
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis', $request->jenis);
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
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('penerima', 'like', "%{$search}%");
            });
        }

        $transaksi = $query->latest()->paginate(10);

        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $kategori = KategoriTransaksi::aktif()->get();
        return view('admin.transaksi.create', compact('kategori'));
    }

    public function store(StoreTransaksiRequest $request)
    {
        Transaksi::create([
            'kategori_transaksi_id' => $request->kategori_transaksi_id,
            'jenis' => $request->jenis,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'user_id' => auth()->id(),
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'metode_bayar' => $request->metode_bayar,
            'penerima' => $request->penerima,
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['kategori', 'user', 'approvedBy']);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function pemasukan()
    {
        $pemasukan = Transaksi::with(['kategori', 'user'])
            ->pemasukan()
            ->disetujui()
            ->latest()
            ->paginate(10);

        $totalPemasukan = Transaksi::pemasukan()->disetujui()->sum('jumlah');

        return view('admin.transaksi.pemasukan', compact('pemasukan', 'totalPemasukan'));
    }

    public function pengeluaran()
    {
        $pengeluaran = Transaksi::with(['kategori', 'user'])
            ->pengeluaran()
            ->disetujui()
            ->latest()
            ->paginate(10);

        $totalPengeluaran = Transaksi::pengeluaran()->disetujui()->sum('jumlah');

        return view('admin.transaksi.pengeluaran', compact('pengeluaran', 'totalPengeluaran'));
    }

    public function bukuKas(Request $request)
    {
        $query = Transaksi::with(['kategori'])->disetujui();

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        } else {
            $query->whereMonth('tanggal', now()->month);
        }

        $transaksi = $query->orderBy('tanggal')->get();
        
        $saldo = 0;
        $transaksi->each(function($item) use (&$saldo) {
            if ($item->jenis === 'pemasukan') {
                $saldo += $item->jumlah;
            } else {
                $saldo -= $item->jumlah;
            }
            $item->saldo = $saldo;
        });

        $totalPemasukan = $transaksi->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('jumlah');

        return view('admin.transaksi.buku-kas', compact('transaksi', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    public function rekapHarian(Request $request)
    {
        $date = $request->has('tanggal') ? $request->tanggal : now()->format('Y-m-d');

        $transaksi = Transaksi::with(['kategori'])
            ->disetujui()
            ->whereDate('tanggal', $date)
            ->orderBy('created_at')
            ->get();

        $totalPemasukan = $transaksi->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('admin.transaksi.rekap-harian', compact('transaksi', 'totalPemasukan', 'totalPengeluaran', 'saldo', 'date'));
    }
}