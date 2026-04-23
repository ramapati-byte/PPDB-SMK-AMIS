<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

// Filter
$search  = sanitize($_GET['search'] ?? '');
$status  = sanitize($_GET['status'] ?? '');
$jurusan = sanitize($_GET['jurusan'] ?? '');
$page    = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$where = ['1=1'];
$params = [];
$types  = '';

if ($search) {
    $where[] = "(p.nama_lengkap LIKE ? OR p.no_pendaftaran LIKE ? OR p.no_hp_siswa LIKE ?)";
    $s = "%$search%";
    array_push($params, $s, $s, $s);
    $types .= 'sss';
}
if ($status) { $where[] = "p.status = ?"; $params[] = $status; $types .= 's'; }
if ($jurusan) { $where[] = "p.pilihan_jurusan = ?"; $params[] = $jurusan; $types .= 's'; }

$whereSQL = implode(' AND ', $where);

// Count
$countStmt = $db->prepare("SELECT COUNT(*) FROM pendaftaran p WHERE $whereSQL");
if ($params) { $countStmt->bind_param($types, ...$params); }
$countStmt->execute();
$total = $countStmt->get_result()->fetch_row()[0];
$totalPages = ceil($total / $perPage);

// Data
$dataStmt = $db->prepare("SELECT p.* FROM pendaftaran p WHERE $whereSQL ORDER BY p.created_at DESC LIMIT ? OFFSET ?");
$allParams = $params; $allParams[] = $perPage; $allParams[] = $offset;
$allTypes  = $types . 'ii';
$dataStmt->bind_param($allTypes, ...$allParams);
$dataStmt->execute();
$pendaftar = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$jurusanList = $db->query("SELECT kode,nama FROM jurusan WHERE is_active=1")->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Data Pendaftar';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6">
    <!-- Filter -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="flex-1 min-w-[200px] relative">
                <i class="fa-solid fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Cari nama, no. daftar, no. HP..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                <option value="">Semua Status</option>
                <?php foreach (['pending'=>'Menunggu','review'=>'Direview','accepted'=>'Diterima','rejected'=>'Ditolak'] as $v => $l): ?>
                <option value="<?= $v ?>" <?= $status === $v ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
            <select name="jurusan" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                <option value="">Semua Jurusan</option>
                <?php foreach ($jurusanList as $j): ?>
                <option value="<?= $j['kode'] ?>" <?= $jurusan === $j['kode'] ? 'selected' : '' ?>><?= sanitize($j['kode']) ?> - <?= sanitize($j['nama']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-700 transition">
                <i class="fa-solid fa-filter mr-1.5"></i> Filter
            </button>
            <a href="/ppdb/admin/pendaftar.php" class="border border-gray-200 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                Reset
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Daftar Pendaftar <span class="text-gray-400 font-normal text-sm">(<?= $total ?> total)</span></h3>
            <a href="/ppdb/admin/tambah_pendaftar.php"
               class="flex items-center gap-2 bg-slate-800 text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-slate-700 transition">
                <i class="fa-solid fa-plus"></i> Tambah Pendaftar
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <th class="text-left px-5 py-3 font-semibold">No</th>
                    <th class="text-left px-5 py-3 font-semibold">Nama</th>
                    <th class="text-left px-5 py-3 font-semibold hidden md:table-cell">No. Pendaftaran</th>
                    <th class="text-left px-5 py-3 font-semibold hidden lg:table-cell">Asal Sekolah</th>
                    <th class="text-left px-5 py-3 font-semibold">Jurusan</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 font-semibold">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50">
                <?php if (empty($pendaftar)): ?>
                <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">Tidak ada data pendaftar.</td></tr>
                <?php else: foreach ($pendaftar as $i => $p):
                    [$bc, $bt] = getStatusBadge($p['status']); ?>
                <tr class="hover:bg-blue-50/40 transition-colors cursor-pointer"
                    onclick="window.location='/ppdb/admin/detail_pendaftar.php?id=<?= $p['id'] ?>'">
                    <td class="px-5 py-3.5 text-gray-500 text-xs"><?= $offset + $i + 1 ?></td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
                                <?= strtoupper(substr($p['nama_lengkap'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800"><?= sanitize($p['nama_lengkap']) ?></p>
                                <p class="text-xs text-gray-400"><?= $p['no_hp_siswa'] ? sanitize($p['no_hp_siswa']) : sanitize($p['asal_sekolah']) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 hidden md:table-cell font-mono text-xs text-gray-500"><?= sanitize($p['no_pendaftaran']) ?></td>
                    <td class="px-5 py-3.5 hidden lg:table-cell text-gray-600 text-xs"><?= sanitize($p['asal_sekolah']) ?></td>
                    <td class="px-5 py-3.5"><span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= sanitize($p['pilihan_jurusan']) ?></span></td>
                    <td class="px-5 py-3.5"><span class="text-xs font-bold px-2.5 py-1 rounded-full <?= $bc ?>"><?= $bt ?></span></td>
                    <td class="px-5 py-3.5" onclick="event.stopPropagation()">
                        <div class="flex items-center gap-1.5">
                            <a href="/ppdb/admin/detail_pendaftar.php?id=<?= $p['id'] ?>"
                               class="inline-flex items-center gap-1 text-xs bg-blue-50 text-blue-700 font-semibold px-2.5 py-1.5 rounded-lg hover:bg-blue-100 transition">
                                <i class="fa-solid fa-eye"></i> Lihat
                            </a>
                            <a href="/ppdb/admin/detail_pendaftar.php?id=<?= $p['id'] ?>#verifikasi"
                               class="inline-flex items-center gap-1 text-xs bg-amber-50 text-amber-700 font-semibold px-2.5 py-1.5 rounded-lg hover:bg-amber-100 transition">
                                <i class="fa-solid fa-pen-to-square"></i> Ubah Status
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100">
            <p class="text-sm text-gray-500">Halaman <?= $page ?> dari <?= $totalPages ?></p>
            <div class="flex gap-2">
                <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>"
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">← Prev</a>
                <?php endif; ?>
                <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                   class="px-3 py-1.5 border rounded-lg text-sm <?= $i == $page ? 'bg-slate-800 text-white border-slate-800' : 'border-gray-200 text-gray-600 hover:bg-gray-50' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>"
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Next →</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
