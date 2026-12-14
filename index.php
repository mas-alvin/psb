<?php
require_once 'koneksi.php';
tampilHeader('Beranda - PSB Pesantren');
?>

<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border text-center">
    <h1 class="display-6 fw-bold text-success">Penerimaan Santri Baru</h1>
    <p class="lead text-muted mx-auto" style="max-width: 620px;">
        Daftarkan calon santri secara daring, lengkapi biodata serta berkas persyaratan, dan pantau hasil verifikasi panitia langsung dari akun Anda.
    </p>
    <div class="d-flex justify-content-center gap-2 mt-4">
        <a href="register.php" class="btn btn-success btn-lg px-4">Daftar Sekarang</a>
        <a href="login.php" class="btn btn-outline-success btn-lg px-4">Masuk Akun</a>
    </div>
</div>

<div class="row g-3 text-center">
    <?php
    $alur = [
        ['bi-person-plus', '1. Registrasi Akun', 'Buat akun dengan email aktif dan nomor WhatsApp.'],
        ['bi-card-text', '2. Isi Biodata', 'Lengkapi data calon santri, orang tua, dan sekolah asal.'],
        ['bi-cloud-upload', '3. Unggah Berkas', 'Unggah KK, Akta Kelahiran, Pas Foto, dan Ijazah.'],
        ['bi-patch-check', '4. Verifikasi Panitia', 'Panitia memeriksa berkas dan menerbitkan status kelulusan.'],
    ];
    foreach ($alur as $item): ?>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi <?= $item[0] ?> fs-1 text-success"></i>
                    <h6 class="fw-bold mt-3"><?= $item[1] ?></h6>
                    <p class="text-muted small mb-0"><?= $item[2] ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php tampilFooter(); ?>