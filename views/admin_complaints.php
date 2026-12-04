<?php $pageTitle = 'Daftar Antrean Pengaduan Fasilitas'; ?>

<div class="card border-0 shadow-sm bg-white mb-4">
    <div class="card-body p-3">
        <form action="" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="admin_complaints">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor tiket, pelapor, lokasi..." value="<?= e($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="diajukan" <?= $statusFilter === 'diajukan' ? 'selected' : '' ?>>Diajukan</option>
                    <option value="diproses" <?= $statusFilter === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="selesai" <?= $statusFilter === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="ditolak" <?= $statusFilter === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) $catFilter === (string) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i> Filter</button>
                <a href="?page=admin_complaints" class="btn btn-light border" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm bg-white">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Total Tiket: <?= count($complaints) ?> Data</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tiket &amp; Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Lokasi Kerusakan</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($complaints)): ?>
                    <?php foreach ($complaints as $c): ?>
                        <?php
                        $badgePriority = match ($c['priority']) {
                            'darurat' => 'bg-danger',
                            'tinggi' => 'bg-warning text-dark',
                            'sedang' => 'bg-info text-white',
                            default => 'bg-secondary',
                        };
                        ?>
                        <tr>
                            <td>
                                <span class="fw-bold text-primary font-monospace"><?= e($c['ticket_number']) ?></span>
                                <div class="text-muted small"><?= e(format_wib($c['created_at'], 'd/m/Y H:i')) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($c['reporter_name']) ?></div>
                                <small class="text-muted"><?= e($c['reporter_phone']) ?></small>
                                <?php if (!empty($c['reporter_nim'])): ?>
                                    <div class="badge bg-light text-muted border" style="font-size: 10px;"><?= e($c['reporter_nim']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= e($c['category_name']) ?></span>
                            </td>
                            <td>
                                <div><?= e(str_limit($c['location'], 35)) ?></div>
                                <small class="text-muted"><?= e(str_limit($c['description'], 40)) ?></small>
                            </td>
                            <td>
                                <span class="badge <?= $badgePriority ?> text-uppercase"><?= e($c['priority']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-status-<?= e($c['status']) ?> px-3 py-1 rounded-pill">
                                    <?= e(ucfirst($c['status'])) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="?page=admin_complaint_show&amp;id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-primary" title="Tindak Lanjut">
                                        <i class="bi bi-pencil-square"></i> Proses
                                    </a>
                                    <form action="?page=admin_complaints" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data tiket ini?')" class="d-inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 text-secondary d-block mb-2"></i>
                            Tidak ada data tiket pengaduan yang cocok dengan filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
