<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireLogin();
if (isAdmin()) redirect('/ppdb/admin/index.php');

$db = getDB();
$stmt = $db->prepare("SELECT p.*, j.nama as nama_jurusan FROM pendaftaran p LEFT JOIN jurusan j ON p.pilihan_jurusan = j.kode WHERE p.user_id = ? LIMIT 1");
$stmt->bind_param("i", $_SESSION['user_id']); $stmt->execute();
$pendaftaran = $stmt->get_result()->fetch_assoc();

$pageTitle = 'Status Pendaftaran';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6 max-w-3xl mx-auto w-full">
<?php if (!$pendaftaran): ?>
<div class="text-center py-20">
    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fa-solid fa-file-pen text-blue-400 text-4xl"></i>
    </div>
    <h2 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Pendaftaran</h2>
    <p class="text-gray-500 mb-6">Anda belum mengisi formulir pendaftaran.</p>
    <a href="/ppdb/dashboard/pendaftaran.php" class="inline-flex items-center gap-2 bg-blue-900 text-white font-bold py-2.5 px-6 rounded-xl hover:bg-blue-800 transition">
        <i class="fa-solid fa-pen-to-square"></i> Isi Formulir Sekarang
    </a>
</div>
<?php else:
    [$badgeClass, $badgeText] = getStatusBadge($pendaftaran['status']);
    $statusSteps = ['pending' => 1, 'review' => 2, 'accepted' => 3, 'rejected' => 3];
    $currentStep = $statusSteps[$pendaftaran['status']] ?? 1;
?>

<!-- Status Header -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-gray-500 font-medium">No. Pendaftaran</p>
            <p class="text-2xl font-extrabold text-gray-800 tracking-wide"><?= sanitize($pendaftaran['no_pendaftaran']) ?></p>
            <p class="text-xs text-gray-400 mt-1">Didaftarkan: <?= formatTanggal(date('Y-m-d', strtotime($pendaftaran['created_at']))) ?></p>
        </div>
        <div class="text-right">
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold <?= $badgeClass ?>">
                <?= $badgeText ?>
            </span>
        </div>
    </div>

    <!-- Progress Timeline -->
    <div class="mt-6 relative">
        <div class="absolute top-4 left-0 right-0 h-0.5 bg-gray-200 mx-8 z-0"></div>
        <div class="flex justify-between relative z-10">
            <?php
            $steps = [
                [1, 'Diterima', 'fa-inbox', 'Formulir masuk'],
                [2, 'Direview', 'fa-magnifying-glass', 'Sedang diverifikasi'],
                [3, ($pendaftaran['status']==='rejected' ? 'Ditolak' : 'Diterima'), ($pendaftaran['status']==='rejected' ? 'fa-times-circle' : 'fa-check-circle'), 'Hasil seleksi'],
            ];
            foreach ($steps as [$n, $label, $icon, $sub]):
                $done = $currentStep >= $n;
                $isCurrent = $currentStep == $n;
                $isRejected = $n == 3 && $pendaftaran['status'] === 'rejected';
            ?>
            <div class="flex flex-col items-center flex-1">
                <div class="w-9 h-9 rounded-full flex items-center justify-center border-2 text-sm
                    <?= $done ? ($isRejected ? 'bg-red-500 border-red-500 text-white' : 'bg-blue-900 border-blue-900 text-white') : 'bg-white border-gray-300 text-gray-400' ?>
                    <?= $isCurrent && !$done ? 'animate-pulse' : '' ?>">
                    <i class="fa-solid <?= $icon ?> text-xs"></i>
                </div>
                <p class="text-xs font-semibold mt-2 <?= $done ? ($isRejected ? 'text-red-600' : 'text-blue-900') : 'text-gray-400' ?>"><?= $label ?></p>
                <p class="text-xs text-gray-400 hidden sm:block"><?= $sub ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Catatan Admin -->
<?php if ($pendaftaran['catatan_admin']): ?>
<div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mb-6">
    <h4 class="text-sm font-bold text-amber-800 flex items-center gap-2 mb-2">
        <i class="fa-solid fa-comment-dots"></i> Catatan dari Admin
    </h4>
    <p class="text-sm text-amber-700"><?= nl2br(sanitize($pendaftaran['catatan_admin'])) ?></p>
</div>
<?php endif; ?>

<!-- Detail Data -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
    <h3 class="font-bold text-gray-800 mb-4">Detail Data Pendaftaran</h3>
    <div class="grid sm:grid-cols-2 gap-x-8 gap-y-3">
        <?php
        $items = [
            'Nama Lengkap' => $pendaftaran['nama_lengkap'],
            'NISN'         => $pendaftaran['nisn'] ?: '-',
            'Jenis Kelamin'=> $pendaftaran['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan',
            'Agama'        => $pendaftaran['agama'],
            'Tempat/Tgl Lahir' => $pendaftaran['tempat_lahir'] . ', ' . formatTanggal($pendaftaran['tanggal_lahir']),
            'Kota'         => $pendaftaran['kota'],
            'Asal Sekolah' => $pendaftaran['asal_sekolah'],
            'Nilai Rata-rata' => $pendaftaran['nilai_rata_rata'] ?: '-',
            'Jurusan Pilihan' => ($pendaftaran['pilihan_jurusan'] ?? '') . ' – ' . ($pendaftaran['nama_jurusan'] ?? ''),
            'Nama Ayah'    => $pendaftaran['nama_ayah'],
            'Nama Ibu'     => $pendaftaran['nama_ibu'],
        ];
        foreach ($items as $label => $val): ?>
        <div class="border-b border-gray-50 pb-2">
            <p class="text-xs text-gray-400"><?= $label ?></p>
            <p class="text-sm font-semibold text-gray-700"><?= sanitize($val) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="flex justify-end">
    <button onclick="window.print()" class="flex items-center gap-2 border border-gray-200 text-gray-600 font-semibold py-2.5 px-5 rounded-xl hover:bg-gray-50 transition text-sm">
        <i class="fa-solid fa-print"></i> Cetak
    </button>
</div>

<?php endif; ?>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
