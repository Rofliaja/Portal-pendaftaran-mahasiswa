<?php
/**
 * Halaman Utama (Dashboard / Landing Page)
 * File: index.php
 */

require_once __DIR__ . '/config/database.php';
$page_title = 'Beranda';


// Mengambil ringkasan statistik
$total_pendaftar = 0;
$total_lulus = 0;
$total_proses = 0;

if ($db_connected && $pdo) {
    try {
        // Menggabungkan tiga query menjadi satu query
        $sql = "
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(
                    status_pendaftaran = 'Lulus Seleksi'
                ), 0) AS lulus,
                COALESCE(SUM(
                    status_pendaftaran = 'Dalam Proses'
                ), 0) AS proses
            FROM calon_mahasiswa
        ";

        $stmt = $pdo->query($sql);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        $total_pendaftar = (int) ($stats['total'] ?? 0);
        $total_lulus = (int) ($stats['lulus'] ?? 0);
        $total_proses = (int) ($stats['proses'] ?? 0);

    } catch (PDOException $e) {
        error_log('Gagal mengambil statistik: ' . $e->getMessage());

        $fallback = get_fallback_data();
        $total_pendaftar = count($fallback);
        $total_lulus = count(array_filter(
            $fallback,
            fn($i) => $i['status_pendaftaran'] === 'Lulus Seleksi'
        ));
        $total_proses = count(array_filter(
            $fallback,
            fn($i) => $i['status_pendaftaran'] === 'Dalam Proses'
        ));
    }
} else {
    $fallback = get_fallback_data();
    $total_pendaftar = count($fallback);
    $total_lulus = count(array_filter(
        $fallback,
        fn($i) => $i['status_pendaftaran'] === 'Lulus Seleksi'
    ));
    $total_proses = count(array_filter(
        $fallback,
        fn($i) => $i['status_pendaftaran'] === 'Dalam Proses'
    ));
}


include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <div class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold mb-3">
            <i class="bi bi-stars me-1"></i> PMB TAHUN AKADEMIK 2026/2027 DIBUKA
        </div>
        <h1 class="display-5 fw-bold mb-3">Portal Pendaftaran Mahasiswa Baru</h1>
        <p class="lead opacity-90 mx-auto mb-4" style="max-width: 680px;">
            Sistem informasi terpadu penerimaan calon mahasiswa baru. Akses pengumuman seleksi, cek status pendaftaran, dan integrasi API data pendaftaran secara cepat.
        </p>

        <!-- Quick Search Bar -->
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <form action="search.php" method="GET" class="card p-2 shadow-lg border-0 rounded-pill bg-white">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="bi bi-search text-primary fs-5"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Ketik Nama Calon Mahasiswa atau Nomor Pendaftaran (misal: PMB-2026-001)...">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            Cari Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <?php if (!$db_connected): ?>
        <div class="alert alert-warning alert-dismissible fade show border-warning shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill fs-4 text-warning"></i>
                <div>
                    <strong>Pemberitahuan Mode Demo:</strong> Koneksi ke database MySQL lokal belum terhubung (<em><?= htmlspecialchars($db_error ?? 'Database not found') ?></em>). 
                    Aplikasi saat ini berjalan menggunakan <strong>Data Dummy Cadangan (Mock Data)</strong>.
                    <div class="small mt-1">
                        Untuk menghubungkan ke MySQL riil: Import file <code>database/pendaftaran.sql</code> ke MySQL melalui phpMyAdmin / HeidiSQL, lalu pastikan MySQL berjalan pada port 3306.
                    </div>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- 4 Fitur Utama -->
    <div class="row g-4 mb-5">
        <div class="col-12 text-center mb-2">
            <h6 class="text-primary fw-bold text-uppercase tracking-wider">Fitur Aplikasi Web</h6>
            <h3 class="fw-bold">4 Fitur Sesuai Spesifikasi</h3>
        </div>

        <!-- Fitur 1 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-feature h-100 p-4 border-0">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-3" style="width: 54px; height: 54px; align-items: center; justify-content: center;">
                    <i class="bi bi-megaphone-fill fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2">1. Halaman Pengumuman</h5>
                <p class="text-muted small mb-3">
                    Halaman pengumuman statis yang memuat jadwal seleksi, alur pendaftaran, dan informasi penting bagi pendaftar.
                </p>
                <a href="pengumuman.php" class="btn btn-outline-primary btn-sm mt-auto fw-semibold">
                    Buka Pengumuman <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Fitur 2 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-feature h-100 p-4 border-0">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle d-inline-flex mb-3" style="width: 54px; height: 54px; align-items: center; justify-content: center;">
                    <i class="bi bi-database-fill-check fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2">2. Endpoint Pencarian</h5>
                <p class="text-muted small mb-3">
                    Pencarian data calon mahasiswa menggunakan query database SQL (PDO prepared statements) berdasarkan nama & nomor daftar.
                </p>
                <a href="search.php" class="btn btn-outline-success btn-sm mt-auto fw-semibold">
                    Cari Data Pendaftaran <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Fitur 3 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-feature h-100 p-4 border-0">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle d-inline-flex mb-3" style="width: 54px; height: 54px; align-items: center; justify-content: center;">
                    <i class="bi bi-shield-lock-fill fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2">3. Form Login</h5>
                <p class="text-muted small mb-3">
                    Form autentikasi login dummy/petugas dengan validasi session, dilengkapi akun pengujian siap pakai.
                </p>
                <a href="login.php" class="btn btn-outline-warning text-dark btn-sm mt-auto fw-semibold">
                    Halaman Login <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Fitur 4 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-feature h-100 p-4 border-0">
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle d-inline-flex mb-3" style="width: 54px; height: 54px; align-items: center; justify-content: center;">
                    <i class="bi bi-braces-asterisk fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2">4. RESTful API</h5>
                <p class="text-muted small mb-3">
                    Endpoint API format JSON untuk membaca dan memfilter data pendaftaran (support parameter search, filter, limit).
                </p>
                <a href="api/pendaftaran.php" target="_blank" class="btn btn-outline-info text-dark btn-sm mt-auto fw-semibold">
                    Buka Endpoint API <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div class="row g-3 mb-5">
        <div class="col-sm-6 col-lg-4">
            <div class="p-3 bg-white rounded-3 shadow-sm border d-flex align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pendaftar Terdata</div>
                    <div class="fs-4 fw-bold"><?= $total_pendaftar ?> Orang</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="p-3 bg-white rounded-3 shadow-sm border d-flex align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3">
                    <i class="bi bi-patch-check-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Status Lulus Seleksi</div>
                    <div class="fs-4 fw-bold text-success"><?= $total_lulus ?> Orang</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="p-3 bg-white rounded-3 shadow-sm border d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-3">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Dalam Proses Seleksi</div>
                    <div class="fs-4 fw-bold text-warning"><?= $total_proses ?> Orang</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alur Pendaftaran -->
    <div class="card border-0 shadow-sm p-4 rounded-3 mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-signpost-split me-2 text-primary"></i>Tahapan & Alur Pendaftaran</h5>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white p-3 mb-2 fs-5">1</div>
                <h6 class="fw-bold">Pendaftaran Online</h6>
                <p class="text-muted small mb-0">Mengisi biodata dan memilih program studi yang diminati.</p>
            </div>
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white p-3 mb-2 fs-5">2</div>
                <h6 class="fw-bold">Unggah Berkas</h6>
                <p class="text-muted small mb-0">Melampirkan scan ijazah/SKL, rapor, foto, dan KTP/KK.</p>
            </div>
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white p-3 mb-2 fs-5">3</div>
                <h6 class="fw-bold">Seleksi & Verifikasi</h6>
                <p class="text-muted small mb-0">Penilaian administrasi dan hasil tes potensi akademik.</p>
            </div>
            <div class="col-md-3">
                <div class="badge rounded-circle bg-success text-white p-3 mb-2 fs-5">4</div>
                <h6 class="fw-bold">Pengumuman & Daftar Ulang</h6>
                <p class="text-muted small mb-0">Mengecek hasil kelulusan dan menyelesaikan registrasi ulang.</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
