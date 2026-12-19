
</main>

<!-- Footer -->
<footer class="footer-custom">
    <div class="container">

        <div class="row g-4 mb-4">

            <!-- Informasi Portal -->
            <div class="col-lg-5 col-md-6">

                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-mortarboard-fill fs-4 text-warning"></i>

                    <h5 class="text-white mb-0 fw-bold">
                        Portal PMB 2026
                    </h5>
                </div>

                <p class="small text-secondary mb-3">
                    Sistem Informasi Penerimaan Mahasiswa Baru Mandiri
                    & Terpadu. Dirancang dengan kesederhanaan,
                    kecepatan, dan transparansi informasi pendaftaran
                    calon mahasiswa.
                </p>

                <div class="small text-muted">
                    <i class="bi bi-geo-alt me-1 text-warning"></i>
                    Kampus Utama: Jl. Pendidikan No. 45,
                    Jakarta Selatan
                </div>

            </div>

            <!-- Tautan Cepat -->
            <div class="col-lg-3 col-md-6">

                <h6 class="text-white fw-bold mb-3">
                    Tautan Cepat
                </h6>

                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">

                    <li>
                        <a href="index.php">
                            <i class="bi bi-chevron-right me-1 text-warning"></i>
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="pengumuman.php">
                            <i class="bi bi-chevron-right me-1 text-warning"></i>
                            Pengumuman Kelulusan
                        </a>
                    </li>

                    <li>
                        <a href="search.php">
                            <i class="bi bi-chevron-right me-1 text-warning"></i>
                            Cek Status Pendaftaran
                        </a>
                    </li>

                    <li>
                        <a href="login.php">
                            <i class="bi bi-chevron-right me-1 text-warning"></i>
                            Login Petugas
                        </a>
                    </li>

                    <li>
                        <a
                            href="api/pendaftaran.php"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="bi bi-chevron-right me-1 text-warning"></i>
                            API Data Pendaftaran
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Status Sistem -->
            <div class="col-lg-4 col-md-12">

                <h6 class="text-white fw-bold mb-3">
                    Status Sistem
                </h6>

                <div class="p-3 rounded bg-dark border border-secondary border-opacity-25 small">

                    <!-- Status Database -->
                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <span>Database MySQL:</span>

                        <?php if (isset($db_connected) && $db_connected): ?>

                            <span class="badge bg-success-subtle text-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Terhubung
                            </span>

                        <?php else: ?>

                            <span class="badge bg-warning-subtle text-warning">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Demo / Mock Mode
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- Versi PHP -->
                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <span>Versi PHP:</span>

                        <span class="text-light fw-medium">
                            <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?>
                        </span>

                    </div>

                    <!-- Format API -->
                    <div class="d-flex justify-content-between align-items-center">

                        <span>Format API:</span>

                        <span class="badge bg-primary-subtle text-primary">
                            REST / JSON
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <hr class="border-secondary opacity-25">

        <!-- Copyright -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-secondary">

            <div>
                &copy; <?= (int) date('Y') ?>
                Portal Pendaftaran Mahasiswa Baru.
                All rights reserved.
            </div>

            <div>
                Aplikasi Web Sederhana: 4 Fitur Lengkap
            </div>

        </div>

    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
