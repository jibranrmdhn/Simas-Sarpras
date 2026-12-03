<?php
/**
 * Bootstrap halaman PHP: memulai session, melindungi halaman, dan
 * menyiapkan data pengguna untuk dirender oleh HTML.
 *
 * Setiap halaman wajib menentukan $simasPage sebelum meng-include file ini.
 */

require_once __DIR__ . '/../backend-php/session.php';

$simasPage = isset($simasPage) && is_string($simasPage) ? $simasPage : 'dashboard';

if ($simasPage === 'login') {
    simas_redirect_if_authenticated();
} else {
    simas_require_page_access($simasPage);
}

$simasUser = simas_current_user();
$simasUserJson = simas_user_json($simasUser);
