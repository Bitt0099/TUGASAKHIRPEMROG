<?php $title = 'Laporan Berhasil Diajukan'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <div class="mb-4">
                <span class="p-4 bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-check-lg fs-1"></i>
                </span>
            </div>

            <h2 class="fw-bold mb-2">Laporan Berhasil Diajukan!</h2>
            <p class="text-muted mb-4">
                Terima kasih atas kepedulian Anda. Laporan kerusakan fasilitas telah diterima oleh sistem dan sedang masuk dalam antrean staf Sarana &amp; Prasarana.
            </p>

            <div class="card p-4 border bg-white shadow-sm mb-4">
                <span class="text-muted small fw-semibold text-uppercase tracking-wider mb-1">Nomor Tiket Aduan Anda</span>
                <div class="d-flex align-items-center justify-content-center gap-2 my-2">
                    <span id="ticketNumberText" class="display-6 fw-bold text-primary font-monospace"><?= e($complaint['ticket_number']) ?></span>
                    <button class="btn btn-outline-secondary btn-sm" onclick="copyTicket()" title="Salin Nomor Tiket">
                        <i class="bi bi-clipboard" id="copyIcon"></i>
                    </button>
                </div>
                <div class="text-muted small mt-2">
                    <i class="bi bi-info-circle me-1"></i> Simpan nomor tiket ini untuk memantau perkembangan tindak lanjut teknisi.
                </div>
            </div>

            <div class="card p-4 text-start bg-light border mb-4">
                <h6 class="fw-bold text-dark mb-3">Ringkasan Laporan:</h6>
                <div class="row g-2 small">
                    <div class="col-4 text-muted">Pelapor:</div>
                    <div class="col-8 fw-semibold"><?= e($complaint['reporter_name']) ?> (<?= e($complaint['reporter_phone']) ?>)</div>

                    <div class="col-4 text-muted">Kategori:</div>
                    <div class="col-8 fw-semibold"><?= e($complaint['category_name']) ?></div>

                    <div class="col-4 text-muted">Lokasi:</div>
                    <div class="col-8 fw-semibold"><?= e($complaint['location']) ?></div>

                    <div class="col-4 text-muted">Waktu Lapor:</div>
                    <div class="col-8 fw-semibold"><?= e(format_wib($complaint['created_at'])) ?> WIB</div>
                </div>
            </div>

            <div class="d-flex justify-content-center gap-3">
                <a href="?page=tracking&amp;ticket_number=<?= urlencode($complaint['ticket_number']) ?>" class="btn btn-primary px-4">
                    <i class="bi bi-search me-1"></i> Lacak Status Tiket
                </a>
                <a href="?page=lapor" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-plus-lg me-1"></i> Buat Laporan Lain
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function copyTicket() {
        const text = document.getElementById('ticketNumberText').innerText;
        navigator.clipboard.writeText(text).then(() => {
            const icon = document.getElementById('copyIcon');
            icon.className = 'bi bi-check2 text-success';
            setTimeout(() => {
                icon.className = 'bi bi-clipboard';
            }, 2000);
        });
    }
</script>
