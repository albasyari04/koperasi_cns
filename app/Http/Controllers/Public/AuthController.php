<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        
        return view('public.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Cek status user
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.',
                ]);
            }

            return $this->redirectBasedOnRole();
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }

        return view('public.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'nik' => 'required|string|unique:anggota,nik|size:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:-17 years',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat_ktp' => 'required|string',
            'pekerjaan' => 'required|string|max:255',
            'status_perkawinan' => 'required|in:belum_menikah,menikah,cerai',
            'nama_ibu_kandung' => 'required|string|max:255',
            'referensi' => 'nullable|string|max:255',
            'agree_terms' => 'required|accepted',
        ]);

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
                'is_active' => false, // Menunggu aktivasi admin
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
                'status_anggota' => 'pending',
                'tanggal_daftar' => now(),
            ]);

            // Log activity
            activity()
                ->causedBy($user)
                ->log('User mendaftar sebagai anggota koperasi');
        });

        return redirect()->route('public.login')
            ->with('success', 'Pendaftaran berhasil! Akun Anda menunggu aktivasi oleh administrator. Anda akan menerima email konfirmasi setelah akun diaktivasi.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showForgotPasswordForm()
    {
        return view('public.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );

        return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPasswordForm(Request $request)
    {
        return view('public.reset-password', [
            'token' => $request->token,
            'email' => $request->email
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status == \Illuminate\Support\Facades\Password::PASSWORD_RESET
            ? redirect()->route('public.login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    private function redirectBasedOnRole()
    {
        $user = Auth::user();
        
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
}