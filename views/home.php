<?php $title = 'SIPENFA - Sistem Pengaduan Fasilitas Kampus'; ?>

<section class="py-5 bg-white border-bottom">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-shield-check me-1"></i> Layanan Terpadu Sarana &amp; Prasarana
                </span>
                <h1 class="display-5 fw-extrabold text-dark lh-tight mb-3">
                    Laporkan Kerusakan Fasilitas Kampus Lebih <span class="text-primary">Cepat &amp; Transparan</span>
                </h1>
                <p class="lead text-muted mb-4">
                    Temukan fasilitas kampus yang rusak? Mulai dari AC, lampu, kursi, proyektor, hingga sanitasi. Buat laporan dalam hitungan detik dan pantau proses pengerjaannya secara langsung dengan nomor tiket otomatis.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="?page=lapor" class="btn btn-primary btn-lg px-4 shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i> Buat Laporan Kerusakan
                    </a>
                    <a href="?page=tracking" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-search me-2"></i> Lacak Status Tiket
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 p-4 bg-light">
                    <h5 class="fw-bold mb-2"><i class="bi bi-qr-code-scan text-primary me-2"></i> Cek Progres Tiket Anda</h5>
                    <p class="text-muted small mb-3">Masukkan nomor tiket aduan yang Anda terima saat mengirim laporan.</p>
                    <form action="" method="GET">
                        <input type="hidden" name="page" value="tracking">
                        <div class="input-group mb-3">
                            <input type="text" name="ticket_number" class="form-control form-control-lg bg-white" placeholder="Contoh: TKT-<?= date('Ymd') ?>-0001" required>
                            <button class="btn btn-primary px-3" type="submit">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between text-muted small pt-2 border-top">
                        <span><i class="bi bi-check2-circle text-success me-1"></i> Real-time Tracking</span>
                        <span><i class="bi bi-clock-history text-info me-1"></i> Catatan Teknisi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-md-4">
                <div class="card p-3 border-0 bg-white shadow-sm">
                    <div class="fs-2 fw-bold text-primary"><?= $totalComplaints ?></div>
                    <div class="text-muted small fw-medium">Total Laporan Masuk</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 border-0 bg-white shadow-sm">
                    <div class="fs-2 fw-bold text-info"><?= $processedComplaints ?></div>
                    <div class="text-muted small fw-medium">Sedang Dikerjakan Sarpras</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 border-0 bg-white shadow-sm">
                    <div class="fs-2 fw-bold text-success"><?= $completedComplaints ?></div>
                    <div class="text-muted small fw-medium">Fasilitas Selesai Diperbaiki</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Kategori Sarana &amp; Prasarana</h3>
            <p class="text-muted">Pilih kategori fasilitas yang ingin Anda laporkan untuk memudahkan tim teknisi</p>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 p-4 border bg-white shadow-sm">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="p-3 bg-primary-subtle text-primary rounded-3 fs-4">
                                <i class="bi <?= e($category['icon'] ?: 'bi-tools') ?>"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0"><?= e($category['name']) ?></h5>
                                <span class="badge bg-light text-muted border"><?= (int) $category['complaints_count'] ?> Laporan</span>
                            </div>
                        </div>
                        <p class="text-muted small mb-3"><?= e($category['description']) ?></p>
                        <a href="?page=lapor&amp;category_id=<?= (int) $category['id'] ?>" class="btn btn-outline-primary btn-sm mt-auto">
                            Lapor Kategori Ini <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Aktivitas Laporan Terkini</h4>
                <p class="text-muted small mb-0">Transparansi alur penanganan fasilitas kampus</p>
            </div>
            <a href="?page=tracking" class="btn btn-light btn-sm border">Lacak Tiket Anda &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle border bg-white">
                <thead class="table-light">
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Waktu Pelaporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentComplaints)): ?>
                        <?php foreach ($recentComplaints as $complaint): ?>
                            <tr>
                                <td><span class="fw-bold text-primary font-monospace"><?= e($complaint['ticket_number']) ?></span></td>
                                <td><?= e($complaint['category_name']) ?></td>
                                <td><i class="bi bi-geo-alt text-muted me-1"></i><?= e($complaint['location']) ?></td>
                                <td>
                                    <span class="badge badge-status-<?= e($complaint['status']) ?> px-3 py-2 rounded-pill">
                                        <?= e(ucfirst($complaint['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= e(time_ago($complaint['created_at'])) ?></td>
                                <td>
                                    <a href="?page=tracking&amp;ticket_number=<?= urlencode($complaint['ticket_number']) ?>" class="btn btn-sm btn-outline-primary">
                                        Detail <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada laporan kerusakan yang tercatat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
