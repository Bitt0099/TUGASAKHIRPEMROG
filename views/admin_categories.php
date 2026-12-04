<?php $pageTitle = 'Kelola Kategori Fasilitas'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Kategori Sarana &amp; Prasarana</h5>
        <span class="text-muted small">Kelola kelompok fasilitas yang dapat dipilih mahasiswa/civitas akademika saat melapor.</span>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
    </button>
</div>

<div class="card border-0 shadow-sm bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">Icon</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Laporan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="text-center">
                                <span class="p-2 bg-primary-subtle text-primary rounded-3 d-inline-block">
                                    <i class="bi <?= e($category['icon'] ?: 'bi-tag') ?>"></i>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold"><?= e($category['name']) ?></div>
                                <small class="text-muted font-monospace"><?= e($category['slug']) ?></small>
                            </td>
                            <td>
                                <span class="text-secondary small"><?= e($category['description'] ?: '-') ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= (int) $category['complaints_count'] ?> Aduan</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?= (int) $category['id'] ?>" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="?page=admin_categories" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')" class="d-inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="modal fade text-start" id="editModal<?= (int) $category['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="?page=admin_categories" method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Nama Kategori</label>
                                                        <input type="text" name="name" class="form-control" value="<?= e($category['name']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Icon Bootstrap (Class)</label>
                                                        <input type="text" name="icon" class="form-control" value="<?= e($category['icon']) ?>" placeholder="bi-tools">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Deskripsi</label>
                                                        <textarea name="description" rows="3" class="form-control"><?= e($category['description']) ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada kategori fasilitas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?page=admin_categories" method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Meja &amp; Kursi Perkuliahan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Icon Bootstrap (Opsional)</label>
                        <input type="text" name="icon" class="form-control" placeholder="bi-tools" value="bi-tag">
                        <small class="text-muted">Gunakan class icon dari Bootstrap Icons (contoh: bi-snow, bi-wifi, bi-tools)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Fasilitas</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Jelaskan jenis sarana apa saja yang tercakup..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
