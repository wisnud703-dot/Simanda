<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use Illuminate\Database\Seeder;

class PendudukSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['5101051204900001', '5101050101120001', 'I Putu Agus Mahendra', 'Jembrana', '1990-04-12', 'L', 'Jl. Raya Yeh Kuning No. 12', 'Banjar Yeh Kuning', 'Hindu', 'Sarjana (S1)', 'Wiraswasta', 'Kawin', 'tetap', '081995032165'],
            ['5101055508920002', '5101050101120001', 'Ni Luh Putu Sari Dewi', 'Negara', '1992-08-15', 'P', 'Jl. Raya Yeh Kuning No. 12', 'Banjar Yeh Kuning', 'Hindu', 'Sarjana (S1)', 'Guru / Pengajar', 'Kawin', 'tetap', '081995032166'],
            ['5101052002850003', '5101050101120002', 'I Made Budiarta', 'Jembrana', '1985-02-20', 'L', 'Gang Pesisir No. 5', 'Banjar Yeh Kuning', 'Hindu', 'SMA / SMK / Sederajat', 'Nelayan', 'Kawin', 'tetap', '081236789001'],
            ['5101056103880004', '5101050101120002', 'Ni Komang Ayu Lestari', 'Jembrana', '1988-03-21', 'P', 'Gang Pesisir No. 5', 'Banjar Yeh Kuning', 'Hindu', 'SMA / SMK / Sederajat', 'Pedagang UMKM', 'Kawin', 'tetap', '081236789002'],
            ['5101051011010005', '5101050101120003', 'I Ketut Aditya Pratama', 'Negara', '2001-11-10', 'L', 'Jl. Tengah Desa No. 8', 'Banjar Tengah', 'Hindu', 'Diploma (D1-D3)', 'Karyawan Swasta', 'Belum Kawin', 'tetap', '085738112201'],
            ['5101054505990006', '5101050101120004', 'Ni Kadek Wulan Purnama', 'Jembrana', '1999-05-05', 'P', 'Jl. Tengah Selatan No. 3', 'Banjar Tengah', 'Hindu', 'Sarjana (S1)', 'Perawat / Tenaga Kesehatan', 'Belum Kawin', 'tetap', '085738112202'],
            ['5101050809720007', '5101050101120005', 'I Wayan Suardana', 'Jembrana', '1972-09-08', 'L', 'Jl. Kawan Timur No. 19', 'Banjar Kawan', 'Hindu', 'SMP / Sederajat', 'Petani', 'Kawin', 'tetap', '081337004401'],
            ['5101055212750008', '5101050101120005', 'Ni Nyoman Sumerti', 'Jembrana', '1975-12-12', 'P', 'Jl. Kawan Timur No. 19', 'Banjar Kawan', 'Hindu', 'SD / Sederajat', 'Ibu Rumah Tangga', 'Kawin', 'tetap', '081337004402'],
            ['5101051407950009', '5101050101120006', 'Ahmad Fauzi Ramadhan', 'Jembrana', '1995-07-14', 'L', 'Jl. Pantai Kelod No. 7', 'Banjar Kelod', 'Islam', 'SMA / SMK / Sederajat', 'Nelayan', 'Kawin', 'tetap', '082144556601'],
            ['5101054901970010', '5101050101120006', 'Siti Nurhaliza', 'Negara', '1997-01-09', 'P', 'Jl. Pantai Kelod No. 7', 'Banjar Kelod', 'Islam', 'SMA / SMK / Sederajat', 'Pedagang UMKM', 'Kawin', 'tetap', '082144556602'],
            ['5101052306600011', '5101050101120007', 'I Gusti Ngurah Raka', 'Jembrana', '1960-06-23', 'L', 'Jl. Kangin Sari No. 2', 'Banjar Kangin', 'Hindu', 'SMA / SMK / Sederajat', 'Pensiunan', 'Kawin', 'tetap', '081805443301'],
            ['5101056404640012', '5101050101120007', 'I Gusti Ayu Kartini', 'Jembrana', '1964-04-24', 'P', 'Jl. Kangin Sari No. 2', 'Banjar Kangin', 'Hindu', 'SMP / Sederajat', 'Ibu Rumah Tangga', 'Kawin', 'tetap', '081805443302'],
            ['5101051108080013', '5101050101120002', 'I Gede Surya Saputra', 'Negara', '2008-08-11', 'L', 'Gang Pesisir No. 5', 'Banjar Yeh Kuning', 'Hindu', 'SMP / Sederajat', 'Pelajar / Mahasiswa', 'Belum Kawin', 'tetap', null],
            ['5101051903830015', '5101050101120008', 'I Komang Triyana', 'Jembrana', '1983-03-19', 'L', 'Jl. Kangin Barat No. 11', 'Banjar Kangin', 'Hindu', 'Diploma (D1-D3)', 'PNS / ASN', 'Kawin', 'tetap', '081239887701'],
            ['5101050305940017', '5101050101120009', 'I Kadek Yoga Permana', 'Jembrana', '1994-05-03', 'L', 'Jl. Kelod Pesisir No. 14', 'Banjar Kelod', 'Hindu', 'Sarjana (S1)', 'Teknisi / IT', 'Belum Kawin', 'tetap', '087861223301'],
        ];

        foreach ($rows as $r) {
            Penduduk::updateOrCreate(
                ['nik' => $r[0]],
                [
                    'no_kk' => $r[1],
                    'nama_lengkap' => $r[2],
                    'tempat_lahir' => $r[3],
                    'tanggal_lahir' => $r[4],
                    'jenis_kelamin' => $r[5],
                    'alamat' => $r[6],
                    'banjar' => $r[7],
                    'agama' => $r[8],
                    'pendidikan' => $r[9],
                    'pekerjaan' => $r[10],
                    'status_perkawinan' => $r[11],
                    'status_penduduk' => $r[12],
                    'no_hp' => $r[13],
                ]
            );
        }
    }
}
