<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

// Statistik umum
$total    = $db->query("SELECT COUNT(*) FROM pendaftaran")->fetch_row()[0];
$accepted = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status='accepted'")->fetch_row()[0];
$rejected = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status='rejected'")->fetch_row()[0];
$pending  = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status IN ('pending','review')")->fetch_row()[0];

// Per jurusan
$perJurusan = $db->query("
    SELECT j.kode, j.nama, j.kuota,
           COUNT(p.id) as total,
           SUM(p.status='accepted') as diterima,
           SUM(p.status='rejected') as ditolak,
           SUM(p.status IN ('pending','review')) as proses
    FROM jurusan j
    LEFT JOIN pendaftaran p ON j.kode = p.pilihan_jurusan
    GROUP BY j.id
    ORDER BY j.kode
")->fetch_all(MYSQLI_ASSOC);

// Per hari (7 hari terakhir)
$perHari = $db->query("
    SELECT DATE(created_at) as tgl, COUNT(*) as total
    FROM pendaftaran
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY tgl
")->fetch_all(MYSQLI_ASSOC);

// Per jenis kelamin
$laki   = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE jenis_kelamin='L'")->fetch_row()[0];
$perempuan = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE jenis_kelamin='P'")->fetch_row()[0];

// Top asal sekolah
$topSekolah = $db->query("
    SELECT asal_sekolah, COUNT(*) as total
    FROM pendaftaran
    GROUP BY asal_sekolah
    ORDER BY total DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Laporan PPDB';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6 space-y-6">

    <!-- Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <?php
        $summary = [
            ['Total Pendaftar', $total, 'bg-blue-500', 'fa-users'],
            ['Diterima', $accepted, 'bg-green-500', 'fa-check-circle'],
            ['Ditolak', $rejected, 'bg-red-500', 'fa-times-circle'],
            ['Dalam Proses', $pending, 'bg-amber-500', 'fa-clock'],
        ];
        foreach ($summary as [$label, $val, $bg, $icon]): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 <?= $bg ?> rounded-xl flex items-center justify-center text-white text-xl">
                <i class="fa-solid <?= $icon ?>"></i>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-gray-800"><?= $val ?></p>
                <p class="text-xs text-gray-500 font-medium"><?= $label ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Tabel Per Jurusan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Rekap per Jurusan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <th class="text-left px-5 py-3 font-semibold">Jurusan</th>
                        <th class="text-center px-4 py-3 font-semibold">Kuota</th>
                        <th class="text-center px-4 py-3 font-semibold">Total</th>
                        <th class="text-center px-4 py-3 font-semibold">Diterima</th>
                        <th class="text-center px-4 py-3 font-semibold">Ditolak</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50">
                    <?php foreach ($perJurusan as $j): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-gray-800"><?= sanitize($j['kode']) ?></p>
                            <p class="text-xs text-gray-400"><?= sanitize($j['nama']) ?></p>
                        </td>
                        <td class="px-4 py-3.5 text-center text-gray-600"><?= $j['kuota'] ?></td>
                        <td class="px-4 py-3.5 text-center font-bold text-gray-800"><?= $j['total'] ?></td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full"><?= $j['diterima'] ?></span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded-full"><?= $j['ditolak'] ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Distribusi & Grafik -->
        <div class="space-y-4">
            <!-- Gender -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Distribusi Jenis Kelamin</h3>
                <?php
                $totalGender = $laki + $perempuan;
                $pctL = $totalGender > 0 ? round(($laki/$totalGender)*100) : 0;
                $pctP = $totalGender > 0 ? round(($perempuan/$totalGender)*100) : 0;
                ?>
                <div class="flex items-center gap-4 mb-3">
                    <div class="flex-1">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-blue-700 font-semibold">Laki-laki</span>
                            <span class="text-gray-500"><?= $laki ?> (<?= $pctL ?>%)</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3">
                            <div class="bg-blue-500 h-3 rounded-full" style="width:<?= $pctL ?>%"></div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-pink-600 font-semibold">Perempuan</span>
                            <span class="text-gray-500"><?= $perempuan ?> (<?= $pctP ?>%)</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3">
                            <div class="bg-pink-400 h-3 rounded-full" style="width:<?= $pctP ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Sekolah Asal -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Top 5 Asal Sekolah</h3>
                <?php
                $maxSekolah = !empty($topSekolah) ? $topSekolah[0]['total'] : 1;
                $colors5 = ['bg-blue-500','bg-indigo-500','bg-violet-500','bg-cyan-500','bg-slate-500'];
                foreach (array_slice($topSekolah, 0, 5) as $idx => $s): ?>
                <div class="mb-2.5">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-gray-700 font-medium truncate max-w-[200px]"><?= sanitize($s['asal_sekolah']) ?></span>
                        <span class="text-gray-500 ml-2"><?= $s['total'] ?></span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="<?= $colors5[$idx] ?> h-2 rounded-full" style="width:<?= round(($s['total']/$maxSekolah)*100) ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Pendaftar 7 hari terakhir -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-bold text-gray-800 mb-4">Pendaftaran 7 Hari Terakhir</h3>
        <?php if (empty($perHari)): ?>
        <p class="text-center text-gray-400 text-sm py-4">Belum ada data pendaftaran dalam 7 hari terakhir.</p>
        <?php else:
            $maxH = max(array_column($perHari, 'total')); ?>
        <div class="flex items-end gap-2 h-28">
            <?php foreach ($perHari as $h):
                $barH = $maxH > 0 ? round(($h['total']/$maxH)*100) : 0; ?>
            <div class="flex-1 flex flex-col items-center gap-1.5">
                <span class="text-xs font-bold text-gray-600"><?= $h['total'] ?></span>
                <div class="w-full bg-blue-500 rounded-t-md transition-all" style="height:<?= max(4, $barH) ?>%"></div>
                <span class="text-xs text-gray-400"><?= date('d/m', strtotime($h['tgl'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Export -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 no-print">
        <h3 class="font-bold text-gray-800 mb-4">Export Data</h3>
        <div class="flex flex-wrap gap-3">
            <a href="/ppdb/admin/export.php?type=all" class="flex items-center gap-2 bg-green-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-green-700 transition">
                <i class="fa-solid fa-file-excel"></i> Export Semua (Excel)
            </a>
            <a href="/ppdb/admin/export.php?type=accepted" class="flex items-center gap-2 bg-blue-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-blue-700 transition">
                <i class="fa-solid fa-file-excel"></i> Export Diterima (Excel)
            </a>
            <button onclick="window.print()" class="flex items-center gap-2 border border-gray-200 text-gray-600 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-gray-50 transition">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </button>
        </div>
    </div>

</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
