<?php
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        set_flash('warning', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array(current_user()['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak. Halaman ini tidak tersedia untuk peran akunmu.');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid atau sesi formulir sudah kedaluwarsa. Silakan muat ulang halaman.');
    }
}

function status_badge(string $status): string
{
    $classes = [
        'Baru' => 'status-new',
        'Diproses' => 'status-progress',
        'Selesai' => 'status-done',
    ];
    $class = $classes[$status] ?? 'status-new';
    return '<span class="status-badge ' . $class . '">' . e($status) . '</span>';
}

function format_date(?string $date): string
{
    if (!$date) return '-';
    return date('d M Y, H:i', strtotime($date));
}

function make_complaint_number(PDO $pdo): string
{
    // Nomor pengaduan dibuat unik dan mudah dibaca.
    do {
        $number = 'LPS-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $check = $pdo->prepare('SELECT id FROM complaints WHERE nomor_pengaduan = ? LIMIT 1');
        $check->execute([$number]);
    } while ($check->fetch());
    return $number;
}

function active_nav(string $file): string
{
    return basename($_SERVER['PHP_SELF'] ?? '') === $file ? 'active' : '';
}
