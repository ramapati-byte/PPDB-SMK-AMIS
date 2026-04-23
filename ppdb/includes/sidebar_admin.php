<?php
$currentFile = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));
function isActive($file, $dir = '') {
    global $currentFile, $currentDir;
    if ($dir) return $currentFile === $file && $currentDir === $dir;
    return $currentFile === $file;
}
?>
<aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-blue-950 via-blue-900 to-indigo-900 flex flex-col z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 shadow-2xl">
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo Admin PPDB" class="w-10 h-10 rounded-xl object-cover shadow-md">
        <div>
            <p class="text-white font-bold text-sm">Admin PPDB</p>
            <p class="text-blue-200 text-xs">Panel Administrasi</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <p class="text-blue-300 text-xs font-semibold uppercase px-4 mb-2">Manajemen</p>
        <a href="/ppdb/admin/index.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('index.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg hover:bg-amber-400' : '' ?>">
            <i class="fa-solid fa-gauge w-5 text-center"></i> Dashboard Admin
        </a>
        <a href="/ppdb/admin/pendaftar.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('pendaftar.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-users w-5 text-center"></i> Data Pendaftar
        </a>
        <a href="/ppdb/admin/tambah_pendaftar.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('tambah_pendaftar.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-user-plus w-5 text-center"></i> Tambah Pendaftar
        </a>
        <a href="/ppdb/admin/verifikasi.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('verifikasi.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-user-check w-5 text-center"></i> Verifikasi Berkas
        </a>
        <a href="/ppdb/admin/pengumuman.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('pengumuman.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-bullhorn w-5 text-center"></i> Pengumuman
        </a>
        <a href="/ppdb/admin/jurusan.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('jurusan.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-sitemap w-5 text-center"></i> Kelola Jurusan
        </a>
        <a href="/ppdb/admin/jadwal.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('jadwal.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-calendar-days w-5 text-center"></i> Jadwal PPDB
        </a>
        <a href="/ppdb/admin/laporan.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('laporan.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-chart-bar w-5 text-center"></i> Laporan
        </a>

        <div class="border-t border-white/10 my-3"></div>
        <p class="text-blue-300 text-xs font-semibold uppercase px-4 mb-2">Pengaturan</p>
        <a href="/ppdb/admin/users.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all <?= isActive('users.php','admin') ? 'bg-amber-400 !text-blue-950 shadow-lg' : '' ?>">
            <i class="fa-solid fa-users-gear w-5 text-center"></i> Kelola User
        </a>
        <a href="/ppdb/auth/logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-red-300 hover:bg-red-500/20 hover:text-red-200 transition-all">
            <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Keluar
        </a>
    </nav>

    <div class="px-4 py-4 border-t border-white/10">
        <div class="flex items-center gap-3 bg-white/10 rounded-xl px-3 py-2.5">
            <div class="w-9 h-9 bg-amber-400 rounded-full flex items-center justify-center font-bold text-blue-950 text-sm">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="overflow-hidden">
                <p class="text-white text-sm font-semibold truncate"><?= sanitize($_SESSION['nama'] ?? '') ?></p>
                <p class="text-blue-200 text-xs">Administrator</p>
            </div>
        </div>
    </div>
</aside>
<div id="overlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>
