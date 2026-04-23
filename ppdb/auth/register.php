<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (isLoggedIn()) redirect('/ppdb/dashboard/index.php');

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = sanitize($_POST['nama'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $no_hp    = sanitize($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$nama || !$email || !$password || !$confirm) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $db   = getDB();
        $chk  = $db->prepare("SELECT id FROM users WHERE email = ?");
        $chk->bind_param("s", $email); $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'Email sudah terdaftar. Gunakan email lain atau masuk.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $db->prepare("INSERT INTO users (nama, email, password, role, no_hp) VALUES (?, ?, ?, 'siswa', ?)");
            $ins->bind_param("ssss", $nama, $email, $hash, $no_hp);
            if ($ins->execute()) {
                setFlash('success', 'Akun berhasil dibuat! Silakan masuk.');
                redirect('/ppdb/auth/login.php');
            } else {
                $error = 'Gagal membuat akun. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | PPDB SMK IT Amal Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-900 flex items-center justify-center p-4">
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>

<div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden relative p-8 lg:p-10">
    <div class="text-center mb-7">
        <div class="w-12 h-12 bg-blue-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fa-solid fa-user-plus text-white text-xl"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Buat Akun Baru</h2>
        <p class="text-gray-500 text-sm mt-1">Sudah punya akun? <a href="/ppdb/auth/login.php" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a></p>
    </div>

    <?php if ($error): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="nama" required placeholder="Nama sesuai ijazah"
                    value="<?= sanitize($_POST['nama'] ?? '') ?>"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" required placeholder="email@contoh.com"
                    value="<?= sanitize($_POST['email'] ?? '') ?>"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. Handphone</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-phone"></i></span>
                <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                    value="<?= sanitize($_POST['no_hp'] ?? '') ?>"
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" id="p1" required placeholder="Minimal 8 karakter"
                    class="w-full pl-10 pr-11 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
                <button type="button" onclick="togglePass('p1','i1')" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="i1" class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="confirm_password" id="p2" required placeholder="Ulangi password"
                    class="w-full pl-10 pr-11 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
                <button type="button" onclick="togglePass('p2','i2')" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="i2" class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="flex items-start gap-2 pt-1">
            <input type="checkbox" required id="agree" class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded">
            <label for="agree" class="text-xs text-gray-500">Saya menyetujui <a href="#" class="text-blue-600 hover:underline">syarat dan ketentuan</a> PPDB Online ini.</label>
        </div>

        <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition-all text-sm shadow-lg mt-2">
            <i class="fa-solid fa-user-plus mr-2"></i> Buat Akun
        </button>
    </form>
</div>

<script>
function togglePass(id, iconId) {
    const i = document.getElementById(id), ic = document.getElementById(iconId);
    if (i.type === 'password') { i.type = 'text'; ic.className = 'fa-regular fa-eye-slash'; }
    else { i.type = 'password'; ic.className = 'fa-regular fa-eye'; }
}
</script>
</body>
</html>
