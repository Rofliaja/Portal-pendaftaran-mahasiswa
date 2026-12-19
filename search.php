
<?php
/**
 * Fitur 2: Endpoint & Halaman Pencarian Data Pendaftaran
 * File: search.php
 */

require_once __DIR__ . '/config/database.php';

$page_title = 'Pencarian Pendaftaran';

// Ambil dan validasi input
$keyword = trim($_GET['q'] ?? '');
$filter_prodi = trim($_GET['prodi'] ?? '');
$filter_status = trim($_GET['status'] ?? '');

// Batasi panjang kata kunci
if (function_exists('mb_substr')) {
    $keyword = mb_substr($keyword, 0, 100, 'UTF-8');
} else {
    $keyword = substr($keyword, 0, 100);
}

// Pilihan filter
$list_prodi = [
    'Teknik Informatika',
    'Sistem Informasi',
    'Teknik Elektro',
    'Manajemen Bisnis',
    'Ilmu Komunikasi',
    'Akuntansi',
    'Desain Komunikasi Visual'
];

$list_status = [
    'Lulus Seleksi',
    'Dalam Proses',
    'Menunggu Pembayaran',
    'Tidak Lulus'
];

// Validasi filter
if (!in_array($filter_prodi, $list_prodi, true)) {
    $filter_prodi = '';
}

if (!in_array($filter_status, $list_status, true)) {
    $filter_status = '';
}

$is_search_active = (
    $keyword !== '' ||
    $filter_prodi !== '' ||
    $filter_status !== ''
);

$results = [];
$total_found = 0;
$executed_sql = '';
$executed_params = [];
$limit = 50;

if ($db_connected && $pdo) {
    try {
        $sql = "
            SELECT
                id,
                nomor_pendaftaran,
                nama_lengkap,
                jenis_kelamin,
                program_studi,
                asal_sekolah,
                jalur_pendaftaran,
                tanggal_daftar,
                status_pendaftaran
            FROM calon_mahasiswa
            WHERE 1=1
        ";

        $params = [];

        if ($keyword !== '') {
            $sql .= "
                AND (
                    nomor_pendaftaran LIKE :kw_nomor
                    OR nama_lengkap LIKE :kw_nama
                )
            ";

            $search_term = '%' . $keyword . '%';

            $params[':kw_nomor'] = $search_term;
            $params[':kw_nama'] = $search_term;
        }

        if ($filter_prodi !== '') {
            $sql .= " AND program_studi = :prodi";
            $params[':prodi'] = $filter_prodi;
        }

        if ($filter_status !== '') {
            $sql .= " AND status_pendaftaran = :status";
            $params[':status'] = $filter_status;
        }

        $sql .= " ORDER BY id ASC LIMIT " . (int) $limit;

        // Simpan detail query hanya untuk lingkungan development
        if (getenv('APP_ENV') === 'development') {
            $executed_sql = $sql;
            $executed_params = $params;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total_found = count($results);

    } catch (PDOException $e) {
        error_log('Gagal melakukan pencarian: ' . $e->getMessage());
        $results = [];
        $total_found = 0;
    }

} else {
    // Fallback jika database tidak tersedia
    $raw_data = get_fallback_data();

    $filtered_data = array_filter(
        $raw_data,
        function ($row) use ($keyword, $filter_prodi, $filter_status) {
            $match_keyword = true;

            if ($keyword !== '') {
                $kw = function_exists('mb_strtolower')
                    ? mb_strtolower($keyword, 'UTF-8')
                    : strtolower($keyword);

                $nomor = function_exists('mb_strtolower')
                    ? mb_strtolower($row['nomor_pendaftaran'], 'UTF-8')
                    : strtolower($row['nomor_pendaftaran']);

                $nama = function_exists('mb_strtolower')
                    ? mb_strtolower($row['nama_lengkap'], 'UTF-8')
                    : strtolower($row['nama_lengkap']);

                $match_keyword =
                    strpos($nomor, $kw) !== false ||
                    strpos($nama, $kw) !== false;
            }

            $match_prodi = $filter_prodi === '' ||
                $row['program_studi'] === $filter_prodi;

            $match_status = $filter_status === '' ||
                $row['status_pendaftaran'] === $filter_status;

            return $match_keyword && $match_prodi && $match_status;
        }
    );

    $results = array_slice(array_values($filtered_data), 0, $limit);
    $total_found = count($results);
}

include __DIR__ . '/includes/header.php';
?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pencarian Data</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="border-bottom pb-3 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-primary text-uppercase px-2 py-1"><i class="bi bi-search me-1"></i> Fitur 2: Query Database</span>
            <span class="badge <?= $db_connected ? 'bg-success' : 'bg-warning text-dark' ?>">
                <i class="bi <?= $db_connected ? 'bi-database-check' : 'bi-info-circle' ?> me-1"></i>
                <?= $db_connected ? 'Live Database: MySQL' : 'Demo Fallback Mode' ?>
            </span>
        </div>
        <h2 class="fw-bold">Pencarian Data Pendaftaran Calon Mahasiswa</h2>
        <p class="text-secondary mb-0">
            Lakukan pencarian data registrasi calon mahasiswa berdasarkan <strong>Nomor Pendaftaran</strong>, <strong>Nama Lengkap</strong>, atau filter kriteria lainnya.
        </p>
    </div>

    <!-- Form Pencarian & Filter -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <form action="search.php" method="GET" class="row g-3">
                <div class="col-lg-5 col-md-12">
                    <label class="form-label fw-semibold small text-muted">Kata Kunci (Nama / Nomor Pendaftaran)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control" placeholder="Contoh: PMB-2026-001 atau Ahmad..." value="<?= htmlspecialchars($keyword) ?>">
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-semibold small text-muted">Program Studi</label>
                    <select name="prodi" class="form-select">
                        <option value="">-- Semua Program Studi --</option>
                        <?php foreach ($list_prodi as $prodi): ?>
                            <option value="<?= htmlspecialchars($prodi) ?>" <?= $filter_prodi === $prodi ? 'selected' : '' ?>>
                                <?= htmlspecialchars($prodi) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-semibold small text-muted">Status Seleksi</label>
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <?php foreach ($list_status as $st): ?>
                            <option value="<?= htmlspecialchars($st) ?>" <?= $filter_status === $st ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-2 col-md-12 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <?php if ($is_search_active): ?>
                        <a href="search.php" class="btn btn-outline-secondary" title="Reset Pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Detail Query Database (Untuk Evaluasi Teknis) -->
           <?php if (getenv('APP_ENV') === 'development'): ?>

    <!-- Tempelkan seluruh bagian Detail Query Database yang lama di sini -->

<?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Hasil Pencarian -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0">
                Hasil Pencarian
                <span class="badge bg-primary rounded-pill ms-1"><?= $total_found ?> Data Ditampilkan
            </h5>
            <?php if ($is_search_active): ?>
                <small class="text-muted">
                    Menampilkan hasil penyaringan untuk 
                    <?= !empty($keyword) ? 'kata kunci "<strong>' . htmlspecialchars($keyword) . '</strong>"' : '' ?>
                    <?= !empty($filter_prodi) ? ' | Prodi "<strong>' . htmlspecialchars($filter_prodi) . '</strong>"' : '' ?>
                    <?= !empty($filter_status) ? ' | Status "<strong>' . htmlspecialchars($filter_status) . '</strong>"' : '' ?>
                </small>
            <?php endif; ?>
        </div>

        <div>
            <a href="api/pendaftaran.php?search=<?= urlencode($keyword) ?>&prodi=<?= urlencode($filter_prodi) ?>&status=<?= urlencode($filter_status) ?>" target="_blank" class="btn btn-sm btn-outline-info text-dark">
                <i class="bi bi-filetype-json me-1"></i> Lihat Hasil via API JSON
            </a>
        </div>
    </div>

    <!-- Tabel Data Pendaftaran -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th style="width: 15%;">No. Pendaftaran</th>
                        <th style="width: 20%;">Nama Lengkap</th>
                        <th style="width: 18%;">Program Studi</th>
                        <th style="width: 15%;">Jalur Seleksi</th>
                        <th style="width: 12%;">Tgl Daftar</th>
                        <th class="text-center" style="width: 15%;">Status Seleksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_found > 0): ?>
                        <?php foreach ($results as $index => $row): ?>
                            <?php
                                // Penentuan warna badge status
                                $status_class = 'bg-secondary';
                                if ($row['status_pendaftaran'] === 'Lulus Seleksi') {
                                    $status_class = 'bg-success';
                                } elseif ($row['status_pendaftaran'] === 'Dalam Proses') {
                                    $status_class = 'bg-warning text-dark';
                                } elseif ($row['status_pendaftaran'] === 'Menunggu Pembayaran') {
                                    $status_class = 'bg-info text-dark';
                                } elseif ($row['status_pendaftaran'] === 'Tidak Lulus') {
                                    $status_class = 'bg-danger';
                                }
                            ?>
                            <tr>
                                <td class="text-center text-muted fw-semibold"><?= $index + 1 ?></td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary border-opacity-25 font-monospace">
                                        <?= htmlspecialchars($row['nomor_pendaftaran']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                    <small class="text-muted"><i class="bi bi-person me-1"></i><?= htmlspecialchars($row['jenis_kelamin'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <div class="fw-medium"><?= htmlspecialchars($row['program_studi']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['asal_sekolah'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <span class="text-secondary small"><?= htmlspecialchars($row['jalur_pendaftaran']) ?></span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($row['tanggal_daftar']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-status <?= $status_class ?> rounded-pill">
                                        <?= htmlspecialchars($row['status_pendaftaran']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-folder-x fs-1 text-muted d-block mb-2"></i>
                                <h6 class="fw-bold text-muted">Tidak Ada Data Pendaftaran Ditemukan</h6>
                                <p class="text-secondary small mb-3">
                                    Coba ubah kata kunci pencarian atau bersihkan filter pilihan Anda.
                                </p>
                                <a href="search.php" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-arrow-repeat me-1"></i> Reset Pencarian
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
