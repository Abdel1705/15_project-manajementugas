<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Manajemen Tugas Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <header class="main-header">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <a href="dashboard.php" class="text-decoration-none brand-title fs-4">Tugas Mahasiswa</a>

            <ul class="top-nav">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>

                <li>
                    <a href="#">Data Master ▾</a>
                    <div class="dropdown-css">
                        <a href="tugas.php">Data Tugas</a>
                        <a href="#">Data Mahasiswa</a>
                        <a href="#">Data User</a>
                    </div>
                </li>

                <li>
                    <a href="#">Pengumpulan ▾</a>
                    <div class="dropdown-css">
                        <a href="pengumpulan.php">Daftar Pengumpulan</a>
                        <a href="rekap.php">Rekap Pengumpulan</a>
                    </div>
                </li>

                <li><a href="#">Logout</a></li>
            </ul>
        </div>
    </header>

    <main class="page-section">
        <div class="container">

            <section class="card hero-card p-4 p-md-5 mb-4">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-light text-primary mb-3">Dashboard Utama</span>
                        <h1 class="fw-bold mb-3">Monitoring Tugas Mahasiswa Lebih Mudah</h1>
                        <p class="mb-0 opacity-75">
                            Kelola data tugas, pantau status pengumpulan, validasi deadline, dan lihat rekap pengumpulan tugas mahasiswa dalam satu halaman.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                        <a href="tugas.html" class="btn btn-light text-primary px-4 py-3">Kelola Tugas</a>
                    </div>
                </div>
            </section>

            <section class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-secondary mb-1">Total Tugas</p>
                                <h3 class="fw-bold mb-0">12</h3>
                            </div>
                            <div class="icon-circle icon-blue">T</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stats-card p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-secondary mb-1">Dikumpulkan</p>
                                <h3 class="fw-bold mb-0">84</h3>
                            </div>
                            <div class="icon-circle icon-green">✓</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stats-card p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-secondary mb-1">Belum</p>
                                <h3 class="fw-bold mb-0">19</h3>
                            </div>
                            <div class="icon-circle icon-yellow">!</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="stats-card p-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-secondary mb-1">Terlambat</p>
                                <h3 class="fw-bold mb-0">7</h3>
                            </div>
                            <div class="icon-circle icon-red">×</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="row g-4">
                <div class="col-lg-8">
                    <div class="content-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Tugas Terbaru</h5>
                            <a href="tugas.html" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Tugas</th>
                                        <th>Mata Kuliah</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Membuat Halaman Login</td>
                                        <td>Pemrograman Web</td>
                                        <td>10 Juli 2026, 23:59</td>
                                        <td><span class="badge badge-soft-primary">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Desain Database MySQL</td>
                                        <td>Basis Data</td>
                                        <td>12 Juli 2026, 23:59</td>
                                        <td><span class="badge badge-soft-primary">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>CRUD Data Mahasiswa</td>
                                        <td>Pemrograman Web</td>
                                        <td>15 Juli 2026, 23:59</td>
                                        <td><span class="badge badge-soft-warning">Draft</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="content-card p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Sistem</h5>
                        <div class="mb-3">
                            <p class="text-secondary mb-1">Persentase Pengumpulan</p>
                            <div class="progress rounded-pill" style="height: 12px;">
                                <div class="progress-bar" style="width: 78%;">78%</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="pengumpulan.html" class="btn btn-outline-primary">Daftar Pengumpulan</a>
                            <a href="rekap.html" class="btn btn-outline-success">Rekap Pengumpulan</a>
                            <a href="login.html" class="btn btn-outline-danger">Logout</a>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="py-4">
        <div class="container text-center footer-text">
            Sistem Manajemen Tugas Mahasiswa
        </div>
    </footer>

</body>
</html>