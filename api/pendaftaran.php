<?php
/**
 * Fitur 4: RESTful API Data Pendaftaran Mahasiswa Baru
 * File: api/pendaftaran.php
 *
 * Contoh Pemanggilan:
 * 1. Ambil semua data:             GET api/pendaftaran.php
 * 2. Pencarian kata kunci:         GET api/pendaftaran.php?search=ahmad
 * 3. Filter berdasarkan prodi:     GET api/pendaftaran.php?prodi=Teknik%20Informatika
 * 4. Filter berdasarkan status:    GET api/pendaftaran.php?status=Lulus%20Seleksi
 * 5. Detail berdasarkan ID:        GET api/pendaftaran.php?id=1
 * 6. Detail berdasarkan No Daftar: GET api/pendaftaran.php?no=PMB-2026-001
 */

// Header Respons JSON & CORS
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Hanya menerima metode GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'code' => 405,
        'message' => 'Metode HTTP tidak diizinkan. Hanya mendukung metode GET.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Muat konfigurasi database
require_once __DIR__ . '/../config/database.php';

// Tangkap Parameter GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$no_daftar = isset($_GET['no']) ? trim($_GET['no']) : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : (isset($_GET['q']) ? trim($_GET['q']) : '');
$prodi = isset($_GET['prodi']) ? trim($_GET['prodi']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$limit = isset($_GET['limit']) ? max(1, min((int)$_GET['limit'], 100)) : 50;

$data_source = $db_connected ? 'mysql' : 'mock_data';

// ====================================================
// A. DETAIL DATA TUNGGAL (BY ID atau NO PENDAFTARAN)
// ====================================================
if ($id !== null || $no_daftar !== null) {
    $item = null;

    if ($db_connected && $pdo) {
        try {
            if ($id !== null) {
                $stmt = $pdo->prepare("SELECT * FROM calon_mahasiswa WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $id]);
            } else {
                $stmt = $pdo->prepare("SELECT * FROM calon_mahasiswa WHERE nomor_pendaftaran = :no LIMIT 1");
                $stmt->execute([':no' => $no_daftar]);
            }
            $item = $stmt->fetch();
        } catch (PDOException $e) {
            $item = null;
        }
    } else {
        $fallback = get_fallback_data();
        foreach ($fallback as $row) {
            if ($id !== null && $row['id'] === $id) {
                $item = $row;
                break;
            }
            if ($no_daftar !== null && strcasecmp($row['nomor_pendaftaran'], $no_daftar) === 0) {
                $item = $row;
                break;
            }
        }
    }

    if ($item) {
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'code' => 200,
            'message' => 'Detail data pendaftaran ditemukan',
            'source' => $data_source,
            'timestamp' => date('c'),
            'data' => $item
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'code' => 404,
            'message' => 'Data calon mahasiswa tidak ditemukan',
            'source' => $data_source,
            'timestamp' => date('c'),
            'data' => null
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// ====================================================
// B. DAFTAR DATA DENGAN PENCARIAN & FILTER
// ====================================================
$results = [];

if ($db_connected && $pdo) {
    try {
        $sql = "SELECT * FROM calon_mahasiswa WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (nomor_pendaftaran LIKE :kw OR nama_lengkap LIKE :kw)";
            $params[':kw'] = '%' . $search . '%';
        }

        if (!empty($prodi)) {
            $sql .= " AND program_studi = :prodi";
            $params[':prodi'] = $prodi;
        }

        if (!empty($status)) {
            $sql .= " AND status_pendaftaran = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY id ASC LIMIT :limit";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll();
    } catch (PDOException $e) {
        $results = [];
    }
} else {
    // Mock data filter
    $fallback = get_fallback_data();
    $results = array_filter($fallback, function ($row) use ($search, $prodi, $status) {
        $match_search = true;
        if (!empty($search)) {
            $s = strtolower($search);
            $match_search = (strpos(strtolower($row['nomor_pendaftaran']), $s) !== false) ||
                            (strpos(strtolower($row['nama_lengkap']), $s) !== false);
        }

        $match_prodi = true;
        if (!empty($prodi)) {
            $match_prodi = ($row['program_studi'] === $prodi);
        }

        $match_status = true;
        if (!empty($status)) {
            $match_status = ($row['status_pendaftaran'] === $status);
        }

        return $match_search && $match_prodi && $match_status;
    });

    $results = array_slice(array_values($results), 0, $limit);
}

// Format Output JSON
http_response_code(200);
echo json_encode([
    'status' => 'success',
    'code' => 200,
    'message' => 'Data pendaftaran berhasil diambil',
    'source' => $data_source,
    'timestamp' => date('c'),
    'filters' => [
        'search' => $search ?: null,
        'prodi' => $prodi ?: null,
        'status' => $status ?: null,
        'limit' => $limit
    ],
    'total' => count($results),
    'data' => $results
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
