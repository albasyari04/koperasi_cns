<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\User;
use App\Models\Role;
use App\Models\ActivityLog;
use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    protected $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    public function index()
    {
        $pengaturan = Pengaturan::all()->groupBy('group');
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        foreach ($request->except(['_token', '_method']) as $key => $value) {
            Pengaturan::setValue($key, $value);
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function profil()
    {
        return view('admin.pengaturan.profil');
    }

    public function tahunBuku()
    {
        $tahunBuku = Pengaturan::byGroup('tahun_buku')->get();
        return view('admin.pengaturan.tahun-buku', compact('tahunBuku'));
    }

    public function bunga()
    {
        $bunga = Pengaturan::byGroup('bunga')->get();
        return view('admin.pengaturan.bunga', compact('bunga'));
    }

    public function user()
    {
        $users = User::with('roles')->where('id', '!=', auth()->id())->get();
        $roles = Role::all();
        return view('admin.pengaturan.user', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        $user->roles()->attach($request->role);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);
        $user->roles()->sync([$request->role]);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function role()
    {
        $roles = Role::with('permissions')->get();
        $permissions = \App\Models\Permission::byGroup('admin')->get();
        return view('admin.pengaturan.role', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles',
            'display_name' => 'required|string',
            'permissions' => 'required|array',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        $role->permissions()->sync($request->permissions);

        return back()->with('success', 'Role berhasil ditambahkan.');
    }

    public function activityLog()
    {
        $logs = ActivityLog::with(['causer', 'subject'])->latest()->paginate(20);
        return view('admin.pengaturan.activity-log', compact('logs'));
    }

    public function backup()
    {
        $backups = Backup::latest()->paginate(10);
        return view('admin.pengaturan.backup', compact('backups'));
    }

    public function createBackup(Request $request)
    {
        $request->validate([
            'backup_type' => 'required|in:database,files',
            'description' => 'nullable|string',
        ]);

        try {
            $backup = $this->backupService->createBackup(
                $request->backup_type,
                $request->description,
                auth()->id()
            );

            return back()->with('success', 'Backup berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    public function downloadBackup(Backup $backup)
    {
        if (!Storage::disk('backup')->exists($backup->file_path)) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        return Storage::disk('backup')->download($backup->file_path);
    }

    public function restoreBackup(Backup $backup)
    {
        try {
            $this->backupService->restoreBackup($backup);
            return back()->with('success', 'Restore backup berhasil.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal restore backup: ' . $e->getMessage());
        }
    }

    public function deleteBackup(Backup $backup)
    {
        try {
            $this->backupService->deleteBackup($backup);
            return back()->with('success', 'Backup berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus backup: ' . $e->getMessage());
        }
    }
}