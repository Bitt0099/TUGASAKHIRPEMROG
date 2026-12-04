<?php $pageTitle = 'Dashboard Ringkasan Sarpras'; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-0 bg-white shadow-sm border-start border-4 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Aduan</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= (int) $stats['total'] ?></h3>
                </div>
                <span class="p-3 bg-primary-subtle text-primary rounded-3 fs-4"><i class="bi bi-inbox-fill"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-0 bg-white shadow-sm border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Aduan Masuk</span>
                    <h3 class="fw-bold mb-0 text-warning"><?= (int) $stats['diajukan'] ?></h3>
                </div>
                <span class="p-3 bg-warning-subtle text-warning rounded-3 fs-4"><i class="bi bi-clock-fill"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-0 bg-white shadow-sm border-start border-4 border-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Sedang Diproses</span>
                    <h3 class="fw-bold mb-0 text-info"><?= (int) $stats['diproses'] ?></h3>
                </div>
                <span class="p-3 bg-info-subtle text-info rounded-3 fs-4"><i class="bi bi-tools"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-0 bg-white shadow-sm border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Selesai Diperbaiki</span>
                    <h3 class="fw-bold mb-0 text-success"><?= (int) $stats['selesai'] ?></h3>
                </div>
                <span class="p-3 bg-success-subtle text-success rounded-3 fs-4"><i class="bi bi-check-circle-fill"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-ticket-perforated me-2 text-primary"></i> Aduan Fasilitas Terbaru</h6>
                <a href="?page=admin_complaints" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tiket</th>
                            <th>Pelapor</th>
                            <th>Kategori &amp; Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentComplaints)): ?>
                            <?php foreach ($recentComplaints as $c): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold font-monospace text-primary"><?= e($c['ticket_number']) ?></span>
                                        <div class="text-muted" style="font-size: 11px;"><?= e(format_wib($c['created_at'], 'd/m/Y H:i')) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= e($c['reporter_name']) ?></div>
                                        <small class="text-muted"><?= e($c['reporter_phone']) ?></small>
                                    </td>
                                    <td>
                                        <div><span class="badge bg-light text-dark border"><?= e($c['category_name']) ?></span></div>
                                        <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= e($c['location']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-status-<?= e($c['status']) ?> px-2 py-1 rounded-pill">
                                            <?= e(ucfirst($c['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?page=admin_complaint_show&amp;id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-primary">
                                            Tindak Lanjut <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada aduan tercatat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-white mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2 text-primary"></i> Sebaran Kategori Laporan</h6>
            </div>
            <div class="card-body p-3">
                <ul class="list-group list-group-flush">
                    <?php foreach ($categories as $category): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span><i class="bi <?= e($category['icon']) ?> me-2 text-primary"></i> <?= e($category['name']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= (int) $category['complaints_count'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i> Catatan Teknisi Terkini</h6>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($recentHandlings)): ?>
                    <?php foreach ($recentHandlings as $handling): ?>
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold text-primary font-monospace small"><?= e($handling['ticket_number']) ?></span>
                                <small class="text-muted" style="font-size: 11px;"><?= e(time_ago($handling['created_at'])) ?></small>
                            </div>
                            <p class="mb-1 text-secondary small"><?= e(str_limit($handling['handling_notes'], 80)) ?></p>
                            <small class="text-muted">Oleh: <?= e($handling['handler_name'] ?: 'Admin') ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted small mb-0 text-center py-3">Belum ada catatan penanganan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
