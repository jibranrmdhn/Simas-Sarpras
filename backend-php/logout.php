<?php
/**
 * SIMAS - Logout halaman PHP.
 * Menghapus session server lalu kembali ke halaman login.
 */

require_once __DIR__ . '/session.php';

simas_logout();

header('Location: /login', true, 302);
exit;
