<?php
// ============================================================
// Helper Functions
// ============================================================

/**
 * Generate UUID v4
 */
function uuid4(): string {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

/**
 * Format timestamp to Indonesian date
 */
function formatDate(string|null $date, string $format = 'd M Y'): string {
    if (!$date) return '-';
    $months = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];
    $ts = strtotime($date);
    if ($format === 'd M Y') {
        return date('d', $ts) . ' ' . $months[date('m', $ts)] . ' ' . date('Y', $ts);
    }
    if ($format === 'd M Y H:i') {
        return date('d', $ts) . ' ' . $months[date('m', $ts)] . ' ' . date('Y H:i', $ts);
    }
    return date($format, $ts);
}

/**
 * Format to Indonesian Rupiah
 */
function formatRupiah(float|int|null $amount): string {
    if ($amount === null) return '-';
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format file size to human-readable
 */
function formatFileSize(int $bytes): string {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
    return round($bytes / 1048576, 1) . ' MB';
}

/**
 * Sanitize output for HTML
 */
function e(string|null $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to URL
 */
function redirect(string $url): void {
    header('Location: ' . BASE_URL . $url);
    exit;
}

/**
 * Set flash message
 */
function flash(string $type, string $message): void {
    if (!isset($_SESSION)) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash(): ?array {
    if (!isset($_SESSION)) session_start();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool {
    if (!isset($_SESSION)) session_start();
    return isset($_SESSION['user_id']);
}

/**
 * Get current user from session
 */
function currentUser(): ?array {
    if (!isset($_SESSION)) session_start();
    if (isset($_SESSION['user_id'])) {
        return [
            'id'     => $_SESSION['user_id'],
            'name'   => $_SESSION['user_name'],
            'email'  => $_SESSION['user_email'],
            'role'   => $_SESSION['user_role'],
            'status' => $_SESSION['user_status'],
        ];
    }
    return null;
}

/**
 * Require authentication
 */
function requireAuth(string ...$roles): void {
    if (!isLoggedIn()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('/auth/login');
    }
    if (!empty($roles) && !in_array($_SESSION['user_role'], $roles)) {
        http_response_code(403);
        require __DIR__ . '/../views/errors/403.php';
        exit;
    }
}

/**
 * Get base URL for assets
 */
function asset(string $path): string {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Upload a file
 * Returns the URL path on success, throws Exception on failure
 */
function uploadFile(array $file, string $subdir = ''): string {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal. Kode error: ' . $file['error']);
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new RuntimeException('Ukuran file melebihi batas maksimum 5MB.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_TYPES)) {
        throw new RuntimeException('Tipe file tidak diizinkan. Gunakan: ' . implode(', ', ALLOWED_TYPES));
    }
    $dir = UPLOAD_DIR . ($subdir ? rtrim($subdir, '/') . '/' : '');
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $filename = uuid4() . '.' . $ext;
    $dest = $dir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Gagal menyimpan file. Coba lagi.');
    }
    return UPLOAD_URL . ($subdir ? rtrim($subdir, '/') . '/' : '') . $filename;
}

/**
 * Paginate results
 */
function paginate(int $total, int $page, int $perPage = PER_PAGE): array {
    $totalPages = max(1, ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $page,
        'total_pages' => $totalPages,
        'offset'      => ($page - 1) * $perPage,
        'has_prev'    => $page > 1,
        'has_next'    => $page < $totalPages,
    ];
}

/**
 * Truncate text
 */
function truncate(string|null $text, int $length = 100): string {
    if (!$text) return '-';
    return strlen($text) > $length ? substr($text, 0, $length) . '…' : $text;
}

/**
 * Status badge config
 */
function statusBadge(string $status): array {
    $configs = [
        // General
        'PENDING'          => ['color' => 'yellow', 'label' => 'Menunggu'],
        'APPROVED'         => ['color' => 'green',  'label' => 'Disetujui'],
        'REJECTED'         => ['color' => 'red',    'label' => 'Ditolak'],
        'CANCELLED'        => ['color' => 'gray',   'label' => 'Dibatalkan'],
        'ACTIVE'           => ['color' => 'green',  'label' => 'Aktif'],
        'INACTIVE'         => ['color' => 'gray',   'label' => 'Nonaktif'],
        'SUSPENDED'        => ['color' => 'red',    'label' => 'Dibekukan'],
        // Events
        'DRAFT'            => ['color' => 'gray',   'label' => 'Draft'],
        'PENDING_APPROVAL' => ['color' => 'yellow', 'label' => 'Menunggu Persetujuan'],
        'ONGOING'          => ['color' => 'blue',   'label' => 'Berlangsung'],
        'COMPLETED'        => ['color' => 'indigo', 'label' => 'Selesai'],
        // Attendance
        'PRESENT'          => ['color' => 'green',  'label' => 'Hadir'],
        'ABSENT'           => ['color' => 'red',    'label' => 'Tidak Hadir'],
        'LATE'             => ['color' => 'yellow', 'label' => 'Terlambat'],
        'EXCUSED'          => ['color' => 'blue',   'label' => 'Izin'],
        // Documents
        'VERIFIED'         => ['color' => 'green',  'label' => 'Terverifikasi'],
        // Slots
        'CONFIRMED'        => ['color' => 'green',  'label' => 'Dikonfirmasi'],
        // Booking
        'BOOKED'           => ['color' => 'blue',   'label' => 'Sudah Dipesan'],
    ];
    return $configs[$status] ?? ['color' => 'gray', 'label' => $status];
}

/**
 * Create a notification
 */
function createNotification(string $userId, string $title, string $message, string $type = 'INFO', ?string $module = null, ?string $relatedId = null, ?string $actionUrl = null): void {
    require_once __DIR__ . '/database.php';
    Database::query(
        "INSERT INTO notifications (id, user_id, title, message, type, related_module, related_id, action_url)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [uuid4(), $userId, $title, $message, $type, $module, $relatedId, $actionUrl]
    );
}

/**
 * Log activity
 */
function logActivity(string $userId, string $action, string $module, ?string $targetId = null, ?string $description = null, mixed $oldData = null, mixed $newData = null): void {
    require_once __DIR__ . '/database.php';
    Database::query(
        "INSERT INTO activity_logs (user_id, action, module, target_id, description, old_data, new_data, ip_address, user_agent)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [
            $userId, $action, $module, $targetId, $description,
            $oldData ? json_encode($oldData) : null,
            $newData ? json_encode($newData) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]
    );
}

/**
 * Get app setting
 */
function setting(string $key, string $default = ''): string {
    static $cache = [];
    if (!isset($cache[$key])) {
        require_once __DIR__ . '/database.php';
        $row = Database::fetch("SELECT value FROM settings WHERE `key` = ?", [$key]);
        $cache[$key] = $row ? $row['value'] : $default;
    }
    return $cache[$key];
}

/**
 * Generate time-ago string
 */
function timeAgo(string|null $date): string {
    if (!$date) return '-';
    $diff = time() - strtotime($date);
    if ($diff < 60)    return $diff . ' detik lalu';
    if ($diff < 3600)  return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
    if ($diff < 2592000) return floor($diff / 86400) . ' hari lalu';
    return formatDate($date);
}

/**
 * CSRF token generation & validation
 */
function csrfToken(): string {
    if (!isset($_SESSION)) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    if (!isset($_SESSION)) session_start();
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('CSRF token tidak valid.');
    }
}

/**
 * JSON Response helper
 */
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
