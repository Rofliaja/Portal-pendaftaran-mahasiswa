<?php
/**
 * Fitur 1: Halaman Statis Pengumuman
 * File: pengumuman.php
 */

require_once __DIR__ . '/config/database.php';
$page_title = 'Pengumuman Resmi';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="border-bottom pb-3 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-danger text-uppercase px-2 py-1"><i class="bi bi-pin-angle-fill me-1"></i> Pengumuman Resmi</span>
            <small class="text-muted"><i class="bi bi-clock me-1"></i> Diperbarui: 30 Oktober 2026</small>
        </div>
        <h2 class="fw-bold">Pusat Informasi & Pengumuman PMB TA 2026/2027</h2>
        <p class="text-secondary mb-0">
            Berikut adalah informasi resmi terkait jadwal seleksi, alur pendaftaran, dan ketentuan penerimaan mahasiswa baru.
        </p>
    </div>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Pengumuman 1: Kelulusan Seleksi Gelombang 1 -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-2 py-1 mb-2">
                                Hasil Seleksi
                            </span>
                            <h4 class="card-title fw-bold mb-1">
                                Pengumuman Kelulusan Seleksi Gelombang 1
                            </h4>
                            <small class="text-muted">Nomor: 042/PMB-UTM/SK/X/2026</small>
                        </div>
                        <span class="badge bg-primary text-white"><i class="bi bi-bell-fill me-1"></i> Baru</span>
                    </div>

                    <p class="card-text text-secondary">
                        Berdasarkan hasil rapat panitia seleksi Penerimaan Mahasiswa Baru pada tanggal 28 Oktober 2026, 
                        dengan ini diumumkan daftar calon mahasiswa yang dinyatakan <strong>LULUS SELEKSI</strong> tahap Gelombang 1.
                    </p>

                    <div class="alert alert-info d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-search fs-4"></i>
                        <div>
                            Untuk memeriksa status kelulusan Anda secara individual, silakan gunakan fitur 
                            <a href="search.php" class="fw-bold text-decoration-underline text-info-emphasis">Pencarian Pendaftaran</a> 
                            dengan memasukkan <strong>Nomor Pendaftaran</strong> atau <strong>Nama Lengkap</strong>.
                        </div>
                    </div>

                    <h6 class="fw-bold mt-3 mb-2">Langkah Selanjutnya bagi yang Dinyatakan Lulus:</h6>
                    <ol class="text-secondary ps-3 mb-3 small" style="line-height: 1.8;">
                        <li>Melakukan konfirmasi penerimaan melalui portal pendaftaran paling lambat <strong>15 November 2026</strong>.</li>
                        <li>Membayar Biaya Kuliah Tunggal (UKT) semester pertama melalui Virtual Account Bank yang telah disediakan.</li>
                        <li>Mengunggah berkas administrasi daftar ulang (Ijazah legalisir, SKCK, dan Surat Keterangan Sehat).</li>
                        <li>Mengikuti kegiatan Pengenalan Kehidupan Kampus Mahasiswa Baru (PKKMB).</li>
                    </ol>

                    <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                        <a href="#" class="btn btn-sm btn-outline-secondary" onclick="alert('File dummy: SK_Kelulusan_Gelombang_1.pdf berhasil diunduh.'); return false;">
                            <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Unduh SK Kelulusan (PDF)
                        </a>
                        <a href="search.php" class="btn btn-sm btn-primary">
                            <i class="bi bi-search me-1"></i> Cek Status Nama Anda
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pengumuman 2: Jadwal Pelaksanaan PMB -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <span class="badge bg-primary-subtle text-primary border border-primary border-opacity-25 px-2 py-1 mb-2">
                        Kalender Akademik
                    </span>
                    <h4 class="card-title fw-bold mb-3">Jadwal Penting Pendaftaran PMB 2026</h4>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 25%;">Kegiatan</th>
                                    <th scope="col" style="width: 35%;">Gelombang 1</th>
                                    <th scope="col" style="width: 40%;">Gelombang 2</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <tr>
                                    <td class="fw-semibold">Pendaftaran Online</td>
                                    <td>01 Jan 2026 - 15 Feb 2026</td>
                                    <td>01 Mar 2026 - 30 Apr 2026</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Ujian Potensi Akademik</td>
                                    <td>20 Feb 2026</td>
                                    <td>05 Mei 2026</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Pengumuman Kelulusan</td>
                                    <td><span class="badge bg-success">28 Okt 2026 (Selesai)</span></td>
                                    <td><span class="badge bg-secondary">15 Mei 2026</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Registrasi Ulang & Pembayaran</td>
                                    <td>01 Nov 2026 - 15 Nov 2026</td>
                                    <td>20 Mei 2026 - 05 Jun 2026</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Awal Perkuliahan</td>
                                    <td colspan="2" class="text-center fw-bold text-primary">01 September 2026</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pengumuman 3: Syarat & Alur Pendaftaran -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning border-opacity-25 px-2 py-1 mb-2">
                        Petunjuk Teknis
                    </span>
                    <h4 class="card-title fw-bold mb-3">Syarat & Ketentuan Pendaftaran</h4>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <h6 class="fw-bold text-primary"><i class="bi bi-card-checklist me-1"></i> Syarat Umum</h6>
                                <ul class="small text-secondary mb-0 ps-3" style="line-height: 1.8;">
                                    <li>Lulusan SMA/SMK/MA atau sederajat tahun 2024, 2025, atau 2026.</li>
                                    <li>Memiliki Nomor Induk Kependudukan (NIK) valid.</li>
                                    <li>Tidak buta warna untuk program studi keteknikan dan desain.</li>
                                    <li>Sehat jasmani dan bebas narkoba.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <h6 class="fw-bold text-primary"><i class="bi bi-paperclip me-1"></i> Berkas Unggahan</h6>
                                <ul class="small text-secondary mb-0 ps-3" style="line-height: 1.8;">
                                    <li>Scan Ijazah asli / Surat Keterangan Lulus (SKL).</li>
                                    <li>Scan Kartu Keluarga dan KTP pendaftar.</li>
                                    <li>Pas foto formal terbaru dengan latar belakang merah (ukuran 4x6).</li>
                                    <li>Sertifikat piagam prestasi (khusus Jalur Prestasi).</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <!-- Card Helpdesk -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-headset text-primary me-2"></i>Kontak & Helpdesk</h5>
                    <p class="small text-muted mb-3">
                        Jika mengalami kendala teknis atau memiliki pertanyaan seputar pendaftaran, hubungi layanan kami:
                    </p>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle">
                            <i class="bi bi-whatsapp fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted">WhatsApp Hotline:</div>
                            <div class="fw-bold text-dark">+62 812-3456-7890</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle">
                            <i class="bi bi-envelope fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Email Resmi:</div>
                            <div class="fw-bold text-dark">pmb@universitas.ac.id</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-warning bg-opacity-10 text-warning-emphasis p-2 rounded-circle">
                            <i class="bi bi-clock-history fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Jam Operasional:</div>
                            <div class="fw-bold text-dark">Senin - Jumat (08:00 - 16:00 WIB)</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Unduhan Brosur -->
            <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-4 mb-4">
                <h5 class="fw-bold mb-2"><i class="bi bi-cloud-arrow-down-fill me-2"></i>Brosur Informasi</h5>
                <p class="small text-white-50 mb-3">
                    Unduh brosur lengkap mengenai rincian biaya kuliah, pilihan program studi, dan fasilitas kampus.
                </p>
                <button class="btn btn-warning fw-semibold w-100" onclick="alert('File dummy: Brosur_PMB_2026.pdf siap diunduh.');">
                    <i class="bi bi-download me-1"></i> Unduh Brosur PMB
                </button>
            </div>

            <!-- Quick Links -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Navigasi Terkait</h6>
                    <div class="d-grid gap-2">
                        <a href="search.php" class="btn btn-outline-primary btn-sm text-start">
                            <i class="bi bi-search me-2"></i> Cek Data Pendaftar
                        </a>
                        <a href="login.php" class="btn btn-outline-secondary btn-sm text-start">
                            <i class="bi bi-person-lock me-2"></i> Login Pengurus
                        </a>
                        <a href="api/pendaftaran.php" target="_blank" class="btn btn-outline-info text-dark btn-sm text-start">
                            <i class="bi bi-braces me-2"></i> Akses API Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
