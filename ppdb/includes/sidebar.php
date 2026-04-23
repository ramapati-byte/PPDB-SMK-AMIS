<?php
$currentFile = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));
function isActive($file, $dir = '') {
    global $currentFile, $currentDir;
    if ($dir) return $currentFile === $file && $currentDir === $dir;
    return $currentFile === $file;
}
?>
<!-- Sidebar -->
<aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-blue-950 via-blue-900 to-indigo-900 flex flex-col z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 shadow-2xl">
    <!-- Logo -->
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo PPDB" class="w-10 h-10 rounded-xl object-cover shadow-md">
        <div>
            <p class="text-white font-bold text-sm leading-tight">PPDB Online</p>
            <p class="text-blue-200 text-xs">2025/2026</p>
        </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <p class="text-blue-300 text-xs font-semibold uppercase px-4 mb-2">Menu Utama</p>
        <a href="/ppdb/dashboard/index.php" class="sidebar-link text-blue-100 <?= isActive('index.php','dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-house-chimney w-5 text-center"></i> Dashboard
        </a>
        <a href="/ppdb/dashboard/pendaftaran.php" class="sidebar-link text-blue-100 <?= isActive('pendaftaran.php','dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-file-pen w-5 text-center"></i> Formulir Pendaftaran
        </a>
        <a href="/ppdb/dashboard/status.php" class="sidebar-link text-blue-100 <?= isActive('status.php','dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i> Status Pendaftaran
        </a>
        <a href="/ppdb/dashboard/pengumuman.php" class="sidebar-link text-blue-100 <?= isActive('pengumuman.php','dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-bullhorn w-5 text-center"></i> Pengumuman
        </a>

        <div class="border-t border-white/10 my-3"></div>
        <p class="text-blue-300 text-xs font-semibold uppercase px-4 mb-2">Akun</p>
        <a href="/ppdb/dashboard/profil.php" class="sidebar-link text-blue-100 <?= isActive('profil.php','dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-user-circle w-5 text-center"></i> Profil Saya
        </a>
        <a href="/ppdb/auth/logout.php" class="sidebar-link text-red-300 hover:bg-red-500/20 hover:text-red-200">
            <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Keluar
        </a>
    </nav>

    <!-- User Info -->
    <div class="px-4 py-4 border-t border-white/10">
        <div class="flex items-center gap-3 bg-white/10 rounded-xl px-3 py-2.5">
            <div class="w-9 h-9 bg-blue-300 rounded-full flex items-center justify-center font-bold text-blue-900 text-sm">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="overflow-hidden">
                <p class="text-white text-sm font-semibold truncate"><?= sanitize($_SESSION['nama'] ?? '') ?></p>
                <p class="text-blue-300 text-xs">Calon Siswa</p>
            </div>
        </div>
    </div>
</aside>

<!-- Overlay -->
<div id="overlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>
