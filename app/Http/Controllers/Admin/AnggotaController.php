<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use App\Http\Requests\Admin\StoreAnggotaRequest;
use App\Http\Requests\Admin\UpdateAnggotaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::with('user');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status_anggota', $request->status);
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_anggota', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $anggota = $query->latest()->paginate(10);

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(StoreAnggotaRequest $request)
    {
        DB::transaction(function () use ($request) {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'address' => $request->alamat_ktp,
                'birth_date' => $request->tanggal_lahir,
                'gender' => $request->jenis_kelamin,
                'is_active' => true,
            ]);

            // Assign role user
            $user->roles()->attach(2); // role user

            // Generate kode anggota
            $lastAnggota = Anggota::withTrashed()->latest()->first();
            $nextId = $lastAnggota ? intval(substr($lastAnggota->kode_anggota, 3)) + 1 : 1;
            $kodeAnggota = 'AGT' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

            // Create anggota
            Anggota::create([
                'kode_anggota' => $kodeAnggota,
                'user_id' => $user->id,
                'nik' => $request->nik,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'status_perkawinan' => $request->status_perkawinan,
                'pekerjaan' => $request->pekerjaan,
                'alamat_ktp' => $request->alamat_ktp,
                'alamat_domisili' => $request->alamat_domisili ?? $request->alamat_ktp,
                'nama_ibu_kandung' => $request->nama_ibu_kandung,
                'referensi' => $request->referensi,
                'status_anggota' => 'aktif',
                'tanggal_daftar' => now(),
                'catatan' => $request->catatan,
            ]);
        });

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Anggota $anggota)
    {
        $anggota->load(['user', 'simpanan', 'pinjaman.angsuran']);
        
        $totalSimpanan = $anggota->totalSimpanan();
        $totalPinjamanAktif = $anggota->totalPinjamanAktif();
        
        return view('admin.anggota.show', compact('anggota', 'totalSimpanan', 'totalPinjamanAktif'));
    }

    public function edit(Anggota $anggota)
    {
        $anggota->load('user');
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(UpdateAnggotaRequest $request, Anggota $anggota)
    {
        DB::transaction(function () use ($request, $anggota) {
            // Update user
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->alamat_ktp,
                'birth_date' => $request->tanggal_lahir,
                'gender' => $request->jenis_kelamin,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $anggota->user->update($userData);

            // Update anggota
            $anggota->update([
                'nik' => $request->nik,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'status_perkawinan' => $request->status_perkawinan,
                'pekerjaan' => $request->pekerjaan,
                'alamat_ktp' => $request->alamat_ktp,
                'alamat_domisili' => $request->alamat_domisili ?? $request->alamat_ktp,
                'nama_ibu_kandung' => $request->nama_ibu_kandung,
                'referensi' => $request->referensi,
                'status_anggota' => $request->status_anggota,
                'catatan' => $request->catatan,
            ]);
        });

        return redirect()->route('admin.anggota.show', $anggota)
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        DB::transaction(function () use ($anggota) {
            $anggota->user->update(['is_active' => false]);
            $anggota->update(['status_anggota' => 'non-aktif']);
            $anggota->delete();
        });

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil dinonaktifkan.');
    }

    public function activate(Anggota $anggota)
    {
        $anggota->update(['status_anggota' => 'aktif']);
        $anggota->user->update(['is_active' => true]);

        return back()->with('success', 'Anggota berhasil diaktifkan.');
    }
}