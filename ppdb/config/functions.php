<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isStaff() {
    return isAdmin();
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /ppdb/auth/login.php');
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /ppdb/auth/login.php');
        exit();
    }
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function formatTanggal($tanggal) {
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $d = explode('-', $tanggal);
    return $d[2] . ' ' . $bulan[(int)$d[1]] . ' ' . $d[0];
}

function getStatusBadge($status) {
    $badges = [
        'pending'  => ['bg-amber-100 text-amber-800', 'Menunggu'],
        'review'   => ['bg-blue-100 text-blue-800', 'Direview'],
        'accepted' => ['bg-green-100 text-green-800', 'Diterima'],
        'rejected' => ['bg-red-100 text-red-800', 'Ditolak'],
    ];
    return $badges[$status] ?? ['bg-gray-100 text-gray-800', $status];
}
