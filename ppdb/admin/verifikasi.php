<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();
$pending = $db->query("SELECT p.*, u.email FROM pendaftaran p LEFT JOIN users u ON p.user_id=u.id WHERE p.status='pending' ORDER BY p.created_at ASC")->fetch_all(MYSQLI_ASSOC);
$review  = $db->query("SELECT p.*, u.email FROM pendaftaran p LEFT JOIN users u ON p.user_id=u.id WHERE p.status='review' ORDER BY p.created_at ASC")->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Verifikasi Berkas';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6">

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Menunggu Verifikasi -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-amber-400 rounded-full animate-pulse"></span>
                <h3 class="font-bold text-gray-800">Menunggu Verifikasi</h3>
                <span class="ml-auto bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full"><?= count($pending) ?></span>
            </div>
            <div class="divide-y divide-gray-50 max-h-[600px] overflow-y-auto">
                <?php if (empty($pending)): ?>
                <p class="text-center text-gray-400 text-sm py-10">Tidak ada pendaftar yang menunggu.</p>
                <?php else: foreach ($pending as $p): ?>
                <div class="flex items-center gap-3 px-5 py-4 hover:bg-gray-50 transition">
                    <div class="w-9 h-9 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                        <?= strtoupper(substr($p['nama_lengkap'], 0, 1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate"><?= sanitize($p['nama_lengkap']) ?></p>
                        <p class="text-xs text-gray-400"><?= sanitize($p['no_pendaftaran']) ?> · <?= sanitize($p['pilihan_jurusan']) ?></p>
                    </div>
                    <a href="/ppdb/admin/detail_pendaftar.php?id=<?= $p['id'] ?>"
                       class="flex-shrink-0 text-xs bg-slate-800 text-white font-semibold px-3.5 py-1.5 rounded-lg hover:bg-slate-700 transition">
                        Review
                    </a>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <!-- Sedang Direview -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-blue-500 rounded-full"></span>
                <h3 class="font-bold text-gray-800">Sedang Direview</h3>
                <span class="ml-auto bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full"><?= count($review) ?></span>
            </div>
            <div class="divide-y divide-gray-50 max-h-[600px] overflow-y-auto">
                <?php if (empty($review)): ?>
                <p class="text-center text-gray-400 text-sm py-10">Tidak ada pendaftar yang sedang direview.</p>
                <?php else: foreach ($review as $p): ?>
                <div class="flex items-center gap-3 px-5 py-4 hover:bg-gray-50 transition">
                    <div class="w-9 h-9 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                        <?= strtoupper(substr($p['nama_lengkap'], 0, 1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate"><?= sanitize($p['nama_lengkap']) ?></p>
                        <p class="text-xs text-gray-400"><?= sanitize($p['no_pendaftaran']) ?> · <?= sanitize($p['pilihan_jurusan']) ?></p>
                    </div>
                    <a href="/ppdb/admin/detail_pendaftar.php?id=<?= $p['id'] ?>"
                       class="flex-shrink-0 text-xs bg-blue-600 text-white font-semibold px-3.5 py-1.5 rounded-lg hover:bg-blue-700 transition">
                        Proses
                    </a>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
