
<?php
/**
 * Konfigurasi Koneksi Database
 * File: config/database.php
 */

// Konfigurasi database melalui environment variable.
// Jika tidak tersedia, gunakan konfigurasi lokal Laragon.
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'portal_pendaftaran';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';

$pdo = null;
$db_connected = false;
$db_error = null;

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 5,
    ];

    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    $db_connected = true;

} catch (PDOException $e) {
    $db_connected = false;

    // Simpan detail error pada log server, bukan ditampilkan ke pengunjung.
    error_log('Database connection failed: ' . $e->getMessage());

    $db_error = 'Koneksi database tidak tersedia.';
}


/**
 * Data Cadangan (Fallback Data)
 * Digunakan jika database MySQL belum diimport atau belum dinyalakan,
 * sehingga aplikasi tetap dapat didemokan tanpa terjadi fatal error.
 */
function get_fallback_data() {
    return [
        [
            'id' => 1,
            'nomor_pendaftaran' => 'PMB-2026-001',
            'nama_lengkap' => 'Ahmad Rizky Pratama',
            'nik' => '3201234567890001',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'Teknik Informatika',
            'jalur_pendaftaran' => 'Prestasi Akademik',
            'asal_sekolah' => 'SMA Negeri 1 Jakarta',
            'status_pendaftaran' => 'Lulus Seleksi',
            'tanggal_daftar' => '2026-01-10'
        ],
        [
            'id' => 2,
            'nomor_pendaftaran' => 'PMB-2026-002',
            'nama_lengkap' => 'Siti Nurhaliza',
            'nik' => '3201234567890002',
            'jenis_kelamin' => 'Perempuan',
            'program_studi' => 'Sistem Informasi',
            'jalur_pendaftaran' => 'Reguler Gelombang 1',
            'asal_sekolah' => 'SMA Negeri 3 Bandung',
            'status_pendaftaran' => 'Lulus Seleksi',
            'tanggal_daftar' => '2026-01-12'
        ],
        [
            'id' => 3,
            'nomor_pendaftaran' => 'PMB-2026-003',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '3201234567890003',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'Teknik Elektro',
            'jalur_pendaftaran' => 'Reguler Gelombang 1',
            'asal_sekolah' => 'SMK Negeri 2 Surabaya',
            'status_pendaftaran' => 'Menunggu Pembayaran',
            'tanggal_daftar' => '2026-01-15'
        ],
        [
            'id' => 4,
            'nomor_pendaftaran' => 'PMB-2026-004',
            'nama_lengkap' => 'Dewi Lestari',
            'nik' => '3201234567890004',
            'jenis_kelamin' => 'Perempuan',
            'program_studi' => 'Manajemen Bisnis',
            'jalur_pendaftaran' => 'Prestasi Non-Akademik',
            'asal_sekolah' => 'SMA Negeri 5 Yogyakarta',
            'status_pendaftaran' => 'Lulus Seleksi',
            'tanggal_daftar' => '2026-01-18'
        ],
        [
            'id' => 5,
            'nomor_pendaftaran' => 'PMB-2026-005',
            'nama_lengkap' => 'Muhammad Fauzan',
            'nik' => '3201234567890005',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'Ilmu Komunikasi',
            'jalur_pendaftaran' => 'Reguler Gelombang 1',
            'asal_sekolah' => 'SMA Negeri 8 Jakarta',
            'status_pendaftaran' => 'Dalam Proses',
            'tanggal_daftar' => '2026-01-20'
        ],
        [
            'id' => 6,
            'nomor_pendaftaran' => 'PMB-2026-006',
            'nama_lengkap' => 'Putri Ayu Wandira',
            'nik' => '3201234567890006',
            'jenis_kelamin' => 'Perempuan',
            'program_studi' => 'Teknik Informatika',
            'jalur_pendaftaran' => 'KIP-Kuliah',
            'asal_sekolah' => 'SMA Negeri 1 Semarang',
            'status_pendaftaran' => 'Dalam Proses',
            'tanggal_daftar' => '2026-01-22'
        ],
        [
            'id' => 7,
            'nomor_pendaftaran' => 'PMB-2026-007',
            'nama_lengkap' => 'Dimas Setiawan',
            'nik' => '3201234567890007',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'Akuntansi',
            'jalur_pendaftaran' => 'Reguler Gelombang 1',
            'asal_sekolah' => 'SMA Negeri 2 Malang',
            'status_pendaftaran' => 'Tidak Lulus',
            'tanggal_daftar' => '2026-01-25'
        ],
        [
            'id' => 8,
            'nomor_pendaftaran' => 'PMB-2026-008',
            'nama_lengkap' => 'Anisa Rahmawati',
            'nik' => '3201234567890008',
            'jenis_kelamin' => 'Perempuan',
            'program_studi' => 'Desain Komunikasi Visual',
            'jalur_pendaftaran' => 'Prestasi Seni',
            'asal_sekolah' => 'SMK Negeri 4 Bandung',
            'status_pendaftaran' => 'Lulus Seleksi',
            'tanggal_daftar' => '2026-01-28'
        ]
    ];
}
