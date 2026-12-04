<?php
$pageTitle = 'Tindak Lanjut Pengaduan';
$evidenceUrl = media_url($complaint['evidence_photo'] ?? null);
$waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $complaint['reporter_phone']));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tiket: <span class="font-monospace text-primary"><?= e($complaint['ticket_number']) ?></span></h4>
        <span class="text-muted small">Diajukan pada <?= e(format_wib($complaint['created_at'], 'd F Y, H:i')) ?> WIB</span>
    </div>
    <a href="?page=admin_complaints" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm bg-white mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-info-circle me-2 text-primary"></i> Rincian Keluhan Fasilitas</h6>
                <span class="badge badge-status-<?= e($complaint['status']) ?> px-3 py-2 rounded-pill fs-6">
                    <?= e(strtoupper($complaint['status'])) ?>
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="text-muted small d-block">Kategori Fasilitas</label>
                        <span class="fw-bold text-dark fs-6"><?= e($complaint['category_name']) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small d-block">Prioritas</label>
                        <span class="badge bg-secondary text-uppercase"><?= e($complaint['priority']) ?></span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small d-block">Nama Pelapor</label>
                        <div class="fw-semibold"><?= e($complaint['reporter_name']) ?></div>
                        <small class="text-muted"><?= !empty($complaint['reporter_nim']) ? 'NIM: ' . e($complaint['reporter_nim']) : '' ?></small>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small d-block">Kontak WhatsApp / HP</label>
                        <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" class="fw-semibold text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i> <?= e($complaint['reporter_phone']) ?>
                        </a>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small d-block">Lokasi Spesifik Fasilitas</label>
                        <div class="p-2 bg-light rounded border fw-semibold">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= e($complaint['location']) ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small d-block">Deskripsi Lengkap Kerusakan</label>
                        <div class="p-3 bg-light rounded border text-secondary">
                            <?= nl2br(e($complaint['description'])) ?>
                        </div>
                    </div>
                </div>

                <?php if ($evidenceUrl): ?>
                    <div class="mt-3">
                        <label class="text-muted small d-block mb-2">Foto Bukti dari Pelapor</label>
                        <a href="<?= e($evidenceUrl) ?>" target="_blank">
                            <img src="<?= e($evidenceUrl) ?>" alt="Bukti Pelapor" class="img-fluid rounded border shadow-sm" style="max-height: 250px;">
                        </a>
                        <small class="text-muted d-block mt-1"><i class="bi bi-box-arrow-up-right me-1"></i> Klik untuk membuka ukuran penuh</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-primary text-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i> Form Update Status &amp; Tindak Lanjut</h6>
            </div>
            <div class="card-body p-4">
                <form action="?page=admin_complaint_show&amp;id=<?= (int) $complaint['id'] ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ubah Status Tiket <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-select-lg" required>
                            <option value="diajukan" <?= $complaint['status'] === 'diajukan' ? 'selected' : '' ?>>Diajukan (Belum diproses)</option>
                            <option value="diproses" <?= $complaint['status'] === 'diproses' ? 'selected' : '' ?>>Diproses (Teknisi Ditugaskan / Dalam Pengerjaan)</option>
                            <option value="selesai" <?= $complaint['status'] === 'selesai' ? 'selected' : '' ?>>Selesai (Fasilitas Sudah Diperbaiki &amp; Normal)</option>
                            <option value="ditolak" <?= $complaint['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak (Data Tidak Valid / Bukan Kewenangan Kampus)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Penanganan / Laporan Teknisi <span class="text-danger">*</span></label>
                        <textarea name="handling_notes" rows="4" class="form-control" placeholder="Contoh: Petugas Sarpras telah memeriksa unit AC di R304..." required></textarea>
                        <div class="form-text">Catatan ini akan tampil secara publik pada pelacakan tiket pelapor.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Upload Foto Bukti Pengerjaan (Opsional)</label>
                        <input type="file" name="action_photo" class="form-control" accept="image/*">
                        <div class="form-text">Lampirkan foto fasilitas yang telah selesai diperbaiki atau diganti.</div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-lg shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan &amp; Perbarui Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i> Riwayat Log Penanganan Sarpras</h6>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($handlings)): ?>
                    <div class="timeline">
                        <?php foreach ($handlings as $log): ?>
                            <?php $actionUrl = media_url($log['action_photo'] ?? null); ?>
                            <div class="border-start border-3 border-primary ps-3 pb-4 ms-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-status-<?= e($log['current_status']) ?>">
                                        <?= e(ucfirst($log['previous_status'])) ?> &rarr; <?= e(ucfirst($log['current_status'])) ?>
                                    </span>
                                    <small class="text-muted" style="font-size: 11px;"><?= e(format_wib($log['created_at'], 'd/m/y H:i')) ?></small>
                                </div>
                                <div class="small text-muted mb-2">Oleh: <strong><?= e($log['handler_name'] ?: 'Admin Sarpras') ?></strong></div>
                                <div class="p-3 bg-light rounded border text-secondary small">
                                    <?= nl2br(e($log['handling_notes'])) ?>
                                </div>
                                <?php if ($actionUrl): ?>
                                    <div class="mt-2">
                                        <small class="text-muted d-block mb-1">Bukti Selesai:</small>
                                        <a href="<?= e($actionUrl) ?>" target="_blank">
                                            <img src="<?= e($actionUrl) ?>" alt="Foto Penanganan" class="img-thumbnail rounded" style="max-height: 120px;">
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-hourglass text-secondary fs-2 d-block mb-2"></i>
                        Belum ada riwayat penanganan untuk tiket ini. Silakan input pada form di sebelah kiri.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
