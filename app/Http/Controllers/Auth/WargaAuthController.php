<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WargaAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login-warga');
    }

    /**
     * Warga login cukup memasukkan 16 digit NIK yang terdaftar di tabel penduduks
     * Desa Yeh Kuning — tanpa kata sandi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
        ], [
            'nik.required' => 'Masukkan 16 digit NIK Anda.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
        ]);

        $throttleKey = 'warga-login|'.$validated['nik'].'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'nik' => "Terlalu banyak percobaan. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $penduduk = Penduduk::where('nik', $validated['nik'])
            ->whereIn('status_penduduk', ['tetap', 'pendatang'])
            ->first();

        if (! $penduduk) {
            RateLimiter::hit($throttleKey);
            throw ValidationException::withMessages([
                'nik' => 'NIK tidak ditemukan atau belum terdaftar aktif di database kependudukan Desa Yeh Kuning. Hubungi Kantor Desa untuk pendataan.',
            ]);
        }

        // Temukan atau buat akun warga secara otomatis tertaut ke data penduduk
        $user = User::where('penduduk_id', $penduduk->id)
            ->orWhere('nik', $penduduk->nik)
            ->first();

        if (! $user) {
            $user = User::create([
                'penduduk_id' => $penduduk->id,
                'name' => $penduduk->nama_lengkap,
                'nik' => $penduduk->nik,
                'password' => Hash::make(Str::random(32)),
                'must_change_password' => false,
                'is_active' => true,
                'jabatan' => 'Warga '.$penduduk->banjar,
            ]);
            $user->assignRole('warga');
        } else {
            if (! $user->is_active) {
                throw ValidationException::withMessages([
                    'nik' => 'Akses NIK Anda sedang dinonaktifkan oleh Admin Desa.',
                ]);
            }
            if ($user->hasAnyRole(['admin', 'perangkat_desa', 'kepala_desa'])) {
                throw ValidationException::withMessages([
                    'nik' => 'NIK ini terdaftar sebagai Perangkat/Admin. Silakan gunakan halaman Login Perangkat Desa.',
                ]);
            }
            $user->forceFill([
                'must_change_password' => false,
                'last_login_at' => now(),
            ])->save();
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', "Om Swastyastu, {$penduduk->nama_lengkap}! Anda masuk ke Portal Aduan Warga Desa Yeh Kuning.");
    }
}
