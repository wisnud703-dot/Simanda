<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'users.manage',
            'profil_desa.manage',
            'backup.manage',
            'penduduk.view',
            'penduduk.manage',
            'surat.view',
            'surat.create',
            'surat.verify',
            'surat.approve',
            'aduan.view',
            'aduan.create',
            'aduan.respond',
            'pengumuman.manage',
            'agenda.manage',
            'berita.manage',
            'galeri.manage',
            'gis.view',
            'gis.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $perangkat = Role::firstOrCreate(['name' => 'perangkat_desa']);
        $perangkat->syncPermissions([
            'users.manage',
            'penduduk.view',
            'penduduk.manage',
            'surat.view',
            'surat.create',
            'surat.verify',
            'aduan.view',
            'aduan.respond',
            'pengumuman.manage',
            'agenda.manage',
            'berita.manage',
            'galeri.manage',
            'gis.view',
            'gis.manage',
        ]);

        $kepalaDesa = Role::firstOrCreate(['name' => 'kepala_desa']);
        $kepalaDesa->syncPermissions([
            'penduduk.view',
            'surat.view',
            'surat.approve',
            'aduan.view',
            'gis.view',
        ]);

        // Warga fokus khusus pada Layanan Aduan Warga (tanpa surat)
        $warga = Role::firstOrCreate(['name' => 'warga']);
        $warga->syncPermissions([
            'aduan.view',
            'aduan.create',
        ]);
    }
}
