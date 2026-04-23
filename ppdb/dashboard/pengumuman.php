<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireLogin();
if (isAdmin()) redirect('/ppdb/admin/index.php');

$db = getDB();
$list = $db->query("SELECT * FROM pengumuman WHERE status='published' ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Pengumuman';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6 max-w-3xl mx-auto w-full">
    <?php if (empty($list)): ?>
    <div class="text-center py-16 text-gray-400">
        <i class="fa-solid fa-bullhorn text-5xl mb-4 text-gray-200"></i>
        <p class="text-lg font-semibold">Belum ada pengumuman</p>
    </div>
    <?php else: foreach ($list as $ann): ?>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-4">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-megaphone text-amber-500"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-gray-800 text-base mb-1"><?= sanitize($ann['judul']) ?></h3>
                <p class="text-xs text-gray-400 mb-3"><?= date('d M Y H:i', strtotime($ann['created_at'])) ?></p>
                <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"><?= nl2br(sanitize($ann['isi'])) ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; endif; ?>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
