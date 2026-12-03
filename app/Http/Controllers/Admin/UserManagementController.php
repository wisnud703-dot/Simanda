<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['roles', 'penduduk'])->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->string('role')->trim()->toString()) {
            $query->role($role);
        }

        $users = $query->paginate(15)->withQueryString();

        $pendudukBelumPunyaAkun = Penduduk::doesntHave('user')
            ->whereIn('status_penduduk', ['tetap', 'pendatang'])
            ->orderBy('banjar')
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.users.index', compact('users', 'pendudukBelumPunyaAkun'));
    }

    public function storeWarga(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'penduduk_id' => ['required', 'exists:penduduks,id', 'unique:users,penduduk_id'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'initial_password' => ['nullable', 'string', 'min:6', 'max:32'],
        ], [
            'penduduk_id.unique' => 'Penduduk ini sudah memiliki akun SiMANDA.',
        ]);

        $penduduk = Penduduk::findOrFail($validated['penduduk_id']);
        $plainPassword = ! empty($validated['initial_password'])
            ? $validated['initial_password']
            : 'BTG'.Str::upper(Str::random(5)).random_int(10, 99);

        $user = User::create([
            'penduduk_id' => $penduduk->id,
            'name' => $penduduk->nama_lengkap,
            'nik' => $penduduk->nik,
            'email' => $validated['email'] ?: null,
            'password' => Hash::make($plainPassword),
            'must_change_password' => true,
            'is_active' => true,
            'jabatan' => 'Warga '.$penduduk->banjar,
        ]);

        $user->assignRole('warga');

        return back()
            ->with('success', "Akun warga untuk {$penduduk->nama_lengkap} berhasil dibuat.")
            ->with('generated_credential', [
                'nama' => $penduduk->nama_lengkap,
                'nik' => $penduduk->nik,
                'password' => $plainPassword,
                'no_hp' => $penduduk->no_hp,
                'banjar' => $penduduk->banjar,
            ]);
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'digits:16', 'unique:users,nik'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:admin,perangkat_desa,kepala_desa'],
            'jabatan' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'] ?: null,
            'email' => $validated['email'],
            'jabatan' => $validated['jabatan'],
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
            'is_active' => true,
        ]);

        $user->assignRole($validated['role']);

        return back()->with('success', "Akun {$validated['role']} atas nama {$user->name} berhasil ditambahkan.");
    }

    public function toggleActive(User $user, Request $request): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status akun '.$user->name.' berhasil diperbarui.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $newPassword = 'BTG'.Str::upper(Str::random(5)).random_int(10, 99);
        $user->update([
            'password' => Hash::make($newPassword),
            'must_change_password' => true,
        ]);

        return back()
            ->with('success', "Password {$user->name} berhasil direset.")
            ->with('generated_credential', [
                'nama' => $user->name,
                'nik' => $user->nik ?? $user->email,
                'password' => $newPassword,
                'no_hp' => $user->penduduk?->no_hp,
                'banjar' => $user->penduduk?->banjar ?? $user->jabatan,
            ]);
    }
}
