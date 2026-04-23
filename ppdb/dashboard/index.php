<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireLogin();
if (isAdmin()) redirect('/ppdb/admin/index.php');

$db = getDB();
$userId = $_SESSION['user_id'];

// Ambil data pendaftaran user
$stmt = $db->prepare("SELECT * FROM pendaftaran WHERE user_id = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$pendaftaran = $stmt->get_result()->fetch_assoc();

// Ambil pengumuman terbaru
$pengumuman = $db->query("SELECT * FROM pengumuman WHERE status='published' ORDER BY created_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);

// Jadwal PPDB
$jadwal = $db->query("SELECT * FROM jadwal_ppdb WHERE is_active=1 ORDER BY tanggal_mulai")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<div class="flex-1 lg:ml-64 flex flex-col min-h-screen">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-700 rounded-2xl p-6 text-white mb-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <p class="text-blue-200 text-sm font-medium">Selamat datang,</p>
            <h2 class="text-2xl font-extrabold mt-1"><?= sanitize($_SESSION['nama']) ?> 👋</h2>
            <p class="text-blue-200 text-sm mt-2">PPDB SMK IT Amal Islami Tahun Ajaran 2025/2026</p>
        </div>
    </div>

    <!-- Status Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <?php
        $statusInfo = $pendaftaran ? getStatusBadge($pendaftaran['status']) : ['bg-gray-100 text-gray-600', 'Belum Daftar'];
        ?>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-gray-500">Status Pendaftaran</span>
                <span class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-file-circle-check text-blue-500"></i>
                </span>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold <?= $statusInfo[0] ?>">
                <?= $statusInfo[1] ?>
            </span>
            <?php if ($pendaftaran): ?>
            <p class="text-xs text-gray-400 mt-2">No: <?= sanitize($pendaftaran['no_pendaftaran']) ?></p>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-gray-500">Jurusan Pilihan</span>
                <span class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-book-open text-indigo-500"></i>
                </span>
            </div>
            <p class="text-lg font-bold text-gray-800"><?= $pendaftaran ? sanitize($pendaftaran['pilihan_jurusan']) : '-' ?></p>
            <p class="text-xs text-gray-400 mt-1">Pilihan jurusan Anda</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-gray-500">Tanggal Daftar</span>
                <span class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-calendar text-amber-500"></i>
                </span>
            </div>
            <p class="text-lg font-bold text-gray-800">
                <?= $pendaftaran ? date('d M Y', strtotime($pendaftaran['created_at'])) : '-' ?>
            </p>
            <p class="text-xs text-gray-400 mt-1">Waktu pendaftaran masuk</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Langkah Pendaftaran -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-blue-500"></i> Langkah Pendaftaran
            </h3>
            <div class="space-y-3">
                <?php
                $steps = [
                    ['Isi Formulir', 'Lengkapi data diri dan orang tua', (bool)$pendaftaran],
                    ['Tunggu Verifikasi', 'Admin akan memverifikasi pendaftaran', $pendaftaran && in_array($pendaftaran['status'],['review','accepted','rejected'])],
                    ['Pengumuman', 'Cek hasil seleksi', $pendaftaran && $pendaftaran['status'] === 'accepted'],
                ];
                foreach ($steps as $i => [$title, $desc, $done]): ?>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 <?= $done ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-400' ?> text-xs font-bold">
                        <?= $done ? '<i class="fa-solid fa-check text-xs"></i>' : ($i+1) ?>
                    </div>
                    <div>
                        <p class="text-sm font-semibold <?= $done ? 'text-gray-800' : 'text-gray-500' ?>"><?= $title ?></p>
                        <p class="text-xs text-gray-400"><?= $desc ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (!$pendaftaran): ?>
            <a href="/ppdb/dashboard/pendaftaran.php" class="mt-5 flex items-center justify-center gap-2 bg-blue-900 text-white text-sm font-bold py-2.5 rounded-xl hover:bg-blue-800 transition">
                <i class="fa-solid fa-pen-to-square"></i> Mulai Isi Formulir
            </a>
            <?php endif; ?>
        </div>

        <!-- Jadwal PPDB -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-indigo-500"></i> Jadwal PPDB
            </h3>
            <div class="space-y-3">
                <?php foreach ($jadwal as $j): 
                    $today = date('Y-m-d');
                    $isNow = $today >= $j['tanggal_mulai'] && $today <= $j['tanggal_selesai'];
                    $isPast = $today > $j['tanggal_selesai'];
                ?>
                <div class="flex items-center gap-3 p-3 rounded-xl <?= $isNow ? 'bg-blue-50 border border-blue-200' : ($isPast ? 'opacity-50' : 'bg-gray-50') ?>">
                    <div class="w-2 h-2 rounded-full <?= $isNow ? 'bg-blue-500 animate-pulse' : ($isPast ? 'bg-gray-300' : 'bg-gray-300') ?>"></div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800"><?= sanitize($j['nama_tahap']) ?></p>
                        <p class="text-xs text-gray-400"><?= formatTanggal($j['tanggal_mulai']) ?><?= $j['tanggal_mulai'] !== $j['tanggal_selesai'] ? ' – ' . formatTanggal($j['tanggal_selesai']) : '' ?></p>
                    </div>
                    <?php if ($isNow): ?><span class="text-xs text-blue-600 font-bold bg-blue-100 px-2 py-0.5 rounded-full">Sekarang</span><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Pengumuman -->
    <?php if ($pengumuman): ?>
    <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-bullhorn text-amber-500"></i> Pengumuman Terbaru
        </h3>
        <div class="space-y-3">
            <?php foreach ($pengumuman as $p): ?>
            <div class="flex gap-4 p-4 bg-amber-50 rounded-xl border border-amber-100">
                <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-megaphone text-amber-500"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800"><?= sanitize($p['judul']) ?></p>
                    <p class="text-xs text-gray-500 mt-0.5 line-clamp-2"><?= sanitize(substr($p['isi'], 0, 120)) ?>...</p>
                    <p class="text-xs text-gray-400 mt-1"><?= date('d M Y', strtotime($p['created_at'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>
</div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
