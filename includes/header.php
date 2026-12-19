
<?php
/**
 * Header Utama Sistem PMB
 * File: includes/header.php
 */

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Halaman aktif
$current_page = basename($_SERVER['PHP_SELF'] ?? '');

// Fungsi untuk mengamankan output HTML
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

// Informasi pengguna
$is_logged_in = (
    isset($_SESSION['logged_in']) &&
    $_SESSION['logged_in'] === true
);

$user_name = $_SESSION['user']['nama'] ?? '';
$user_role = $_SESSION['user']['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?= e($page_title ?? 'Sistem PMB') ?></title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .navbar .nav-link {
            font-weight: 500;
        }

        .navbar .nav-link.active {
            color: #0d6efd !important;
            font-weight: 700;
        }

        main {
            min-height: 75vh;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand text-primary" href="index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>
            PMB Online
        </a>

        <!-- Toggle Mobile -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
            aria-controls="navbarContent"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarContent">

            <!-- Menu Kiri -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a
                        class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>"
                        href="index.php"
                    >
                        <i class="bi bi-house-door me-1"></i>
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= $current_page === 'pengumuman.php' ? 'active' : '' ?>"
                        href="pengumuman.php"
                    >
                        <i class="bi bi-megaphone me-1"></i>
                        Pengumuman
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= $current_page === 'search.php' ? 'active' : '' ?>"
                        href="search.php"
                    >
                        <i class="bi bi-search me-1"></i>
                        Pencarian
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= $current_page === 'api.php' ? 'active' : '' ?>"
                        href="api.php"
                    >
                        <i class="bi bi-code-slash me-1"></i>
                        API
                    </a>
                </li>

            </ul>

            <!-- Menu Kanan -->
            <ul class="navbar-nav ms-auto">

                <?php if ($is_logged_in): ?>

                    <!-- Pengguna Sudah Login -->
                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle d-flex align-items-center"
                            href="#"
                            id="userDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            <i class="bi bi-person-circle fs-5 me-2"></i>

                            <?= e($user_name) ?>
                        </a>

                        <ul
                            class="dropdown-menu dropdown-menu-end shadow border-0"
                            aria-labelledby="userDropdown"
                        >

                            <li>
                                <h6 class="dropdown-header">
                                    <?= e($user_role) ?>
                                </h6>
                            </li>

                            <li>
                                <a
                                    class="dropdown-item"
                                    href="login.php"
                                >
                                    <i class="bi bi-person me-2"></i>
                                    Profil Akun
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <!-- Logout menggunakan POST -->
                            <li>
                                <form
                                    action="login.php"
                                    method="POST"
                                    class="m-0"
                                >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="logout"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION['csrf_token'] ?? '') ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="dropdown-item text-danger"
                                    >
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Keluar (Logout)
                                    </button>

                                </form>
                            </li>

                        </ul>
                    </li>

                <?php else: ?>

                    <!-- Pengguna Belum Login -->
                    <li class="nav-item">
                        <a
                            class="btn btn-primary btn-sm px-3 mt-1"
                            href="login.php"
                        >
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Login Petugas
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>

<!-- Konten Utama -->
<main>
