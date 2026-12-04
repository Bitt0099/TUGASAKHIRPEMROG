<?php

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/storage.php';
require_once __DIR__ . '/../config/helpers.php';

// Tentukan halaman aktif baik dari ?page=... maupun dari URI path (/lapor, /tracking, /login, /admin)
$page = $_GET['page'] ?? '';
if ($page === '') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $uriPath = trim($uriPath, '/');
    if (str_starts_with($uriPath, 'TUGASAKHIRPEMROG')) {
        $uriPath = trim(substr($uriPath, strlen('TUGASAKHIRPEMROG')), '/');
    }
    $page = match ($uriPath) {
        '', 'index.php', 'api', 'api/index.php' => 'home',
        'lapor' => 'lapor',
        'tracking' => 'tracking',
        'login' => 'login',
        'logout' => 'logout',
        'admin' => 'admin',
        'admin/pengaduan' => 'admin_complaints',
        'admin/kategori' => 'admin_categories',
        default => 'home',
    };
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $pdo = get_db();
} catch (Throwable $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Koneksi Database Error</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light p-5">';
    echo '<div class="container"><div class="alert alert-danger shadow-sm"><h4>Koneksi Database Gagal</h4>';
    echo '<p>Pastikan konfigurasi database (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) sudah benar.</p>';
    echo '<pre class="small mb-0">' . e($e->getMessage()) . '</pre></div></div></body></html>';
    exit;
}

switch ($page) {
    // =========================================================================
    // 1. BERANDA PUBLIK
    // =========================================================================
    case 'home':
        $categories = $pdo->query(
            'SELECT c.*, COUNT(cp.id) AS complaints_count
             FROM categories c
             LEFT JOIN complaints cp ON cp.category_id = c.id
             GROUP BY c.id
             ORDER BY c.id ASC'
        )->fetchAll();

        $totalComplaints = (int) $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
        $processedComplaints = (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'diproses'")->fetchColumn();
        $completedComplaints = (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'selesai'")->fetchColumn();

        $recentComplaints = $pdo->query(
            'SELECT cp.*, c.name AS category_name
             FROM complaints cp
             JOIN categories c ON c.id = cp.category_id
             ORDER BY cp.created_at DESC, cp.id DESC
             LIMIT 5'
        )->fetchAll();

        render_view('home', compact(
            'categories',
            'totalComplaints',
            'processedComplaints',
            'completedComplaints',
            'recentComplaints',
            'page'
        ));
        break;

    // =========================================================================
    // 2. FORMULIR LAPORAN KERUSAKAN
    // =========================================================================
    case 'lapor':
        $errors = [];
        $old = $_POST;

        if ($method === 'POST') {
            $reporterName = trim($_POST['reporter_name'] ?? '');
            $reporterNim = trim($_POST['reporter_nim'] ?? '') ?: null;
            $reporterEmail = trim($_POST['reporter_email'] ?? '') ?: null;
            $reporterPhone = trim($_POST['reporter_phone'] ?? '');
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $location = trim($_POST['location'] ?? '');
            $priority = $_POST['priority'] ?? 'sedang';
            $description = trim($_POST['description'] ?? '');

            if ($reporterName === '') {
                $errors[] = 'Nama lengkap wajib diisi.';
            }
            if ($reporterPhone === '') {
                $errors[] = 'Nomor WhatsApp / HP aktif wajib diisi.';
            }
            if ($categoryId <= 0) {
                $errors[] = 'Kategori fasilitas wajib dipilih.';
            }
            if ($location === '') {
                $errors[] = 'Lokasi spesifik fasilitas wajib diisi.';
            }
            if (mb_strlen($description) < 10) {
                $errors[] = 'Deskripsi kerusakan minimal 10 karakter.';
            }
            if (!in_array($priority, ['rendah', 'sedang', 'tinggi', 'darurat'], true)) {
                $priority = 'sedang';
            }

            $evidencePath = null;
            if (empty($errors) && isset($_FILES['evidence_photo']) && ($_FILES['evidence_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                try {
                    $evidencePath = upload_photo($_FILES['evidence_photo'], 'complaints');
                } catch (Throwable $ex) {
                    $errors[] = $ex->getMessage();
                }
            }

            if (empty($errors)) {
                $ticketNumber = generate_ticket_number($pdo);
                $now = date('Y-m-d H:i:s');
                $user = current_user();

                $stmt = $pdo->prepare(
                    'INSERT INTO complaints
                     (ticket_number, category_id, user_id, reporter_name, reporter_nim, reporter_email, reporter_phone, location, description, evidence_photo, status, priority, created_at, updated_at)
                     VALUES
                     (:ticket_number, :category_id, :user_id, :reporter_name, :reporter_nim, :reporter_email, :reporter_phone, :location, :description, :evidence_photo, :status, :priority, :created_at, :updated_at)'
                );
                $stmt->execute([
                    ':ticket_number' => $ticketNumber,
                    ':category_id' => $categoryId,
                    ':user_id' => $user['id'] ?? null,
                    ':reporter_name' => $reporterName,
                    ':reporter_nim' => $reporterNim,
                    ':reporter_email' => $reporterEmail,
                    ':reporter_phone' => $reporterPhone,
                    ':location' => $location,
                    ':description' => $description,
                    ':evidence_photo' => $evidencePath,
                    ':status' => 'diajukan',
                    ':priority' => $priority,
                    ':created_at' => $now,
                    ':updated_at' => $now,
                ]);

                flash_set('success', 'Laporan aduan fasilitas Anda berhasil dikirim ke Pengelola Sarpras!');
                redirect('?page=sukses&ticket=' . urlencode($ticketNumber));
            }
        }

        $categories = $pdo->query('SELECT * FROM categories ORDER BY id ASC')->fetchAll();
        render_view('lapor', compact('categories', 'errors', 'old', 'page'));
        break;

    // =========================================================================
    // 3. HALAMAN SUKSES TIKET
    // =========================================================================
    case 'sukses':
        $ticketNumber = trim($_GET['ticket'] ?? '');
        $stmt = $pdo->prepare(
            'SELECT cp.*, c.name AS category_name
             FROM complaints cp
             JOIN categories c ON c.id = cp.category_id
             WHERE cp.ticket_number = :t'
        );
        $stmt->execute([':t' => $ticketNumber]);
        $complaint = $stmt->fetch();

        if (!$complaint) {
            flash_set('error', 'Tiket tidak ditemukan.');
            redirect('?page=home');
        }

        render_view('sukses', compact('complaint', 'page'));
        break;

    // =========================================================================
    // 4. LACAK STATUS TIKET
    // =========================================================================
    case 'tracking':
        $searchTicket = trim($_GET['ticket_number'] ?? '');
        $ticket = null;
        $handlings = [];

        if ($searchTicket !== '') {
            $stmt = $pdo->prepare(
                'SELECT cp.*, c.name AS category_name
                 FROM complaints cp
                 JOIN categories c ON c.id = cp.category_id
                 WHERE LOWER(cp.ticket_number) = LOWER(:t)
                 LIMIT 1'
            );
            $stmt->execute([':t' => $searchTicket]);
            $ticket = $stmt->fetch();

            if ($ticket) {
                $hStmt = $pdo->prepare(
                    'SELECT ch.*, u.name AS handler_name
                     FROM complaint_handlings ch
                     LEFT JOIN users u ON u.id = ch.user_id
                     WHERE ch.complaint_id = :cid
                     ORDER BY ch.created_at DESC, ch.id DESC'
                );
                $hStmt->execute([':cid' => $ticket['id']]);
                $handlings = $hStmt->fetchAll();
            }
        }

        render_view('tracking', compact('searchTicket', 'ticket', 'handlings', 'page'));
        break;

    // =========================================================================
    // 5. LOGIN & LOGOUT
    // =========================================================================
    case 'login':
        if (is_admin()) {
            redirect('?page=admin');
        }

        $error = '';
        $emailVal = 'admin@kampus.ac.id';

        if ($method === 'POST') {
            $emailVal = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $emailVal]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                auth_login($user);
                if ($user['role'] === 'admin') {
                    flash_set('success', 'Selamat datang di Panel Pengelolaan Sarana Prasarana Kampus!');
                    redirect('?page=admin');
                }
                flash_set('success', 'Berhasil masuk ke akun Anda.');
                redirect('?page=home');
            } else {
                $error = 'Email atau kata sandi yang Anda masukkan tidak sesuai.';
            }
        }

        render_view('login', compact('error', 'emailVal', 'page'));
        break;

    case 'logout':
        auth_logout();
        flash_set('success', 'Anda telah berhasil keluar dari sistem.');
        redirect('?page=home');
        break;

    // =========================================================================
    // 6. PANEL ADMIN: DASHBOARD
    // =========================================================================
    case 'admin':
        require_admin();

        $stats = [
            'total' => (int) $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn(),
            'diajukan' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'diajukan'")->fetchColumn(),
            'diproses' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'diproses'")->fetchColumn(),
            'selesai' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'selesai'")->fetchColumn(),
        ];

        $categories = $pdo->query(
            'SELECT c.*, COUNT(cp.id) AS complaints_count
             FROM categories c
             LEFT JOIN complaints cp ON cp.category_id = c.id
             GROUP BY c.id
             ORDER BY c.id ASC'
        )->fetchAll();

        $recentComplaints = $pdo->query(
            'SELECT cp.*, c.name AS category_name
             FROM complaints cp
             JOIN categories c ON c.id = cp.category_id
             ORDER BY cp.created_at DESC, cp.id DESC
             LIMIT 10'
        )->fetchAll();

        $recentHandlings = $pdo->query(
            'SELECT ch.*, cp.ticket_number, u.name AS handler_name
             FROM complaint_handlings ch
             JOIN complaints cp ON cp.id = ch.complaint_id
             LEFT JOIN users u ON u.id = ch.user_id
             ORDER BY ch.created_at DESC, ch.id DESC
             LIMIT 5'
        )->fetchAll();

        render_view('admin_dashboard', compact('stats', 'categories', 'recentComplaints', 'recentHandlings', 'page'), 'layout_admin');
        break;

    // =========================================================================
    // 7. PANEL ADMIN: ANTREAN PENGADUAN
    // =========================================================================
    case 'admin_complaints':
        require_admin();

        if ($method === 'POST' && ($_POST['action'] ?? '') === 'delete') {
            $delId = (int) ($_POST['id'] ?? 0);
            if ($delId > 0) {
                $stmt = $pdo->prepare('DELETE FROM complaints WHERE id = :id');
                $stmt->execute([':id' => $delId]);
                flash_set('success', 'Data tiket pengaduan berhasil dihapus.');
            }
            redirect('?page=admin_complaints');
        }

        $search = trim($_GET['search'] ?? '');
        $statusFilter = trim($_GET['status'] ?? '');
        $catFilter = trim($_GET['category_id'] ?? '');

        $where = [];
        $params = [];

        if ($statusFilter !== '') {
            $where[] = 'cp.status = :status';
            $params[':status'] = $statusFilter;
        }
        if ($catFilter !== '') {
            $where[] = 'cp.category_id = :category_id';
            $params[':category_id'] = (int) $catFilter;
        }
        if ($search !== '') {
            $where[] = '(LOWER(cp.ticket_number) LIKE :q OR LOWER(cp.reporter_name) LIKE :q OR LOWER(cp.location) LIKE :q)';
            $params[':q'] = '%' . strtolower($search) . '%';
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = "SELECT cp.*, c.name AS category_name
                FROM complaints cp
                JOIN categories c ON c.id = cp.category_id
                {$whereSql}
                ORDER BY cp.created_at DESC, cp.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $complaints = $stmt->fetchAll();

        $categories = $pdo->query('SELECT * FROM categories ORDER BY id ASC')->fetchAll();

        render_view('admin_complaints', compact('complaints', 'categories', 'search', 'statusFilter', 'catFilter', 'page'), 'layout_admin');
        break;

    // =========================================================================
    // 8. PANEL ADMIN: DETAIL & PENANGANAN TIKET
    // =========================================================================
    case 'admin_complaint_show':
        require_admin();

        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $pdo->prepare(
            'SELECT cp.*, c.name AS category_name
             FROM complaints cp
             JOIN categories c ON c.id = cp.category_id
             WHERE cp.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $complaint = $stmt->fetch();

        if (!$complaint) {
            flash_set('error', 'Tiket pengaduan tidak ditemukan.');
            redirect('?page=admin_complaints');
        }

        if ($method === 'POST') {
            $newStatus = $_POST['status'] ?? $complaint['status'];
            $notes = trim($_POST['handling_notes'] ?? '');

            if (!in_array($newStatus, ['diajukan', 'diproses', 'selesai', 'ditolak'], true)) {
                flash_set('error', 'Status tidak valid.');
                redirect('?page=admin_complaint_show&id=' . $id);
            }
            if (mb_strlen($notes) < 5) {
                flash_set('error', 'Catatan penanganan minimal 5 karakter.');
                redirect('?page=admin_complaint_show&id=' . $id);
            }

            $actionPhotoPath = null;
            if (isset($_FILES['action_photo']) && ($_FILES['action_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                try {
                    $actionPhotoPath = upload_photo($_FILES['action_photo'], 'handlings');
                } catch (Throwable $ex) {
                    flash_set('error', $ex->getMessage());
                    redirect('?page=admin_complaint_show&id=' . $id);
                }
            }

            $user = current_user();
            $now = date('Y-m-d H:i:s');

            $pdo->beginTransaction();
            try {
                $ins = $pdo->prepare(
                    'INSERT INTO complaint_handlings
                     (complaint_id, user_id, previous_status, current_status, handling_notes, action_photo, created_at, updated_at)
                     VALUES
                     (:cid, :uid, :prev, :curr, :notes, :photo, :created_at, :updated_at)'
                );
                $ins->execute([
                    ':cid' => $complaint['id'],
                    ':uid' => $user['id'] ?? 1,
                    ':prev' => $complaint['status'],
                    ':curr' => $newStatus,
                    ':notes' => $notes,
                    ':photo' => $actionPhotoPath,
                    ':created_at' => $now,
                    ':updated_at' => $now,
                ]);

                $upd = $pdo->prepare('UPDATE complaints SET status = :status, updated_at = :updated_at WHERE id = :id');
                $upd->execute([
                    ':status' => $newStatus,
                    ':updated_at' => $now,
                    ':id' => $complaint['id'],
                ]);

                $pdo->commit();
                flash_set('success', 'Status tiket dan catatan penanganan berhasil diperbarui.');
            } catch (Throwable $ex) {
                $pdo->rollBack();
                flash_set('error', 'Gagal menyimpan penanganan: ' . $ex->getMessage());
            }

            redirect('?page=admin_complaint_show&id=' . $id);
        }

        $hStmt = $pdo->prepare(
            'SELECT ch.*, u.name AS handler_name
             FROM complaint_handlings ch
             LEFT JOIN users u ON u.id = ch.user_id
             WHERE ch.complaint_id = :cid
             ORDER BY ch.created_at DESC, ch.id DESC'
        );
        $hStmt->execute([':cid' => $id]);
        $handlings = $hStmt->fetchAll();

        render_view('admin_complaint_show', compact('complaint', 'handlings', 'page'), 'layout_admin');
        break;

    // =========================================================================
    // 9. PANEL ADMIN: KELOLA KATEGORI
    // =========================================================================
    case 'admin_categories':
        require_admin();

        if ($method === 'POST') {
            $action = $_POST['action'] ?? '';
            $now = date('Y-m-d H:i:s');

            if ($action === 'create') {
                $name = trim($_POST['name'] ?? '');
                $icon = trim($_POST['icon'] ?? 'bi-tag') ?: 'bi-tag';
                $desc = trim($_POST['description'] ?? '') ?: null;
                if ($name !== '') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO categories (name, slug, description, icon, created_at, updated_at)
                         VALUES (:name, :slug, :desc, :icon, :c, :u)'
                    );
                    $stmt->execute([
                        ':name' => $name,
                        ':slug' => slugify($name),
                        ':desc' => $desc,
                        ':icon' => $icon,
                        ':c' => $now,
                        ':u' => $now,
                    ]);
                    flash_set('success', 'Kategori fasilitas berhasil ditambahkan.');
                }
            } elseif ($action === 'update') {
                $cid = (int) ($_POST['id'] ?? 0);
                $name = trim($_POST['name'] ?? '');
                $icon = trim($_POST['icon'] ?? 'bi-tag') ?: 'bi-tag';
                $desc = trim($_POST['description'] ?? '') ?: null;
                if ($cid > 0 && $name !== '') {
                    $stmt = $pdo->prepare(
                        'UPDATE categories SET name = :name, slug = :slug, description = :desc, icon = :icon, updated_at = :u WHERE id = :id'
                    );
                    $stmt->execute([
                        ':name' => $name,
                        ':slug' => slugify($name),
                        ':desc' => $desc,
                        ':icon' => $icon,
                        ':u' => $now,
                        ':id' => $cid,
                    ]);
                    flash_set('success', 'Kategori fasilitas berhasil diperbarui.');
                }
            } elseif ($action === 'delete') {
                $cid = (int) ($_POST['id'] ?? 0);
                if ($cid > 0) {
                    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
                    $stmt->execute([':id' => $cid]);
                    flash_set('success', 'Kategori fasilitas berhasil dihapus.');
                }
            }
            redirect('?page=admin_categories');
        }

        $categories = $pdo->query(
            'SELECT c.*, COUNT(cp.id) AS complaints_count
             FROM categories c
             LEFT JOIN complaints cp ON cp.category_id = c.id
             GROUP BY c.id
             ORDER BY c.id ASC'
        )->fetchAll();

        render_view('admin_categories', compact('categories', 'page'), 'layout_admin');
        break;

    default:
        redirect('?page=home');
}
