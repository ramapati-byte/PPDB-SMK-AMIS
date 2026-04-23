<?php
$isAdminPage = isset($isAdmin) && $isAdmin;
?>
<header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-6 sticky top-0 z-20 shadow-sm">
    <!-- Left -->
    <div class="flex items-center gap-4">
        <button id="menuBtn" class="lg:hidden text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100 transition-colors">
            <i class="fa-solid fa-bars text-lg"></i>
        </button>
        <div>
            <h1 class="font-bold text-gray-800 text-base leading-tight"><?= $pageTitle ?? 'Dashboard' ?></h1>
            <p class="text-xs text-gray-400 hidden sm:block">PPDB SMK IT Amal Islami 2025/2026</p>
        </div>
    </div>

    <!-- Right -->
    <div class="flex items-center gap-3">
        <span class="hidden sm:flex items-center gap-1.5 text-xs bg-green-50 text-green-700 font-medium px-3 py-1.5 rounded-full border border-green-200">
            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
            PPDB Dibuka
        </span>

        <div class="relative" x-data>
            <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="flex items-center gap-2.5 bg-gray-50 hover:bg-gray-100 rounded-xl px-3 py-2 transition-colors border border-gray-200">
                <div class="w-7 h-7 <?= $isAdminPage ? 'bg-amber-400 text-slate-900' : 'bg-blue-600 text-white' ?> rounded-full flex items-center justify-center text-xs font-bold">
                    <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
                </div>
                <span class="hidden sm:block text-sm font-medium text-gray-700 max-w-[100px] truncate"><?= sanitize($_SESSION['nama'] ?? '') ?></span>
                <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
            </button>
            <div class="hidden absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-50">
                <?php if (!$isAdminPage): ?>
                <a href="/ppdb/dashboard/profil.php" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fa-solid fa-user text-gray-400"></i> Profil Saya
                </a>
                <?php endif; ?>
                <a href="/ppdb/auth/logout.php" class="flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 border-t border-gray-100">
                    <i class="fa-solid fa-right-from-bracket text-red-400"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</header>
