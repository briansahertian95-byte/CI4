<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Sistem Data Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/dashboard'); ?>">Desa Digital</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= base_url('/dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/penduduk'); ?>">Data Penduduk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/bansos'); ?>">Bantuan Sosial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/penerima'); ?>">Penerima Bantuan</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="btn btn-danger btn-sm" href="<?= base_url('/logout'); ?>">Keluar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="container py-5">
    <div>
        <h1 class="h3 mb-1">Dashboard Visualisasi Data Desa</h1>
        <p class="text-muted mb-4">Ringkasan data dan statistik desa.</p>
    </div>

    <!-- Quick Links Menu -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <a href="<?= base_url('/penduduk'); ?>" class="text-decoration-none">
                <div class="card bg-gradient text-dark shadow-sm h-100 border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-center text-black">
                        <div class="mb-2">
                            <i class="bi bi-people" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Data Penduduk</h6>
                        <small>Kelola data penduduk</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="<?= base_url('/bansos'); ?>" class="text-decoration-none">
                <div class="card bg-gradient text-dark shadow-sm h-100 border-0" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-center text-black">
                        <div class="mb-2">
                            <i class="bi bi-heart-hands" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Bantuan Sosial</h6>
                        <small>Program bantuan</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="<?= base_url('/penerima'); ?>" class="text-decoration-none">
                <div class="card bg-gradient text-dark shadow-sm h-100 border-0" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-center text-black">
                        <div class="mb-2">
                            <i class="bi bi-person-check" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Penerima Bantuan</h6>
                        <small>Daftar penerima</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="<?= base_url('/logout'); ?>" class="text-decoration-none">
                <div class="card bg-gradient text-dark shadow-sm h-100 border-0" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="card-body text-center text-black">
                        <div class="mb-2">
                            <i class="bi bi-box-arrow-right" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Keluar</h6>
                        <small>Logout sistem</small>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <hr class="mb-4">

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Total Penduduk</h5>
                    <h2 class="display-5 fw-bold"><?= $total_penduduk ?? 0; ?></h2>
                    <p class="text-white-50 mb-0">Jiwa</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Program Bansos</h5>
                    <h2 class="display-5 fw-bold"><?= $total_bansos ?? 0; ?></h2>
                    <p class="text-white-50 mb-0">Program</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-dark shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Penerima Bantuan</h5>
                    <h2 class="display-5 fw-bold"><?= $total_penerima ?? 0; ?></h2>
                    <p class="text-secondary mb-0">Warga</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Statistik Penerima per Program Bansos</h5>
                </div>
                <div class="card-body">
                    <canvas id="barChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Demografi Jenis Kelamin</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="pieChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

    <script>
        // 1. Konfigurasi Grafik Batang (Bar Chart Bansos)
        const ctxBar = document.getElementById('barChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?= $chart_bantuan_label; ?>, // Data Nama Bansos dari PHP
                datasets: [{
                    label: 'Jumlah Penerima (Orang)',
                    data: <?= $chart_bantuan_data; ?>, // Data Angka dari PHP
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // 2. Konfigurasi Grafik Lingkaran (Pie Chart Gender)
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [<?= $pria; ?>, <?= $wanita; ?>], // Data Angka Gender dari PHP
                    backgroundColor: ['#3498db', '#e74c3c'],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>