<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$db = getDB();
$id = intval($_GET['id'] ?? 0);

if (!$id) {
    redirect('/ppdb/index.php');
}

$stmt = $db->prepare("SELECT * FROM pengumuman WHERE id = ? AND status = 'published' LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$ann = $stmt->get_result()->fetch_assoc();

if (!$ann) {
    redirect('/ppdb/index.php');
}

// Pengumuman lain untuk sidebar/navigasi
$others = $db->prepare("SELECT id, judul, created_at FROM pengumuman WHERE status='published' AND id != ? ORDER BY created_at DESC LIMIT 5");
$others->bind_param("i", $id);
$others->execute();
$otherList = $others->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($ann['judul']) ?> | PPDB SMK IT Amal Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .prose p   { margin-bottom: 1rem; line-height: 1.75; }
        .prose li  { margin-bottom: 0.4rem; }
        .prose ol,
        .prose ul  { padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose ol  { list-style-type: decimal; }
        .prose ul  { list-style-type: disc; }
    </style>
</head>
<body class="bg-gray-50 antialiased">

<!-- Header -->
<header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
    <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/ppdb/index.php" class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-900 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-graduation-cap text-white"></i>
            </div>
            <div>
                <p class="font-extrabold text-blue-900 text-sm leading-tight">SMK IT Amal Islami</p>
                <p class="text-gray-400 text-xs">PPDB Online 2025/2026</p>
            </div>
        </a>
        <div class="flex items-center gap-3">
            <a href="/ppdb/cek-status.php" class="text-sm font-semibold text-gray-500 hover:text-blue-900 transition hidden sm:block">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i>Cek Status
            </a>
            <a href="/ppdb/daftar.php" class="bg-blue-900 text-white text-sm font-bold px-5 py-2 rounded-xl hover:bg-blue-800 transition shadow-sm">
                <i class="fa-solid fa-user-plus mr-1.5"></i>Daftar
            </a>
        </div>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-gray-400 mb-6">
        <a href="/ppdb/index.php" class="hover:text-blue-700 transition">Beranda</a>
        <i class="fa-solid fa-chevron-right text-gray-300 text-[10px]"></i>
        <a href="/ppdb/cek-status.php" class="hover:text-blue-700 transition">Pengumuman</a>
        <i class="fa-solid fa-chevron-right text-gray-300 text-[10px]"></i>
        <span class="text-gray-500 truncate max-w-[200px]"><?= sanitize($ann['judul']) ?></span>
    </nav>

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- ── Artikel utama ── -->
        <article class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <!-- Header artikel -->
                <div class="bg-gradient-to-r from-blue-900 to-indigo-700 px-6 py-8">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full border border-white/30">
                            <i class="fa-solid fa-bullhorn mr-1.5"></i>Pengumuman Resmi
                        </span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                        <?= sanitize($ann['judul']) ?>
                    </h1>
                    <p class="text-blue-200 text-sm mt-3">
                        <i class="fa-regular fa-calendar mr-1.5"></i>
                        <?= date('d F Y', strtotime($ann['created_at'])) ?> &nbsp;·&nbsp;
                        <i class="fa-regular fa-clock mr-1.5"></i>
                        <?= date('H:i', strtotime($ann['created_at'])) ?> WIB
                    </p>
                </div>

                <!-- Isi pengumuman -->
                <div class="px-6 py-7">
                    <div class="prose text-gray-700 text-sm leading-relaxed whitespace-pre-line">
                        <?= nl2br(sanitize($ann['isi'])) ?>
                    </div>
                </div>

                <!-- Footer artikel -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <a href="/ppdb/cek-status.php"
                       class="flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-blue-900 transition">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <button onclick="window.print()"
                            class="flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-gray-700 transition">
                        <i class="fa-solid fa-print"></i> Cetak
                    </button>
                </div>
            </div>
        </article>

        <!-- ── Sidebar: pengumuman lain ── -->
        <aside class="space-y-4">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-list text-blue-500"></i> Pengumuman Lainnya
                    </h3>
                </div>

                <?php if (empty($otherList)): ?>
                <div class="px-5 py-6 text-center text-gray-400 text-sm">
                    Tidak ada pengumuman lain.
                </div>
                <?php else: ?>
                <div class="divide-y divide-gray-50">
                    <?php foreach ($otherList as $o): ?>
                    <a href="/ppdb/pengumuman-detail.php?id=<?= $o['id'] ?>"
                       class="flex items-start gap-3 px-5 py-4 hover:bg-blue-50 transition group">
                        <div class="w-8 h-8 bg-amber-100 text-amber-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5 group-hover:bg-amber-200 transition">
                            <i class="fa-solid fa-megaphone text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-700 group-hover:text-blue-900 transition leading-snug line-clamp-2">
                                <?= sanitize($o['judul']) ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                <?= date('d M Y', strtotime($o['created_at'])) ?>
                            </p>
                        </div>
                        <i class="fa-solid fa-chevron-right text-gray-300 text-xs mt-1 flex-shrink-0 group-hover:text-blue-400 transition"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- CTA Daftar -->
            <div class="bg-gradient-to-br from-blue-900 to-indigo-700 rounded-2xl p-5 text-white">
                <i class="fa-solid fa-graduation-cap text-2xl text-blue-300 mb-3 block"></i>
                <p class="font-bold text-sm mb-1">Belum Mendaftar?</p>
                <p class="text-blue-200 text-xs mb-4 leading-relaxed">
                    Pendaftaran PPDB 2025/2026 masih dibuka. Isi formulir sekarang!
                </p>
                <a href="/ppdb/daftar.php"
                   class="flex items-center justify-center gap-2 bg-white text-blue-900 font-bold text-xs py-2.5 rounded-xl hover:bg-blue-50 transition">
                    <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
                </a>
            </div>

        </aside>
    </div>

</main>

<footer class="bg-gray-900 text-gray-400 py-12 text-sm mt-10">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo SMK IT Amal Islami" class="w-10 h-10 rounded-xl object-cover">
                    <div>
                        <p class="font-extrabold text-white text-base leading-tight">SMK IT Amal Islami</p>
                        <p class="text-gray-500 text-xs">PPDB Online 2025/2026</p>
                    </div>
                </div>
                <p class="text-gray-500 leading-relaxed text-sm">Daftarkan dirimu secara online, mudah, cepat, dan transparan bersama SMK IT Amal Islami.</p>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Alamat Sekolah</h4>
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-location-dot text-blue-400 mt-1 flex-shrink-0"></i>
                    <p class="leading-relaxed">Jl. Sindangsari Rt 01/05<br>Kel. Sindangsari, Kec. Lembursitu<br>Kota Sukabumi</p>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Hubungi Kami</h4>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-blue-400 flex-shrink-0"></i>
                        <a href="mailto:smkit.amalislami@gmail.com" class="hover:text-white transition">smkit.amalislami@gmail.com</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-brands fa-whatsapp text-green-400 flex-shrink-0"></i>
                        <a href="https://wa.me/6285817337572" target="_blank" class="hover:text-white transition">0858-1733-7572</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-6 text-center text-gray-500">
            <p>&copy; <?= date('Y') ?> SMK IT Amal Islami — PPDB Online Tahun Ajaran 2025/2026</p>
        </div>
    </div>
</footer>

</body>
</html>
