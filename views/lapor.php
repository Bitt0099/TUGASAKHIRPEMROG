<?php
$title = 'Formulir Laporan Kerusakan Fasilitas';
$authUser = current_user();
$selectedCategory = (int) ($old['category_id'] ?? ($_GET['category_id'] ?? 0));
$selectedPriority = $old['priority'] ?? 'sedang';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Form Laporan Kerusakan</h2>
                    <p class="text-muted">Isi data laporan fasilitas di bawah ini secara jelas agar cepat ditangani tim Sarpras.</p>
                </div>
                <a href="?page=home" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-octagon-fill me-2"></i> Periksa kembali isian formulir:</h6>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm p-4 bg-white">
                <form action="?page=lapor" method="POST" enctype="multipart/form-data">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge me-2"></i> Identitas Pelapor</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="reporter_name" class="form-control" value="<?= e($old['reporter_name'] ?? ($authUser['name'] ?? '')) ?>" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">NIM Mahasiswa / NIP</label>
                            <input type="text" name="reporter_nim" class="form-control" value="<?= e($old['reporter_nim'] ?? ($authUser['nim'] ?? '')) ?>" placeholder="Contoh: 2210114001 (Opsional)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. WhatsApp / HP Aktif <span class="text-danger">*</span></label>
                            <input type="text" name="reporter_phone" class="form-control" value="<?= e($old['reporter_phone'] ?? '') ?>" placeholder="Contoh: 081234567890" required>
                            <div class="form-text">Untuk konfirmasi teknisi jika diperlukan arahan lokasi.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="reporter_email" class="form-control" value="<?= e($old['reporter_email'] ?? ($authUser['email'] ?? '')) ?>" placeholder="nama@kampus.ac.id">
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-tools me-2"></i> Detail Kerusakan Fasilitas</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Fasilitas <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled <?= $selectedCategory === 0 ? 'selected' : '' ?>>-- Pilih Kategori --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= (int) $category['id'] ?>" <?= $selectedCategory === (int) $category['id'] ? 'selected' : '' ?>>
                                        <?= e($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tingkat Urgensi <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="rendah" <?= $selectedPriority === 'rendah' ? 'selected' : '' ?>>Rendah (Kerusakan minor tidak ganggu kuliah)</option>
                                <option value="sedang" <?= $selectedPriority === 'sedang' ? 'selected' : '' ?>>Sedang (Perlu perbaikan dalam 1-2 hari)</option>
                                <option value="tinggi" <?= $selectedPriority === 'tinggi' ? 'selected' : '' ?>>Tinggi (Mengganggu proses pembelajaran)</option>
                                <option value="darurat" <?= $selectedPriority === 'darurat' ? 'selected' : '' ?>>Darurat (Bahaya keselamatan / korsleting/banjir)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Lokasi Spesifik Fasilitas <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control" value="<?= e($old['location'] ?? '') ?>" placeholder="Contoh: Gedung B Lantai 3 Ruang 304, dekat jendela" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Keluhan / Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Jelaskan secara detail bagian mana yang rusak, apa yang terjadi, dan kendala yang ditimbulkan..." required><?= e($old['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Upload Bukti Foto Kerusakan</label>
                            <input type="file" name="evidence_photo" id="evidenceInput" class="form-control" accept="image/*" onchange="handleImageSelect(this)">
                            <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Foto besar akan otomatis dikompres agar cepat terunggah.</div>
                            <div id="previewContainer" class="mt-3 d-none">
                                <p class="small text-muted mb-1">Pratinjau Foto: <span id="fileSizeInfo" class="badge bg-light text-dark border"></span></p>
                                <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail rounded-3 shadow-sm" style="max-height: 220px;">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-lg shadow-sm">
                            <i class="bi bi-send-fill me-2"></i> Kirim Laporan Pengaduan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function handleImageSelect(input) {
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('previewContainer');
        const info = document.getElementById('fileSizeInfo');

        if (!input.files || !input.files[0]) {
            container.classList.add('d-none');
            return;
        }

        const file = input.files[0];
        const btn = document.getElementById('submitBtn');
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('d-none');

            // Kompres otomatis jika ukuran > 1 MB agar tidak melebihi batas payload Vercel (4.5 MB)
            if (file.size > 1024 * 1024 && file.type.startsWith('image/')) {
                btn.disabled = true;
                info.textContent = 'Mengompres foto...';
                const img = new Image();
                img.onload = function() {
                    const maxDim = 1400;
                    let w = img.width;
                    let h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w > h) { h = Math.round(h * maxDim / w); w = maxDim; }
                        else { w = Math.round(w * maxDim / h); h = maxDim; }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    canvas.toBlob(function(blob) {
                        if (blob && blob.size < file.size) {
                            const compressed = new File([blob], file.name.replace(/\.[^.]+$/, '.jpg'), { type: 'image/jpeg' });
                            const dt = new DataTransfer();
                            dt.items.add(compressed);
                            input.files = dt.files;
                            preview.src = URL.createObjectURL(compressed);
                            info.textContent = (compressed.size / 1024).toFixed(0) + ' KB (dikompres)';
                        } else {
                            info.textContent = (file.size / 1024).toFixed(0) + ' KB';
                        }
                        btn.disabled = false;
                    }, 'image/jpeg', 0.8);
                };
                img.onerror = function() { btn.disabled = false; };
                img.src = e.target.result;
            } else {
                info.textContent = (file.size / 1024).toFixed(0) + ' KB';
            }
        };
        reader.readAsDataURL(file);
    }
</script>
