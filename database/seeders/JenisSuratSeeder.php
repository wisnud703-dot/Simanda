<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_surat' => 'SKU',
                'nama_surat' => 'Surat Keterangan Usaha (SKU)',
                'kode_klasifikasi' => '503',
                'deskripsi' => 'Surat keterangan resmi yang menyatakan warga memiliki kegiatan usaha produktif di wilayah Desa Yeh Kuning.',
                'syarat_dokumen' => ['Scan / Foto KTP Elektronik', 'Kartu Keluarga (KK)', 'Foto Lokasi Usaha (Opsional)'],
                'template_pembuka' => 'Yang bertanda tangan di bawah ini Perbekel Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, Provinsi Bali, dengan ini menerangkan bahwa:',
                'template_penutup' => 'Berdasarkan pengamatan dan data kependudukan di Kantor Desa Yeh Kuning, yang bersangkutan benar memiliki dan menjalankan kegiatan usaha di wilayah Desa Yeh Kuning. Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],
            [
                'kode_surat' => 'SKTM',
                'nama_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'kode_klasifikasi' => '401',
                'deskripsi' => 'Surat keterangan untuk pengajuan bantuan sosial, keringanan biaya pendidikan, maupun layanan kesehatan.',
                'syarat_dokumen' => ['Scan / Foto KTP', 'Kartu Keluarga (KK)', 'Pengantar Kelian Banjar Dinas'],
                'template_pembuka' => 'Yang bertanda tangan di bawah ini Perbekel Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, menerangkan dengan sesungguhnya bahwa:',
                'template_penutup' => 'Nama tersebut di atas benar merupakan warga Desa Yeh Kuning yang tergolong keluarga kurang mampu secara ekonomi. Demikian surat keterangan ini diberikan agar dapat dipergunakan sesuai keperluan.',
            ],
            [
                'kode_surat' => 'SKD',
                'nama_surat' => 'Surat Keterangan Domisili',
                'kode_klasifikasi' => '470',
                'deskripsi' => 'Surat keterangan resmi tempat tinggal / domisili penduduk di wilayah Desa Yeh Kuning.',
                'syarat_dokumen' => ['Scan / Foto KTP', 'Kartu Keluarga (KK)'],
                'template_pembuka' => 'Yang bertanda tangan di bawah ini Perbekel Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, dengan ini menerangkan bahwa:',
                'template_penutup' => 'Yang bersangkutan benar berdomisili dan bertempat tinggal tetap di alamat tersebut di atas pada wilayah Desa Yeh Kuning. Surat ini berlaku selama 3 (tiga) bulan sejak tanggal diterbitkan.',
            ],
            [
                'kode_surat' => 'SKBM',
                'nama_surat' => 'Surat Keterangan Belum Menikah',
                'kode_klasifikasi' => '474.2',
                'deskripsi' => 'Surat keterangan status perkawinan belum menikah untuk keperluan administrasi pernikahan atau lamaran kerja.',
                'syarat_dokumen' => ['Scan / Foto KTP', 'Kartu Keluarga (KK)'],
                'template_pembuka' => 'Yang bertanda tangan di bawah ini Perbekel Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, menerangkan bahwa:',
                'template_penutup' => 'Sepanjang pengetahuan kami dan berdasarkan catatan administrasi kependudukan Desa Yeh Kuning, yang bersangkutan hingga surat ini diterbitkan berstatus BELUM PERNAH MENIKAH.',
            ],
            [
                'kode_surat' => 'SPSKCK',
                'nama_surat' => 'Surat Pengantar SKCK',
                'kode_klasifikasi' => '331',
                'deskripsi' => 'Surat pengantar dari Pemerintah Desa untuk pengurusan Surat Keterangan Catatan Kepolisian di Polres Jembrana.',
                'syarat_dokumen' => ['Scan / Foto KTP', 'Kartu Keluarga (KK)', 'Pas Foto 4x6'],
                'template_pembuka' => 'Yang bertanda tangan di bawah ini Perbekel Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, memberikan pengantar kepada:',
                'template_penutup' => 'Yang bersangkutan berkelakuan baik, tidak pernah tersangkut perkara pidana, dan memerlukan surat pengantar untuk pengurusan SKCK. Atas perhatian dan kerja samanya kami ucapkan terima kasih.',
            ],
        ];

        foreach ($items as $item) {
            JenisSurat::updateOrCreate(['kode_surat' => $item['kode_surat']], $item);
        }
    }
}
