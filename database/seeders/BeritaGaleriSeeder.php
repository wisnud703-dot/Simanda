<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaGaleriSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::role('perangkat_desa')->first() ?? User::role('admin')->first();

        $beritas = [
            [
                'judul' => 'Peluncuran Portal Digital SiMANDA Desa Yeh Kuning: Lapor Aduan Cukup Pakai NIK',
                'slug' => 'peluncuran-portal-digital-simanda-desa-yeh-kuning',
                'kategori' => 'Pemerintahan',
                'ringkasan' => 'Warga Desa Yeh Kuning kini dapat menyampaikan laporan dan aspirasi desa secara online cukup dengan memasukkan 16 digit NIK tanpa kata sandi.',
                'isi' => "Pemerintah Desa Yeh Kuning, Kecamatan Jembrana resmi meluncurkan Portal Layanan Digital SiMANDA untuk mempermudah komunikasi antara masyarakat dan perangkat desa.\n\nMelalui fitur Layanan Aduan Warga berbasis NIK, masyarakat yang sudah terdaftar dalam database kependudukan Desa Yeh Kuning dapat langsung masuk tanpa perlu mengingat kata sandi, mengunggah foto bukti kejadian di lapangan, serta memantau progres tindak lanjut secara transparan mulai dari tahap Menunggu, Diproses, hingga Selesai.",
                'gambar' => 'images/berita-layanan-digital.png',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'judul' => 'Gerakan Bersih Pantai Yeh Kuning Bersama Krama Banjar dan Sekaa Teruna',
                'slug' => 'gerakan-bersih-pantai-yeh-kuning-bersama-krama',
                'kategori' => 'Wisata & Pesisir',
                'ringkasan' => 'Ratusan warga dari lima banjar di Desa Yeh Kuning bahu-membahu membersihkan kawasan pesisir Pantai Yeh Kuning untuk menjaga kebersihan wisata bahari.',
                'isi' => "Kegiatan gotong royong bersih pantai digelar sejak pukul 06.30 WITA di sepanjang pesisir Pantai Yeh Kuning. Aksi ini melibatkan perangkat desa, kelompok nelayan, Sekaa Teruna, dan pelajar.\n\nSampah plastik dipilah langsung di lokasi untuk dikelola bersama bank sampah desa guna menjaga kelestarian pesisir Jembrana.",
                'gambar' => 'images/berita-pesisir-bersih.png',
                'is_featured' => false,
                'published_at' => now()->subDays(3),
            ],
            [
                'judul' => 'Musrenbangdes Yeh Kuning Tetapkan Prioritas Drainase, PJU, dan UMKM Pesisir',
                'slug' => 'musrenbangdes-yeh-kuning-prioritas-infrastruktur-umkm',
                'kategori' => 'Pembangunan',
                'ringkasan' => 'Hasil musyawarah desa menyepakati peningkatan saluran drainase antardusun, penambahan lampu jalan, serta pelatihan kemasan bagi pelaku UMKM lokal.',
                'isi' => "Pemerintah Desa Yeh Kuning bersama BPD dan tokoh masyarakat menyusun daftar prioritas pembangunan desa tahun anggaran mendatang.\n\nFokus utama meliputi perbaikan saluran drainase di kawasan rawan genangan, pemeliharaan penerangan jalan umum, serta dukungan pemasaran digital bagi produk olahan hasil laut dan pertanian warga.",
                'gambar' => 'images/berita-musrenbangdes.png',
                'is_featured' => false,
                'published_at' => now()->subDays(6),
            ],
        ];

        foreach ($beritas as $b) {
            Berita::updateOrCreate(
                ['slug' => $b['slug']],
                [...$b, 'is_published' => true, 'author_id' => $author?->id]
            );
        }

        $galeris = [
            ['Panorama Pesisir Pantai Yeh Kuning', 'Wisata & Alam', 'Suasana pagi hari di pesisir selatan Desa Yeh Kuning, Kecamatan Jembrana.', 'images/galeri-pantai.png', now()->subDays(2)],
            ['Gotong Royong Kebersihan Banjar', 'Gotong Royong', 'Warga lima banjar bersama menjaga kebersihan saluran air dan lingkungan desa.', 'images/galeri-gotong-royong.png', now()->subDays(5)],
            ['Kantor Perbekel Desa Yeh Kuning', 'Kegiatan Desa', 'Pusat pelayanan administrasi dan koordinasi pemerintahan Desa Yeh Kuning.', 'images/galeri-kantor-desa.png', now()->subDays(8)],
            ['Bazar UMKM & Olahan Hasil Laut', 'UMKM & Potensi', 'Pameran produk kreatif dan kuliner lokal binaan PKK serta BUMDes Yeh Kuning.', 'images/galeri-umkm.png', now()->subDays(10)],
            ['Rapat Koordinasi Musrenbangdes', 'Kegiatan Desa', 'Dialog terbuka bersama perwakilan banjar merumuskan prioritas pembangunan.', 'images/berita-musrenbangdes.png', now()->subDays(12)],
            ['Aksi Pelestarian Pantai Jembrana', 'Wisata & Alam', 'Kolaborasi generasi muda desa menjaga kebersihan kawasan pesisir Bali Barat.', 'images/berita-pesisir-bersih.png', now()->subDays(15)],
        ];

        foreach ($galeris as $g) {
            Galeri::updateOrCreate(
                ['judul' => $g[0]],
                [
                    'kategori' => $g[1],
                    'keterangan' => $g[2],
                    'gambar' => $g[3],
                    'is_featured' => true,
                    'tanggal_kegiatan' => $g[4]->toDateString(),
                    'author_id' => $author?->id,
                ]
            );
        }
    }
}
