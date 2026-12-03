<?php
/**
 * SIMAS - Server-side session, page guard, dan helper autentikasi.
 *
 * Session ini dipakai oleh halaman PHP. API tetap mengembalikan JSON,
 * tetapi login API juga membuat session agar halaman bisa dilindungi
 * sebelum HTML dikirim ke browser.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

const SIMAS_SESSION_USER_KEY = 'simas_user';

function simas_is_cli_sapi(): bool
{
    // Express dan Five Server merender halaman lewat PHP CLI.
    // Pada mode tersebut proteksi penuh tetap dilakukan di client-side.
    return PHP_SAPI === 'cli';
}

function simas_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = strtolower((string)($_SERVER['HTTPS'] ?? ''));
    $secure = ($https !== '' && $https !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') === '443');

    if (session_name() === 'PHPSESSID') {
        session_name('SIMASSESSID');
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function simas_role_label(string $role): string
{
    switch (strtolower(trim($role))) {
        case 'admin':
            return 'Admin Sarpras';
        case 'petugas':
            return 'Petugas Sarpras';
        case 'pimpinan':
            return 'Pimpinan Institusi';
        case 'peminjam':
            return 'Peminjam';
        default:
            return 'Pengguna';
    }
}

function simas_normalize_user(array $user): array
{
    $role = strtolower(trim((string)($user['role'] ?? 'peminjam')));

    return [
        'id' => (int)($user['id'] ?? 0),
        'username' => (string)($user['username'] ?? ''),
        'nama' => (string)($user['nama'] ?? ''),
        'nip' => (string)($user['nip'] ?? ''),
        'email' => (string)($user['email'] ?? ''),
        'unit' => (string)($user['unit'] ?? ''),
        'account_type' => (string)($user['account_type'] ?? ''),
        'role' => $role,
        'roleLabel' => simas_role_label($role),
        'avatar' => (string)($user['avatar'] ?? ''),
        'status' => (string)($user['status'] ?? 'active'),
    ];
}

function simas_current_user(): ?array
{
    // Renderer Express/Five Server tidak membawa cookie session ke PHP CLI.
    // Biarkan halaman jatuh ke fallback localStorage di sisi browser.
    if (simas_is_cli_sapi()) {
        return null;
    }

    simas_session_start();
    $user = $_SESSION[SIMAS_SESSION_USER_KEY] ?? null;

    return is_array($user) ? $user : null;
}

function simas_set_session_user(array $user): void
{
    simas_session_start();

    if (!headers_sent()) {
        session_regenerate_id(true);
    }

    $_SESSION[SIMAS_SESSION_USER_KEY] = simas_normalize_user($user);
}

function simas_logout(): void
{
    simas_session_start();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?: '/',
            'domain' => $params['domain'] ?: '',
            'secure' => (bool)$params['secure'],
            'httponly' => (bool)$params['httponly'],
            'samesite' => 'Lax',
        ]);
    }

    session_destroy();
}

function simas_user_json(?array $user): string
{
    if ($user === null) {
        return 'null';
    }

    $json = json_encode($user, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

    return $json === false ? 'null' : $json;
}

/**
 * Permission halaman disamakan dengan js/rbac.js agar proteksi server
 * dan client memakai aturan yang konsisten.
 */
function simas_role_permissions(string $role): array
{
    $role = strtolower(trim($role));

    $permissions = [
        'admin' => ['*'],
        'petugas' => [
            'dashboard:view',
            'assets:view',
            'assets:create',
            'assets:edit',
            'loans:view',
            'loans:create',
            'loans:return',
            'loans:manage',
            'maintenance:view',
            'maintenance:manage',
            'maintenance:report',
            'reports:view',
            'reports:export',
            'categories:manage',
            'locations:manage',
            'mutasi:manage',
            'stock:manage',
        ],
        'pimpinan' => [
            'dashboard:view',
            'assets:view',
            'loans:view',
            'loans:approve',
            'maintenance:view',
            'reports:view',
            'reports:export',
        ],
        'peminjam' => [
            'dashboard:view',
            'assets:view',
            'loans:view',
            'loans:create',
            'loans:return',
            'loans:view_own',
            'loans:return_own',
            'maintenance:report',
        ],
    ];

    return $permissions[$role] ?? [];
}

function simas_page_requirements(string $page)
{
    $map = [
        'dashboard' => 'dashboard:view',
        'aset' => 'assets:view',
        'form' => 'assets:create',
        'peminjaman' => 'loans:view',
        'antrean' => 'loans:approve',
        'persetujuan' => 'loans:approve',
        'reservasi' => 'loans:view',
        'tiket' => ['maintenance:view', 'maintenance:report'],
        'gedung' => 'assets:view',
        'mutasi' => 'mutasi:manage',
        'stock' => 'stock:manage',
        'laporan' => 'reports:view',
        'pengguna' => 'users:manage',
        'kategori' => 'categories:manage',
        'pegawai' => 'employees:manage',
        'pengaturan' => 'settings:manage',
    ];

    return $map[$page] ?? null;
}

function simas_can_access_page(string $role, string $page): bool
{
    $required = simas_page_requirements($page);

    if ($required === null) {
        return true;
    }

    $permissions = simas_role_permissions($role);

    if (in_array('*', $permissions, true)) {
        return true;
    }

    foreach ((array)$required as $permission) {
        if (in_array($permission, $permissions, true)) {
            return true;
        }
    }

    return false;
}

function simas_redirect_if_authenticated(): void
{
    if (simas_is_cli_sapi()) {
        return;
    }

    if (simas_current_user() !== null) {
        header('Location: /dashboard', true, 302);
        exit;
    }
}

function simas_require_page_access(string $page): void
{
    if (simas_is_cli_sapi()) {
        return;
    }

    $user = simas_current_user();

    if ($user === null) {
        $target = '/login';
        header('Location: ' . $target, true, 302);
        exit;
    }

    if (simas_can_access_page((string)($user['role'] ?? ''), $page)) {
        return;
    }

    simas_render_forbidden_page($page, $user, simas_page_requirements($page));
}

function simas_render_forbidden_page(string $page, array $user, $required): void
{
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');

    $roleLabel = (string)($user['roleLabel'] ?? simas_role_label((string)($user['role'] ?? '')));
    $name = (string)($user['nama'] ?? $user['username'] ?? 'Pengguna');
    $requiredLabel = is_array($required) ? implode(' / ', $required) : (string)$required;

    echo '<!DOCTYPE html>';
    echo '<html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<meta name="robots" content="noindex">';
    echo '<title>403 - Akses Ditolak | SIMAS</title>';
    echo '<style>';
    echo 'body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f4f7fb;color:#0f172a;font-family:Arial,Helvetica,sans-serif;padding:24px;box-sizing:border-box}';
    echo '.card{max-width:560px;width:100%;background:#fff;border:1px solid #e2e8f0;border-radius:20px;padding:36px;text-align:center;box-shadow:0 20px 50px rgba(15,42,113,.08)}';
    echo '.code{display:inline-block;background:#ffe4e6;color:#be123c;font-size:11px;font-weight:800;letter-spacing:.08em;padding:6px 12px;border-radius:999px}';
    echo 'h1{font-size:26px;margin:18px 0 8px;color:#0f2a71}';
    echo 'p{font-size:14px;line-height:1.7;color:#475569;margin:0 auto 20px;max-width:430px}';
    echo '.meta{text-align:left;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin:22px 0;font-size:13px;color:#334155}';
    echo '.meta div{display:flex;justify-content:space-between;gap:16px;padding:5px 0}';
    echo '.meta strong{text-align:right;color:#0f2a71}';
    echo '.actions{display:flex;justify-content:center;gap:10px;flex-wrap:wrap}';
    echo 'a{display:inline-block;text-decoration:none;font-size:13px;font-weight:700;padding:11px 18px;border-radius:10px;transition:.2s}';
    echo '.primary{background:#0f2a71;color:#fff}.primary:hover{background:#0a1e54}';
    echo '.secondary{background:#f1f5f9;color:#475569;border:1px solid #e2e8f0}.secondary:hover{background:#e2e8f0}';
    echo '</style></head><body><div class="card">';
    echo '<span class="code">403 FORBIDDEN</span>';
    echo '<h1>Halaman Tidak Dapat Diakses</h1>';
    echo '<p>Halaman <strong>' . simas_e($page) . '</strong> memerlukan hak akses yang tidak dimiliki oleh akun Anda.</p>';
    echo '<div class="meta">';
    echo '<div><span>Pengguna</span><strong>' . simas_e($name) . '</strong></div>';
    echo '<div><span>Peran Aktif</span><strong>' . simas_e($roleLabel) . '</strong></div>';
    echo '<div><span>Permission Dibutuhkan</span><strong>' . simas_e($requiredLabel) . '</strong></div>';
    echo '</div>';
    echo '<div class="actions">';
    echo '<a class="primary" href="/dashboard">Kembali ke Dashboard</a>';
    echo '<a class="secondary" href="/logout">Keluar dari Sistem</a>';
    echo '</div></div></body></html>';
    exit;
}

/**
 * Autentikasi kredensial ke tabel users.
 *
 * @return array{success: bool, user?: array, message?: string, code?: string, status?: int}
 */
function simas_authenticate(string $username, string $password): array
{
    $username = trim($username);
    $password = trim($password);

    if ($username === '' || $password === '') {
        return [
            'success' => false,
            'message' => 'Username dan kata sandi wajib diisi.',
            'status' => 400,
        ];
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare("
        SELECT id, username, nama, nip, email, unit, account_type, role, status, rejection_reason, avatar, created_at
        FROM users
        WHERE (LOWER(username) = LOWER(?) OR nip = ? OR LOWER(email) = LOWER(?))
          AND password = ?
    ");
    $stmt->execute([$username, $username, $username, $password]);
    $user = $stmt->fetch();

    if (!$user) {
        return [
            'success' => false,
            'message' => 'Username/NIP atau kata sandi tidak cocok.',
            'status' => 401,
        ];
    }

    $accountStatus = strtolower((string)($user['status'] ?? 'active'));

    if ($accountStatus === 'pending') {
        return [
            'success' => false,
            'code' => 'ACCOUNT_PENDING',
            'message' => 'Akun Anda sedang menunggu persetujuan (ACC) dari Admin Sarpras. Silakan tunggu konfirmasi Administrator.',
            'status' => 403,
        ];
    }

    if ($accountStatus === 'rejected') {
        $reasonText = !empty($user['rejection_reason']) ? " Alasan: {$user['rejection_reason']}" : '';
        return [
            'success' => false,
            'code' => 'ACCOUNT_REJECTED',
            'message' => "Pendaftaran akun Anda ditolak oleh Admin Sarpras.{$reasonText}",
            'status' => 403,
        ];
    }

    logActivity($pdo, $user['nama'], 'Login', "Pengguna login sebagai {$user['role']}");

    return [
        'success' => true,
        'user' => $user,
    ];
}

function simas_e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
