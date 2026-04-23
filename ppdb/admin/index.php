<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

// Statistik
$stats['total']    = $db->query("SELECT COUNT(*) FROM pendaftaran")->fetch_row()[0];
$stats['pending']  = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status='pending'")->fetch_row()[0];
$stats['review']   = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status='review'")->fetch_row()[0];
$stats['accepted'] = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status='accepted'")->fetch_row()[0];
$stats['rejected'] = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status='rejected'")->fetch_row()[0];

// Pendaftar terbaru — tanpa JOIN karena user_id nullable
$recent = $db->query("
    SELECT id, no_pendaftaran, nama_lengkap, pilihan_jurusan, status, no_hp_siswa, created_at
    FROM pendaftaran
    ORDER BY created_at DESC
    LIMIT 8
")->fetch_all(MYSQLI_ASSOC);

// Statistik per jurusan
$jurusanStats = $db->query("
    SELECT pilihan_jurusan, COUNT(*) as total
    FROM pendaftaran
    GROUP BY pilihan_jurusan
    ORDER BY total DESC
")->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <?php
        $cards = [
            ['Total Pendaftar', $stats['total'],    'fa-users',        'bg-blue-500',  'bg-blue-50'],
            ['Menunggu',        $stats['pending'],  'fa-clock',        'bg-amber-500', 'bg-amber-50'],
            ['Direview',        $stats['review'],   'fa-magnifying-glass','bg-cyan-500','bg-cyan-50'],
            ['Diterima',        $stats['accepted'], 'fa-check-circle', 'bg-green-500', 'bg-green-50'],
            ['Ditolak',         $stats['rejected'], 'fa-times-circle', 'bg-red-500',   'bg-red-50'],
        ];
        foreach ($cards as [$label, $val, $icon, $iconBg, $bg]): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-gray-500"><?= $label ?></span>
                <div class="w-8 h-8 <?= $bg ?> rounded-lg flex items-center justify-center">
                    <i class="fa-solid <?= $icon ?> <?= str_replace('bg-','text-',$iconBg) ?> text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-gray-800"><?= $val ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Tabel Pendaftar Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Pendaftar Terbaru</h3>
                <a href="/ppdb/admin/pendaftar.php" class="text-xs text-blue-600 font-semibold hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <th class="text-left px-5 py-3 font-semibold">Nama</th>
                        <th class="text-left px-5 py-3 font-semibold hidden sm:table-cell">No. Daftar</th>
                        <th class="text-left px-5 py-3 font-semibold">Jurusan</th>
                        <th class="text-left px-5 py-3 font-semibold hidden md:table-cell">Tgl. Daftar</th>
                        <th class="text-left px-5 py-3 font-semibold">Status</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50">
                    <?php foreach ($recent as $r):
                        [$bc, $bt] = getStatusBadge($r['status']); ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
                                    <?= strtoupper(substr($r['nama_lengkap'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 truncate max-w-[140px]"><?= sanitize($r['nama_lengkap']) ?></p>
                                    <?php if ($r['no_hp_siswa']): ?>
                                    <p class="text-xs text-gray-400"><?= sanitize($r['no_hp_siswa']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-gray-500 hidden sm:table-cell font-mono text-xs"><?= sanitize($r['no_pendaftaran']) ?></td>
                        <td class="px-5 py-3.5"><span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= sanitize($r['pilihan_jurusan']) ?></span></td>
                        <td class="px-5 py-3.5 text-xs text-gray-400 hidden md:table-cell"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                        <td class="px-5 py-3.5">
                            <a href="/ppdb/admin/detail_pendaftar.php?id=<?= $r['id'] ?>" class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full <?= $bc ?> hover:opacity-80 transition">
                                <?= $bt ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent)): ?>
                    <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400 text-sm">Belum ada pendaftar</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistik Jurusan -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Pendaftar per Jurusan</h3>
                <?php if (empty($jurusanStats)): ?>
                <p class="text-sm text-gray-400 text-center py-4">Belum ada data</p>
                <?php else:
                    $maxVal = max(array_column($jurusanStats, 'total'));
                    $colors = ['bg-blue-500','bg-indigo-500','bg-violet-500','bg-amber-500'];
                    foreach ($jurusanStats as $i => $j): ?>
                <div class="mb-3">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-semibold text-gray-700"><?= sanitize($j['pilihan_jurusan']) ?></span>
                        <span class="text-gray-500 font-bold"><?= $j['total'] ?></span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="<?= $colors[$i % 4] ?> h-2 rounded-full transition-all" style="width:<?= $maxVal > 0 ? round(($j['total']/$maxVal)*100) : 0 ?>%"></div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>

            <!-- Aksi Cepat -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                <div class="space-y-2">
                    <?php
                    $actions = [
                        ['/ppdb/admin/verifikasi.php', 'fa-user-check', 'Verifikasi Berkas', 'bg-green-50 text-green-700 hover:bg-green-100'],
                        ['/ppdb/admin/pengumuman.php', 'fa-bullhorn', 'Buat Pengumuman', 'bg-amber-50 text-amber-700 hover:bg-amber-100'],
                        ['/ppdb/admin/laporan.php', 'fa-chart-bar', 'Lihat Laporan', 'bg-blue-50 text-blue-700 hover:bg-blue-100'],
                        ['/ppdb/admin/users.php', 'fa-users-gear', 'Kelola User', 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100'],
                    ];
                    foreach ($actions as [$href, $icon, $label, $cls]): ?>
                    <a href="<?= $href ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold <?= $cls ?> transition">
                        <i class="fa-solid <?= $icon ?> w-4 text-center"></i> <?= $label ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
