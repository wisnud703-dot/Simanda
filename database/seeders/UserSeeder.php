<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Sistem (Karanita Tech / Operator Desa)
        $admin = User::updateOrCreate(
            ['email' => 'admin@simanda.desa.id'],
            [
                'name' => 'Admin SiMANDA',
                'nik' => '5101050000000001',
                'password' => Hash::make('Admin@12345'),
                'must_change_password' => false,
                'is_active' => true,
                'jabatan' => 'Administrator Sistem',
            ]
        );
        $admin->syncRoles(['admin']);

        // 2. Perangkat Desa (Kasi Pelayanan)
        $perangkat = User::updateOrCreate(
            ['email' => 'perangkat@simanda.desa.id'],
            [
                'name' => 'Ni Luh Gede Ratna, S.AP.',
                'nik' => '5101050000000002',
                'password' => Hash::make('Perangkat@123'),
                'must_change_password' => false,
                'is_active' => true,
                'jabatan' => 'Kasi Pelayanan & Pemerintahan',
            ]
        );
        $perangkat->syncRoles(['perangkat_desa']);

        // 3. Kepala Desa / Perbekel
        $kades = User::updateOrCreate(
            ['email' => 'perbekel@simanda.desa.id'],
            [
                'name' => 'I Nyoman Sudarma, S.Sos.',
                'nik' => '5101050000000003',
                'password' => Hash::make('Perbekel@123'),
                'must_change_password' => false,
                'is_active' => true,
                'jabatan' => 'Perbekel Desa Batuagung',
            ]
        );
        $kades->syncRoles(['kepala_desa']);

        // 4. Akun Warga Aktif (sudah ganti password)
        $penduduk1 = Penduduk::where('nik', '5101051204900001')->first();
        if ($penduduk1) {
            $warga1 = User::updateOrCreate(
                ['nik' => $penduduk1->nik],
                [
                    'penduduk_id' => $penduduk1->id,
                    'name' => $penduduk1->nama_lengkap,
                    'email' => 'agus.mahendra@warga.desa.id',
                    'password' => Hash::make('Warga@12345'),
                    'must_change_password' => false,
                    'is_active' => true,
                    'jabatan' => 'Warga '.$penduduk1->banjar,
                ]
            );
            $warga1->syncRoles(['warga']);
        }

        // 5. Akun Warga Baru (demonstrasi wajib ganti password saat login pertama)
        $penduduk2 = Penduduk::where('nik', '5101052002850003')->first();
        if ($penduduk2) {
            $warga2 = User::updateOrCreate(
                ['nik' => $penduduk2->nik],
                [
                    'penduduk_id' => $penduduk2->id,
                    'name' => $penduduk2->nama_lengkap,
                    'email' => null,
                    'password' => Hash::make('Batuagung2026'),
                    'must_change_password' => true,
                    'is_active' => true,
                    'jabatan' => 'Warga '.$penduduk2->banjar,
                ]
            );
            $warga2->syncRoles(['warga']);
        }
    }
}
