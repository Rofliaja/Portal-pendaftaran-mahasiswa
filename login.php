
<?php
/**
 * Fitur 3: Form Login Petugas PMB
 * File: login.php
 */

require_once __DIR__ . '/config/database.php';

$page_title = 'Login Petugas';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi pengamanan output HTML
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

$error_message = '';
$success_message = '';

$is_development = getenv('APP_ENV') === 'development';

// Buat token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ----------------------------------------------------
// PROSES LOGOUT
// ----------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'logout'
) {
    $submitted_token = $_POST['csrf_token'] ?? '';

    if (
        is_string($submitted_token) &&
        hash_equals($_SESSION['csrf_token'], $submitted_token)
    ) {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        session_start();
        session_regenerate_id(true);

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $success_message = 'Anda telah berhasil keluar dari sistem.';
    } else {
        $error_message = 'Permintaan logout tidak valid. Silakan coba lagi.';
    }
}

// ----------------------------------------------------
// PROSES LOGIN
// ----------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !isset($_POST['action'])
) {
    $submitted_token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submitted_token) ||
        !hash_equals($_SESSION['csrf_token'], $submitted_token)
    ) {
        $error_message = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {
        $username = trim($_POST['username'] ?? '');

        // Password tidak di-trim agar spasi tetap dipertahankan
        $password = $_POST['password'] ?? '';

        $now = time();

        $lock_until = (int) ($_SESSION['login_lock_until'] ?? 0);
        $attempts = (int) ($_SESSION['login_attempts'] ?? 0);

        if ($lock_until > $now) {
            $error_message = 'Terlalu banyak percobaan login. Coba lagi beberapa menit.';

        } elseif ($username === '' || $password === '') {
            $error_message = 'Harap masukkan Username dan Password secara lengkap.';

        } elseif (strlen($username) > 100 || strlen($password) > 255) {
            $error_message = 'Username atau password tidak valid.';

        } else {
            $authenticated = false;
            $user_data = null;

            // 1. AUTENTIKASI DATABASE
            if ($db_connected && $pdo) {
                try {
                    $stmt = $pdo->prepare(
                        "SELECT
                            id,
                            username,
                            password,
                            nama,
                            role
                         FROM users
                         WHERE username = :username
                         LIMIT 1"
                    );

                    $stmt->execute([
                        ':username' => $username
                    ]);

                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (
                        $user &&
                        password_verify($password, $user['password'])
                    ) {
                        $authenticated = true;

                        $user_data = [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'nama' => $user['nama'],
                            'role' => $user['role'],
                            'login_at' => date('Y-m-d H:i:s')
                        ];
                    }

                } catch (PDOException $e) {
                    error_log(
                        'Login database error: ' . $e->getMessage()
                    );
                }
            }

            // 2. DUMMY LOGIN KHUSUS DEVELOPMENT
            if (!$authenticated && $is_development) {

                if (
                    $username === 'admin' &&
                    $password === 'admin123'
                ) {
                    $authenticated = true;

                    $user_data = [
                        'id' => 1,
                        'username' => 'admin',
                        'nama' => 'Administrator PMB (Dummy)',
                        'role' => 'admin',
                        'login_at' => date('Y-m-d H:i:s')
                    ];

                } elseif (
                    $username === 'panitia' &&
                    $password === 'admin123'
                ) {
                    $authenticated = true;

                    $user_data = [
                        'id' => 2,
                        'username' => 'panitia',
                        'nama' => 'Panitia Seleksi PMB (Dummy)',
                        'role' => 'panitia',
                        'login_at' => date('Y-m-d H:i:s')
                    ];
                }
            }

            // 3. HASIL AUTENTIKASI
            if ($authenticated && $user_data) {

                // Regenerasi session ID untuk mencegah session fixation
                session_regenerate_id(true);

                $_SESSION['logged_in'] = true;
                $_SESSION['user'] = $user_data;

                $_SESSION['login_attempts'] = 0;

                unset($_SESSION['login_lock_until']);

                // Perbarui token CSRF
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                $success_message =
                    "Selamat datang, {$user_data['nama']}! Anda berhasil login.";

            } else {

                $attempts++;

                if ($attempts >= 5) {
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['login_lock_until'] = $now + 300;

                    $error_message =
                        'Terlalu banyak percobaan login. Coba lagi dalam 5 menit.';

                } else {
                    $_SESSION['login_attempts'] = $attempts;

                    $error_message =
                        'Username atau Password salah! Silakan coba lagi.';
                }
            }
        }
    }
}

// Status login
$is_logged_in = (
    isset($_SESSION['logged_in']) &&
    $_SESSION['logged_in'] === true
);

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item">
                        <a href="index.php">Beranda</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Login
                    </li>
                </ol>
            </nav>

            <!-- Notifikasi Error -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= e($error_message) ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Tutup"
                    ></button>
                </div>
            <?php endif; ?>

            <!-- Notifikasi Berhasil -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= e($success_message) ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Tutup"
                    ></button>
                </div>
            <?php endif; ?>

            <?php if ($is_logged_in): ?>

                <!-- Tampilan Pengguna yang Sudah Login -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="bg-success text-white p-4 text-center">
                        <div class="rounded-circle bg-white text-success d-inline-flex p-3 mb-2 shadow-sm">
                            <i class="bi bi-person-check-fill fs-2"></i>
                        </div>

                        <h4 class="fw-bold mb-1">
                            Status: Terautentikasi
                        </h4>

                        <p class="mb-0 text-white-50 small">
                            Anda telah masuk ke sistem manajemen PMB
                        </p>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="text-muted small">
                                Nama Pengguna:
                            </label>

                            <div class="fw-bold fs-5 text-dark">
                                <?= e($_SESSION['user']['nama'] ?? 'Admin') ?>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">

                            <div class="col-6">
                                <label class="text-muted small">
                                    Username:
                                </label>

                                <div class="fw-semibold text-secondary font-monospace">
                                    <?= e($_SESSION['user']['username'] ?? '-') ?>
                                </div>
                            </div>

                            <div class="col-6">
                                <label class="text-muted small">
                                    Hak Akses (Role):
                                </label>

                                <div>
                                    <span class="badge bg-primary text-uppercase">
                                        <?= e($_SESSION['user']['role'] ?? 'Petugas') ?>
                                    </span>
                                </div>
                            </div>

                        </div>

                        <div class="mb-4">
                            <label class="text-muted small">
                                Waktu Login:
                            </label>

                            <div class="text-muted small">
                                <i class="bi bi-clock me-1"></i>
                                <?= e($_SESSION['user']['login_at'] ?? '-') ?>
                            </div>
                        </div>

                        <div class="d-grid gap-2">

                            <a
                                href="search.php"
                                class="btn btn-outline-primary fw-semibold"
                            >
                                <i class="bi bi-database me-1"></i>
                                Kelola & Cari Data Pendaftar
                            </a>

                            <form action="login.php" method="POST">
                                <input
                                    type="hidden"
                                    name="action"
                                    value="logout"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e($_SESSION['csrf_token']) ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-danger fw-semibold w-100"
                                >
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    Keluar (Logout)
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            <?php else: ?>

                <!-- Form Login -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">

                    <div class="bg-primary text-white p-4 text-center">
                        <div class="rounded-circle bg-white text-primary d-inline-flex p-3 mb-2 shadow-sm">
                            <i class="bi bi-shield-lock-fill fs-2"></i>
                        </div>

                        <h4 class="fw-bold mb-1">
                            Login Petugas PMB
                        </h4>

                        <p class="mb-0 text-white-50 small">
                            Masuk untuk mengelola administrasi pendaftaran
                        </p>
                    </div>

                    <div class="card-body p-4">

                        <form action="login.php" method="POST" id="loginForm">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e($_SESSION['csrf_token']) ?>"
                            >

                            <div class="mb-3">
                                <label
                                    for="username"
                                    class="form-label fw-semibold small"
                                >
                                    Username
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="username"
                                        name="username"
                                        placeholder="Masukkan username"
                                        maxlength="100"
                                        autocomplete="username"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            <div class="mb-3">
                                <label
                                    for="password"
                                    class="form-label fw-semibold small"
                                >
                                    Password
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-key"></i>
                                    </span>

                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan password"
                                        maxlength="255"
                                        autocomplete="current-password"
                                        required
                                    >

                                    <button
                                        class="btn btn-outline-secondary"
                                        type="button"
                                        id="togglePassword"
                                        aria-label="Tampilkan password"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="rememberMe"
                                        disabled
                                    >

                                    <label
                                        class="form-check-label small text-muted"
                                        for="rememberMe"
                                    >
                                        Ingat saya
                                    </label>
                                </div>

                                <span class="small text-muted">
                                    Lupa kata sandi?
                                </span>

                            </div>

                            <div class="d-grid mb-2">
                                <button
                                    type="submit"
                                    class="btn btn-primary fw-semibold py-2"
                                >
                                    <i class="bi bi-box-arrow-in-right me-1"></i>
                                    Masuk Sekarang
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Akun Dummy Hanya untuk Development -->
                <?php if ($is_development): ?>

                    <div class="card border border-warning border-opacity-50 bg-warning bg-opacity-10 rounded-3">

                        <div class="card-body p-3">

                            <h6 class="fw-bold text-dark mb-2">
                                <i class="bi bi-info-circle-fill text-warning me-1"></i>
                                Akun Pengujian (Dummy Login)
                            </h6>

                            <p class="small text-secondary mb-2">
                                Klik tombol untuk mengisi otomatis form login:
                            </p>

                            <div class="d-flex gap-2 flex-wrap">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-dark bg-white"
                                    onclick="fillLogin('admin', 'admin123')"
                                >
                                    <strong>Akun Admin</strong>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-dark bg-white"
                                    onclick="fillLogin('panitia', 'admin123')"
                                >
                                    <strong>Akun Panitia</strong>
                                </button>

                            </div>
                        </div>
                    </div>

                <?php endif; ?>

                <script>
                    function fillLogin(username, password) {
                        document.getElementById('username').value = username;
                        document.getElementById('password').value = password;
                    }

                    document.getElementById('togglePassword')?.addEventListener('click', function () {
                        const passwordInput = document.getElementById('password');
                        const icon = this.querySelector('i');

                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.remove('bi-eye');
                            icon.classList.add('bi-eye-slash');
                            this.setAttribute('aria-label', 'Sembunyikan password');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.remove('bi-eye-slash');
                            icon.classList.add('bi-eye');
                            this.setAttribute('aria-label', 'Tampilkan password');
                        }
                    });
                </script>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
