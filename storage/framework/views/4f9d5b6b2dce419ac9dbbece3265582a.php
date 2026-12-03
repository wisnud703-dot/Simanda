<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?php echo e($surat->jenisSurat->nama_surat); ?> — <?php echo e($surat->nomor_surat); ?></title>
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
    <div class="kop">
        <h3>Pemerintah Kabupaten <?php echo e($profil?->kabupaten ?? 'Jembrana'); ?></h3>
        <h3>Kecamatan <?php echo e($profil?->kecamatan ?? 'Jembrana'); ?></h3>
        <h2>Perbekel <?php echo e($profil?->nama_desa ?? 'Desa Yeh Kuning'); ?></h2>
        <p><?php echo e($profil?->alamat_kantor ?? 'Jl. Raya Yeh Kuning, Banjar Sawe, Desa Yeh Kuning, Jembrana - Bali'); ?> • Telp: <?php echo e($profil?->telepon ?? '+6281995032165'); ?></p>
    </div>

    <div class="judul">
        <h4><?php echo e($surat->jenisSurat->nama_surat); ?></h4>
        <div class="nomor">Nomor: <?php echo e($surat->nomor_surat); ?></div>
    </div>

    <p style="text-indent: 32px; text-align: justify;">
        <?php echo e($surat->jenisSurat->template_pembuka); ?>

    </p>

    <table class="biodata">
        <tr><td>Nama Lengkap</td><td>:</td><td><strong><?php echo e($surat->penduduk->nama_lengkap); ?></strong></td></tr>
        <tr><td>NIK</td><td>:</td><td><?php echo e($surat->penduduk->nik); ?></td></tr>
        <tr><td>Tempat / Tanggal Lahir</td><td>:</td><td><?php echo e($surat->penduduk->ttl); ?></td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td><?php echo e($surat->penduduk->jenis_kelamin_label); ?></td></tr>
        <tr><td>Agama</td><td>:</td><td><?php echo e($surat->penduduk->agama); ?></td></tr>
        <tr><td>Status Perkawinan</td><td>:</td><td><?php echo e($surat->penduduk->status_perkawinan); ?></td></tr>
        <tr><td>Pekerjaan</td><td>:</td><td><?php echo e($surat->penduduk->pekerjaan ?? '-'); ?></td></tr>
        <tr><td>Alamat</td><td>:</td><td><?php echo e($surat->penduduk->alamat); ?>, <?php echo e($surat->penduduk->banjar); ?>, <?php echo e($profil?->nama_desa ?? 'Desa Yeh Kuning'); ?></td></tr>
        <?php if(!empty($surat->data_tambahan['nama_usaha'])): ?>
            <tr><td>Nama Usaha</td><td>:</td><td><strong><?php echo e($surat->data_tambahan['nama_usaha']); ?></strong> (<?php echo e($surat->data_tambahan['jenis_usaha'] ?? '-'); ?>)</td></tr>
        <?php endif; ?>
        <tr><td>Keperluan</td><td>:</td><td><?php echo e($surat->keperluan); ?></td></tr>
    </table>

    <p style="text-indent: 32px; text-align: justify;">
        <?php echo e($surat->jenisSurat->template_penutup); ?>

    </p>

    <div class="ttd-wrap">
        <div class="ttd-box">
            <div>Yeh Kuning, <?php echo e(optional($surat->approved_at)->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y')); ?></div>
            <div><?php echo e($profil?->jabatan_kepala_desa ?? 'Perbekel Desa Yeh Kuning'); ?></div>
            <div class="qr-box">
                <img src="data:image/svg+xml;base64,<?php echo e($qrSvg); ?>" width="96" height="96" alt="QR Validasi">
            </div>
            <div style="font-size: 8.5pt; color: #0F766E;">Ditandatangani secara elektronik (SiMANDA)</div>
            <div style="margin-top: 4px; font-weight: bold; text-decoration: underline;"><?php echo e($profil?->nama_kepala_desa ?? 'I Nyoman Sudarma, S.Sos.'); ?></div>
        </div>
    </div>

    <div class="footer-note">
        Dokumen ini sah dan diterbitkan melalui <strong>SiMANDA Desa Yeh Kuning</strong>. Pindai QR Code atau kunjungi <?php echo e($verifyUrl); ?> untuk memverifikasi keaslian dokumen.
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\surat\pdf.blade.php ENDPATH**/ ?>