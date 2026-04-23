<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = sanitize($_POST['act'] ?? '');
    if ($act === 'create') {
        $nama  = sanitize($_POST['nama_tahap'] ?? '');
        $mulai = sanitize($_POST['tanggal_mulai'] ?? '');
        $selesai = sanitize($_POST['tanggal_selesai'] ?? '');
        $ket   = sanitize($_POST['keterangan'] ?? '');
        if ($nama && $mulai && $selesai) {
            $ins = $db->prepare("INSERT INTO jadwal_ppdb (nama_tahap, tanggal_mulai, tanggal_selesai, keterangan) VALUES (?,?,?,?)");
            $ins->bind_param("ssss", $nama, $mulai, $selesai, $ket);
            $ins->execute();
            setFlash('success', 'Jadwal berhasil ditambahkan.');
        }
        redirect('/ppdb/admin/jadwal.php');
    } elseif ($act === 'delete') {
        $id = intval($_POST['id']);
        $del = $db->prepare("DELETE FROM jadwal_ppdb WHERE id=?");
        $del->bind_param("i", $id); $del->execute();
        setFlash('success', 'Jadwal dihapus.');
        redirect('/ppdb/admin/jadwal.php');
    } elseif ($act === 'update') {
        $id    = intval($_POST['id']);
        $nama  = sanitize($_POST['nama_tahap'] ?? '');
        $mulai = sanitize($_POST['tanggal_mulai'] ?? '');
        $selesai = sanitize($_POST['tanggal_selesai'] ?? '');
        $ket   = sanitize($_POST['keterangan'] ?? '');
        $upd = $db->prepare("UPDATE jadwal_ppdb SET nama_tahap=?, tanggal_mulai=?, tanggal_selesai=?, keterangan=? WHERE id=?");
        $upd->bind_param("ssssi", $nama, $mulai, $selesai, $ket, $id);
        $upd->execute();
        setFlash('success', 'Jadwal berhasil diperbarui.');
        redirect('/ppdb/admin/jadwal.php');
    }
}

$jadwal = $db->query("SELECT * FROM jadwal_ppdb ORDER BY tanggal_mulai")->fetch_all(MYSQLI_ASSOC);
$today  = date('Y-m-d');

$isAdmin = true;
$pageTitle = 'Jadwal PPDB';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6">

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Form -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-bold text-gray-800 mb-4">Tambah Jadwal Baru</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="act" value="create">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Tahap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_tahap" required placeholder="Contoh: Pendaftaran Online"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_selesai" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 resize-none"></textarea>
                </div>
                <button type="submit" class="w-full bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-slate-700 transition">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Jadwal
                </button>
            </form>
        </div>

        <!-- Timeline Jadwal -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Timeline Jadwal PPDB</h3>
                </div>
                <div class="p-5 space-y-3">
                    <?php if (empty($jadwal)): ?>
                    <p class="text-center text-gray-400 text-sm py-8">Belum ada jadwal.</p>
                    <?php else: foreach ($jadwal as $j):
                        $isNow  = $today >= $j['tanggal_mulai'] && $today <= $j['tanggal_selesai'];
                        $isPast = $today > $j['tanggal_selesai'];
                    ?>
                    <div class="flex gap-4 p-4 rounded-xl border <?= $isNow ? 'border-blue-300 bg-blue-50' : ($isPast ? 'border-gray-100 bg-gray-50' : 'border-gray-200 bg-white') ?>">
                        <div class="flex flex-col items-center gap-1 pt-1">
                            <div class="w-4 h-4 rounded-full border-2 <?= $isNow ? 'bg-blue-500 border-blue-500' : ($isPast ? 'bg-gray-300 border-gray-300' : 'bg-white border-gray-300') ?>"></div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-bold text-sm <?= $isNow ? 'text-blue-800' : ($isPast ? 'text-gray-400' : 'text-gray-700') ?>">
                                        <?= sanitize($j['nama_tahap']) ?>
                                        <?php if ($isNow): ?><span class="ml-2 text-xs bg-blue-500 text-white px-2 py-0.5 rounded-full">Aktif</span><?php endif; ?>
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        <?= formatTanggal($j['tanggal_mulai']) ?><?= $j['tanggal_mulai'] !== $j['tanggal_selesai'] ? ' – ' . formatTanggal($j['tanggal_selesai']) : '' ?>
                                    </p>
                                    <?php if ($j['keterangan']): ?>
                                    <p class="text-xs text-gray-500 mt-1"><?= sanitize($j['keterangan']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="flex gap-1.5">
                                    <button onclick="openEditJadwal(<?= $j['id'] ?>, '<?= addslashes(sanitize($j['nama_tahap'])) ?>', '<?= $j['tanggal_mulai'] ?>', '<?= $j['tanggal_selesai'] ?>', '<?= addslashes(sanitize($j['keterangan'])) ?>')"
                                        class="text-xs text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg font-semibold hover:bg-blue-100 transition">Edit</button>
                                    <form method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                        <input type="hidden" name="act" value="delete">
                                        <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                        <button type="submit" class="text-xs text-red-500 bg-red-50 px-2.5 py-1 rounded-lg font-semibold hover:bg-red-100 transition">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
</div>

<!-- Edit Modal -->
<div id="editJadwalModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <h3 class="font-bold text-gray-800 mb-4">Edit Jadwal</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="act" value="update">
            <input type="hidden" name="id" id="jEditId">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Tahap</label>
                <input type="text" name="nama_tahap" id="jEditNama" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mulai</label>
                    <input type="date" name="tanggal_mulai" id="jEditMulai" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Selesai</label>
                    <input type="date" name="tanggal_selesai" id="jEditSelesai" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                <textarea name="keterangan" id="jEditKet" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-slate-700 transition">Simpan</button>
                <button type="button" onclick="document.getElementById('editJadwalModal').classList.add('hidden')" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>
<script>
function openEditJadwal(id, nama, mulai, selesai, ket) {
    document.getElementById('jEditId').value = id;
    document.getElementById('jEditNama').value = nama;
    document.getElementById('jEditMulai').value = mulai;
    document.getElementById('jEditSelesai').value = selesai;
    document.getElementById('jEditKet').value = ket;
    document.getElementById('editJadwalModal').classList.remove('hidden');
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
