<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'SIPENFA - Sistem Pengaduan Fasilitas Kampus') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar-brand { font-weight: 700; color: #0d6efd !important; letter-spacing: -0.5px; }
        .main-content { flex: 1 0 auto; }
        .footer { flex-shrink: 0; background-color: #ffffff; border-top: 1px solid #e2e8f0; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; }
        .badge-status-diajukan { background-color: #f59e0b; color: #fff; }
        .badge-status-diproses { background-color: #0284c7; color: #fff; }
        .badge-status-selesai { background-color: #10b981; color: #fff; }
        .badge-status-ditolak { background-color: #ef4444; color: #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="?page=home">
                <span class="p-2 bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-buildings"></i>
                </span>
                <span>SIPENFA <small class="text-muted fw-normal fs-6">Kampus</small></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto ms-lg-4 mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') === 'home' ? 'active fw-semibold text-primary' : '' ?>" href="?page=home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') === 'lapor' ? 'active fw-semibold text-primary' : '' ?>" href="?page=lapor">Buat Laporan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') === 'tracking' ? 'active fw-semibold text-primary' : '' ?>" href="?page=tracking">Lacak Status Tiket</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <?php if (current_user()): ?>
                        <?php if (is_admin()): ?>
                            <a href="?page=admin" class="btn btn-outline-primary btn-sm px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                            </a>
                        <?php endif; ?>
                        <a href="?page=logout" class="btn btn-light btn-sm text-danger border">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </a>
                    <?php else: ?>
                        <a href="?page=login" class="btn btn-light btn-sm px-3 border">
                            <i class="bi bi-person-lock me-1"></i> Login Admin
                        </a>
                        <a href="?page=lapor" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-plus-circle me-1"></i> Lapor Sekarang
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <?php if (!empty($flash)): ?>
            <div class="container mt-3">
                <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-<?= $flash['type'] === 'error' ? 'exclamation-triangle-fill' : 'check-circle-fill' ?> me-2"></i>
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="footer py-4 mt-5">
        <div class="container text-center text-muted small">
            <p class="mb-1">&copy; <?= date('Y') ?> <strong>SIPENFA Kampus</strong> - Sistem Pengaduan Fasilitas Sarana &amp; Prasarana.</p>
            <p class="mb-0">TUGASAKHIRPEMROG - PHP &amp; HTML.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
