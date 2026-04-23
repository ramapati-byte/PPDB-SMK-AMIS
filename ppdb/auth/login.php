<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? '/ppdb/admin/index.php' : '/ppdb/dashboard/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];
            $dest = match($user['role']) {
                'admin'     => '/ppdb/admin/index.php',
                default     => '/ppdb/index.php',
            };
            setFlash('success', 'Selamat datang, ' . $user['nama'] . '!');
            redirect($dest);
        } else {
            $error = 'Email atau password salah. Silakan coba lagi.';
        }
    }
}
$pageTitle = 'Masuk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PPDB SMK IT Amal Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-900 flex items-center justify-center p-4">

    <!-- Background pattern -->
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>

    <div class="w-full max-w-4xl grid lg:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden relative">
        <!-- Left Panel -->
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-900 to-indigo-800 p-10 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>

            <div class="relative">
                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fa-solid fa-graduation-cap text-blue-900 text-2xl"></i>
                </div>
                <h2 class="text-3xl font-extrabold leading-tight mb-3">PPDB Online<br>2025/2026</h2>
                <p class="text-blue-200 text-sm leading-relaxed">Penerimaan Peserta Didik Baru SMK IT Amal Islami. Daftar sekarang dan raih masa depan cerah bersama kami.</p>
            </div>

            <div class="relative space-y-4">
                <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3">
                    <div class="w-8 h-8 bg-blue-400/30 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-calendar-check text-blue-200 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-white text-sm font-semibold">Pendaftaran Dibuka</p>
                        <p class="text-blue-300 text-xs">1 Juni – 30 Juni 2025</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3">
                    <div class="w-8 h-8 bg-green-400/30 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-laptop text-green-200 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-white text-sm font-semibold">Pendaftaran Online</p>
                        <p class="text-blue-300 text-xs">Daftar dari mana saja & kapan saja</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3">
                    <div class="w-8 h-8 bg-amber-400/30 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-users text-amber-200 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-white text-sm font-semibold">4 Pilihan Jurusan</p>
                        <p class="text-blue-300 text-xs">IPA, IPS, Bahasa, TKJ</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="p-8 lg:p-10 flex flex-col justify-center">
            <div class="lg:hidden mb-6 text-center">
                <div class="w-12 h-12 bg-blue-900 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-graduation-cap text-white text-2xl"></i>
                </div>
                <h1 class="font-extrabold text-xl text-gray-900">PPDB SMK IT Amal Islami</h1>
            </div>

            <h2 class="text-2xl font-extrabold text-gray-900 mb-1">Masuk ke Akun</h2>
            <p class="text-gray-500 text-sm mb-7">Belum punya akun? <a href="/ppdb/auth/register.php" class="text-blue-600 font-semibold hover:underline">Daftar sekarang</a></p>

            <?php if ($error): ?>
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <?= sanitize($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-regular fa-envelope"></i></span>
                        <input type="email" name="email" required placeholder="contoh@email.com"
                            value="<?= sanitize($_POST['email'] ?? '') ?>"
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-gray-50 hover:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="passInput" required placeholder="Masukkan password"
                            class="w-full pl-10 pr-11 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-gray-50 hover:bg-white">
                        <button type="button" onclick="togglePass()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="passIcon" class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition-all text-sm shadow-lg hover:shadow-blue-900/30 mt-2">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-6">
                Butuh bantuan? <a href="mailto:ppdb@nusantara.sch.id" class="text-blue-600 hover:underline">Hubungi kami</a>
            </p>
        </div>
    </div>

    <script>
    function togglePass() {
        const i = document.getElementById('passInput');
        const ic = document.getElementById('passIcon');
        if (i.type === 'password') { i.type = 'text'; ic.className = 'fa-regular fa-eye-slash'; }
        else { i.type = 'password'; ic.className = 'fa-regular fa-eye'; }
    }
    </script>
</body>
</html>
