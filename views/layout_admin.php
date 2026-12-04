<?php $authUser = current_user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin Panel - Pengaduan Fasilitas Kampus') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; color: #0f172a; }
        .sidebar { width: 260px; min-height: 100vh; background-color: #0f172a; color: #94a3b8; }
        .sidebar .nav-link { color: #94a3b8; padding: 0.75rem 1rem; border-radius: 8px; font-weight: 500; display: flex; align-items: center; gap: 0.75rem; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #ffffff; background-color: #1e293b; }
        .sidebar .nav-link.active { background-color: #2563eb; }
        .content-area { flex: 1; overflow-x: hidden; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); }
        .badge-status-diajukan { background-color: #f59e0b; color: #fff; }
        .badge-status-diproses { background-color: #0284c7; color: #fff; }
        .badge-status-selesai { background-color: #10b981; color: #fff; }
        .badge-status-ditolak { background-color: #ef4444; color: #fff; }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar p-3 d-flex flex-column flex-shrink-0">
            <a href="?page=admin" class="d-flex align-items-center gap-2 text-white text-decoration-none px-2 py-3 mb-3 border-bottom border-secondary">
                <span class="p-2 bg-primary rounded-3 text-white"><i class="bi bi-shield-check"></i></span>
                <span class="fs-5 fw-bold">SARPRAS Admin</span>
            </a>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="?page=admin" class="nav-link <?= ($page ?? '') === 'admin' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?page=admin_complaints" class="nav-link <?= in_array($page ?? '', ['admin_complaints', 'admin_complaint_show'], true) ? 'active' : '' ?>">
                        <i class="bi bi-ticket-perforated"></i> Antrean Aduan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?page=admin_categories" class="nav-link <?= ($page ?? '') === 'admin_categories' ? 'active' : '' ?>">
                        <i class="bi bi-tags"></i> Kategori Fasilitas
                    </a>
                </li>
                <li class="nav-item mt-4 pt-3 border-top border-secondary">
                    <a href="?page=home" class="nav-link" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat Portal Publik
                    </a>
                </li>
            </ul>
            <div class="pt-3 border-top border-secondary">
                <div class="d-flex align-items-center justify-content-between text-white px-2">
                    <div>
                        <div class="fw-semibold small"><?= e($authUser['name'] ?? 'Admin Sarpras') ?></div>
                        <div class="text-muted" style="font-size: 11px;">Administrator</div>
                    </div>
                    <a href="?page=logout" class="btn btn-sm btn-outline-danger" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                </div>
            </div>
        </aside>

        <div class="content-area">
            <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><?= e($pageTitle ?? 'Dashboard') ?></h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-calendar3 me-1"></i> <?= date('d F Y') ?>
                    </span>
                    <a href="?page=home" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-globe me-1"></i> Ke Halaman Utama
                    </a>
                </div>
            </header>

            <main class="p-4">
                <?php if (!empty($flash)): ?>
                    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-<?= $flash['type'] === 'error' ? 'exclamation-triangle-fill' : 'check-circle-fill' ?> me-2"></i>
                        <?= e($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $content ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
