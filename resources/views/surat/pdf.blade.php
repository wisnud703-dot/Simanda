<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $surat->jenisSurat->nama_surat }} — {{ $surat->nomor_surat }}</title>
    <style>
        @page { margin: 22mm 22mm 20mm 22mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; color: #111; }
        .kop { text-align: center; border-bottom: 3px double #111; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h3 { margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop h2 { margin: 2px 0; font-size: 16pt; font-weight: bold; text-transform: uppercase; }
        .kop p { margin: 2px 0 0; font-size: 9.5pt; font-style: italic; }
        .judul { text-align: center; margin: 16px 0 18px; }
        .judul h4 { margin: 0; font-size: 13pt; text-transform: uppercase; text-decoration: underline; }
        .judul .nomor { margin-top: 3px; font-size: 11pt; }
        .biodata { width: 100%; border-collapse: collapse; margin: 12px 0 16px 18px; }
        .biodata td { padding: 3px 4px; vertical-align: top; }
        .biodata td:first-child { width: 180px; }
        .biodata td:nth-child(2) { width: 14px; }
        .ttd-wrap { width: 100%; margin-top: 28px; }
        .ttd-box { width: 48%; margin-left: 52%; text-align: center; }
        .qr-box { margin: 8px auto; }
        .footer-note { position: fixed; bottom: 0; left: 0; right: 0; font-size: 8.5pt; color: #555; border-top: 1px solid #ccc; padding-top: 6px; font-family: Arial, sans-serif; }
    </style>
</head>
<body>
    @php
        $identitas = static fn ($teks) => preg_replace('/\bbatu\s*agung\b/iu', 'Yeh Kuning', (string) $teks);
    @endphp
    <div class="kop" style="position:relative; min-height:65px; padding-left:58px; padding-right:58px">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/lambang-surat-jembrana.png'))) }}" width="52" style="position:absolute;left:0;top:0" alt="Lambang Kabupaten Jembrana">
        <h3>Pemerintah Kabupaten {{ $profil?->kabupaten ?? 'Jembrana' }}</h3>
        <h3>Kecamatan {{ $profil?->kecamatan ?? 'Jembrana' }}</h3>
        <h2>Perbekel Desa Yeh Kuning</h2>
        <p>{{ $identitas($profil?->alamat_kantor ?? 'Desa Yeh Kuning, Jembrana, Bali') }} • Telp: {{ $profil?->telepon ?? '+6281995032165' }}</p>
    </div>

    <div class="judul">
        <h4>{{ $surat->jenisSurat->nama_surat }}</h4>
        <div class="nomor">Nomor: {{ $surat->nomor_surat }}</div>
    </div>

    <p style="text-indent: 32px; text-align: justify;">
        {{ $identitas($surat->jenisSurat->template_pembuka) }}
    </p>

    <table class="biodata">
        <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $surat->penduduk->nama_lengkap }}</strong></td></tr>
        <tr><td>NIK</td><td>:</td><td>{{ $surat->penduduk->nik }}</td></tr>
        <tr><td>Tempat / Tanggal Lahir</td><td>:</td><td>{{ $surat->penduduk->ttl }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $surat->penduduk->jenis_kelamin_label }}</td></tr>
        <tr><td>Agama</td><td>:</td><td>{{ $surat->penduduk->agama }}</td></tr>
        <tr><td>Status Perkawinan</td><td>:</td><td>{{ $surat->penduduk->status_perkawinan }}</td></tr>
        <tr><td>Pekerjaan</td><td>:</td><td>{{ $surat->penduduk->pekerjaan ?? '-' }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>{{ $surat->penduduk->alamat }}, {{ $surat->penduduk->banjar }}, Desa Yeh Kuning</td></tr>
        @if (!empty($surat->data_tambahan['nama_usaha']))
            <tr><td>Nama Usaha</td><td>:</td><td><strong>{{ $surat->data_tambahan['nama_usaha'] }}</strong> ({{ $surat->data_tambahan['jenis_usaha'] ?? '-' }})</td></tr>
        @endif
        <tr><td>Keperluan</td><td>:</td><td>{{ $surat->keperluan }}</td></tr>
    </table>

    <p style="text-indent: 32px; text-align: justify;">
        {{ $identitas($surat->jenisSurat->template_penutup) }}
    </p>

    <div class="ttd-wrap">
        <div class="ttd-box">
            <div>Yeh Kuning, {{ optional($surat->tanggal_surat)->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}</div>
            <div>{{ $identitas($profil?->jabatan_kepala_desa ?? 'Perbekel Desa Yeh Kuning') }}</div>
            <div class="qr-box">
                <a href="{{ $verifyUrl }}"><img src="data:image/svg+xml;base64,{{ $qrSvg }}" width="96" height="96" alt="QR Validasi"></a>
            </div>
            <div style="font-size: 8.5pt; color: #0F766E;">Ditandatangani secara elektronik (SiMANDA)</div>
            <div style="margin-top: 4px; font-weight: bold; text-decoration: underline;">{{ $profil?->nama_kepala_desa ?? 'I Nyoman Sudarma, S.Sos.' }}</div>
        </div>
    </div>

    <div class="footer-note">
        Dokumen ini sah dan diterbitkan melalui <strong>SiMANDA Desa Yeh Kuning</strong>. Pindai QR Code atau kunjungi <a href="{{ $verifyUrl }}">{{ $verifyUrl }}</a> untuk memverifikasi keaslian dokumen.
    </div>
</body>
</html>
