<?php

namespace Database\Seeders;

use App\Models\LokasiGis;
use Illuminate\Database\Seeder;

class LokasiGisSeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            ['Kantor Perbekel Desa Yeh Kuning', 'kantor_desa', 'Banjar Yeh Kuning', 'Jl. Raya Yeh Kuning, Kec. Jembrana', -8.3947220, 114.6575000, 'Pusat pelayanan pemerintahan dan administrasi Desa Yeh Kuning.'],
            ['Balai Banjar Yeh Kuning', 'balai_banjar', 'Banjar Yeh Kuning', 'Banjar Yeh Kuning, Desa Yeh Kuning', -8.3939000, 114.6568000, 'Pusat kegiatan adat, rapat krama banjar, dan posko kegiatan warga.'],
            ['Pantai Yeh Kuning', 'wisata', 'Banjar Kelod', 'Pesisir Selatan Desa Yeh Kuning', -8.4018000, 114.6552000, 'Kawasan wisata pesisir dan sentra aktivitas nelayan tradisional Desa Yeh Kuning.'],
            ['Balai Banjar Tengah', 'balai_banjar', 'Banjar Tengah', 'Banjar Tengah, Desa Yeh Kuning', -8.3915000, 114.6584000, 'Balai pertemuan dan kegiatan sosial masyarakat Banjar Tengah.'],
            ['Balai Banjar Kawan', 'balai_banjar', 'Banjar Kawan', 'Banjar Kawan, Desa Yeh Kuning', -8.3956000, 114.6524000, 'Fasilitas kegiatan masyarakat Banjar Kawan.'],
            ['Balai Banjar Kangin', 'balai_banjar', 'Banjar Kangin', 'Banjar Kangin, Desa Yeh Kuning', -8.3932000, 114.6621000, 'Balai Banjar Dinas dan Adat Banjar Kangin.'],
            ['Puskesmas Pembantu (Pustu) Yeh Kuning', 'kesehatan', 'Banjar Yeh Kuning', 'Jl. Raya Yeh Kuning No. 18', -8.3942000, 114.6581000, 'Layanan kesehatan dasar ibu, anak, dan pemeriksaan umum warga.'],
            ['SD Negeri 1 Yeh Kuning', 'pendidikan', 'Banjar Tengah', 'Jl. Pendidikan Yeh Kuning', -8.3924000, 114.6569000, 'Sekolah Dasar Negeri di wilayah Desa Yeh Kuning.'],
            ['Pura Kahyangan Tiga Desa Yeh Kuning', 'ibadah', 'Banjar Yeh Kuning', 'Desa Adat Yeh Kuning', -8.3951000, 114.6590000, 'Pura Kahyangan Tiga Desa Adat Yeh Kuning.'],
        ];

        foreach ($points as $p) {
            LokasiGis::updateOrCreate(
                ['nama_lokasi' => $p[0]],
                [
                    'kategori' => $p[1],
                    'banjar' => $p[2],
                    'alamat' => $p[3],
                    'latitude' => $p[4],
                    'longitude' => $p[5],
                    'deskripsi' => $p[6],
                    'is_active' => true,
                ]
            );
        }
    }
}
