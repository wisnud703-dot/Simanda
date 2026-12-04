<?php

namespace Database\Seeders;

use App\Models\ProfilDesa;
use Illuminate\Database\Seeder;

class ProfilDesaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilDesa::updateOrCreate(
            ['id' => 1],
            [
                'nama_desa' => 'Desa Yeh Kuning',
                'kecamatan' => 'Jembrana',
                'kabupaten' => 'Jembrana',
                'provinsi' => 'Bali',
                'kode_pos' => '82118',
                'kode_desa' => '51.01.05.2008',
                'alamat_kantor' => 'Jl. Raya Yeh Kuning, Banjar Yeh Kuning, Desa Yeh Kuning, Kec. Jembrana, Kab. Jembrana, Bali 82118',
                'telepon' => '+6281995032165',
                'email' => 'pemdes@yehkuning-jembrana.desa.id',
                'website' => 'https://yehkuning-jembrana.desa.id',
                'nama_kepala_desa' => 'Perbekel Desa Yeh Kuning',
                'jabatan_kepala_desa' => 'Perbekel Desa Yeh Kuning',
                'nip_kepala_desa' => '-',
                'visi' => 'Mewujudkan Desa Yeh Kuning yang Maju, Mandiri, Transparan, dan Berkelanjutan Berlandaskan Tri Hita Karana.',
                'misi' => "1. Menghadirkan pelayanan publik dan pengaduan masyarakat yang cepat, terbuka, dan responsif.\n2. Mengembangkan potensi pesisir Pantai Yeh Kuning, pertanian, dan UMKM lokal.\n3. Memperkuat tata kelola data kependudukan dan pemetaan wilayah desa secara digital.\n4. Menjaga kelestarian adat, budaya, dan lingkungan pesisir Desa Yeh Kuning.",
                'latitude' => -8.3947220,
                'longitude' => 114.6575000,
                'logo_path' => config('simanda.logo_url'),
            ]
        );
    }
}
