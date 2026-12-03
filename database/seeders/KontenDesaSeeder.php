<?php

namespace Database\Seeders;

use App\Models\Aduan;
use App\Models\Agenda;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;

class KontenDesaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::role('admin')->first();
        $perangkat = User::role('perangkat_desa')->first();
        $warga = User::role('warga')->first();

        Pengumuman::updateOrCreate(
            ['slug' => 'layanan-aduan-online-desa-yeh-kuning-nik'],
            [
                'judul' => 'Layanan Aduan Warga Desa Yeh Kuning Kini Cukup Login Menggunakan NIK',
                'kategori' => 'Layanan Publik',
                'ringkasan' => 'Warga Desa Yeh Kuning yang sudah terdata di Kantor Desa dapat langsung masuk ke Portal Aduan Warga cukup dengan 16 digit NIK tanpa kata sandi.',
                'isi' => "Untuk mempermudah masyarakat dalam menyampaikan laporan infrastruktur, kebersihan, maupun aspirasi desa, Pemerintah Desa Yeh Kuning menghadirkan Portal Aduan Warga berbasis NIK.\n\nWarga tidak perlu membuat akun atau mengingat kata sandi—cukup masukkan 16 digit NIK yang terdaftar di database kependudukan desa.",
                'is_pinned' => true,
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'author_id' => $perangkat?->id ?? $admin?->id,
            ]
        );

        Pengumuman::updateOrCreate(
            ['slug' => 'jadwal-posyandu-desa-yeh-kuning'],
            [
                'judul' => 'Jadwal Posyandu Balita & Lansia di Seluruh Banjar Desa Yeh Kuning',
                'kategori' => 'Kesehatan',
                'ringkasan' => 'Pelayanan penimbangan balita, pemberian vitamin, serta cek kesehatan lansia rutin di Balai Banjar masing-masing mulai pukul 08.00 WITA.',
                'isi' => "Dihimbau kepada seluruh warga Desa Yeh Kuning agar hadir mengikuti kegiatan Posyandu rutin di Balai Banjar masing-masing dengan membawa buku KIA / kartu pemeriksaan.",
                'is_pinned' => false,
                'is_published' => true,
                'published_at' => now()->subDays(4),
                'author_id' => $perangkat?->id ?? $admin?->id,
            ]
        );

        Agenda::updateOrCreate(
            ['judul' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) Yeh Kuning'],
            [
                'deskripsi' => 'Pembahasan prioritas perbaikan drainase, lampu penerangan jalan, dan pengembangan kawasan pesisir Pantai Yeh Kuning.',
                'tanggal_mulai' => now()->addDays(4)->toDateString(),
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '12:30',
                'lokasi' => 'Aula Kantor Perbekel Desa Yeh Kuning',
                'banjar' => 'Banjar Yeh Kuning',
                'penyelenggara' => 'Pemerintah Desa & BPD Yeh Kuning',
                'status' => 'terjadwal',
                'author_id' => $perangkat?->id,
            ]
        );

        Agenda::updateOrCreate(
            ['judul' => 'Gotong Royong Bersih Pantai & Saluran Drainase Desa'],
            [
                'deskripsi' => 'Kerja bakti bersama seluruh krama banjar menjaga kebersihan pesisir dan kelancaran saluran air desa.',
                'tanggal_mulai' => now()->addDays(7)->toDateString(),
                'waktu_mulai' => '07:00',
                'waktu_selesai' => '10:00',
                'lokasi' => 'Kawasan Pantai Yeh Kuning & Banjar Kelod',
                'banjar' => 'Banjar Kelod',
                'penyelenggara' => 'Kelian Banjar Dinas & Sekaa Teruna',
                'status' => 'terjadwal',
                'author_id' => $perangkat?->id,
            ]
        );

        if ($warga && $warga->penduduk) {
            Aduan::firstOrCreate(
                ['judul' => 'Lampu Penerangan Jalan Umum (PJU) Padam di Pertigaan Banjar Yeh Kuning'],
                [
                    'user_id' => $warga->id,
                    'penduduk_id' => $warga->penduduk_id,
                    'kategori' => 'Infrastruktur & Jalan',
                    'isi_aduan' => 'Mohon perbaikan dua titik lampu PJU di pertigaan utara Balai Banjar Yeh Kuning yang padam sejak 3 hari lalu sehingga gelap saat malam hari.',
                    'lokasi_kejadian' => 'Pertigaan Utara Balai Banjar Yeh Kuning',
                    'banjar' => 'Banjar Yeh Kuning',
                    'status' => 'diproses',
                    'tanggapan' => 'Terima kasih atas laporannya. Tim teknis desa sudah menjadwalkan pengecekan dan penggantian bohlam LED besok pagi.',
                    'ditanggapi_oleh' => $perangkat?->id,
                    'ditanggapi_at' => now()->subHours(5),
                ]
            );
        }
    }
}
