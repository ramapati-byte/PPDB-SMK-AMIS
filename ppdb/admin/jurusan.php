<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = sanitize($_POST['act'] ?? '');
    if ($act === 'create') {
        $kode  = strtoupper(sanitize($_POST['kode'] ?? ''));
        $nama  = sanitize($_POST['nama'] ?? '');
        $desk  = sanitize($_POST['deskripsi'] ?? '');
        $kuota = intval($_POST['kuota'] ?? 36);
        if ($kode && $nama) {
            $ins = $db->prepare("INSERT INTO jurusan (kode, nama, deskripsi, kuota) VALUES (?,?,?,?)");
            $ins->bind_param("sssi", $kode, $nama, $desk, $kuota);
            if ($ins->execute()) setFlash('success', 'Jurusan berhasil ditambahkan.');
            else setFlash('error', 'Kode jurusan sudah ada.');
        }
        redirect('/ppdb/admin/jurusan.php');
    } elseif ($act === 'toggle') {
        $id = intval($_POST['id']);
        $db->query("UPDATE jurusan SET is_active = NOT is_active WHERE id=$id");
        setFlash('success', 'Status jurusan diperbarui.');
        redirect('/ppdb/admin/jurusan.php');
    } elseif ($act === 'update') {
        $id    = intval($_POST['id']);
        $nama  = sanitize($_POST['nama'] ?? '');
        $desk  = sanitize($_POST['deskripsi'] ?? '');
        $kuota = intval($_POST['kuota'] ?? 36);
        $upd = $db->prepare("UPDATE jurusan SET nama=?, deskripsi=?, kuota=? WHERE id=?");
        $upd->bind_param("ssii", $nama, $desk, $kuota, $id);
        $upd->execute();
        setFlash('success', 'Jurusan berhasil diperbarui.');
        redirect('/ppdb/admin/jurusan.php');
    }
}

// Ambil jurusan + hitung pendaftar
$jurusan = $db->query("
    SELECT j.*, COUNT(p.id) as total_pendaftar,
           SUM(p.status='accepted') as diterima
    FROM jurusan j
    LEFT JOIN pendaftaran p ON j.kode = p.pilihan_jurusan
    GROUP BY j.id
    ORDER BY j.kode
")->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Kelola Jurusan';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6">

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Form tambah -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-bold text-gray-800 mb-4">Tambah Jurusan Baru</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="act" value="create">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Jurusan <span class="text-red-500">*</span></label>
                    <input type="text" name="kode" required placeholder="Contoh: IPA" maxlength="10"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Jurusan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required placeholder="Nama lengkap jurusan"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kuota Siswa</label>
                    <input type="number" name="kuota" value="36" min="1"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <button type="submit" class="w-full bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-slate-700 transition">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Jurusan
                </button>
            </form>
        </div>

        <!-- List jurusan -->
        <div class="lg:col-span-2 space-y-4">
            <?php foreach ($jurusan as $j):
                $pct = $j['kuota'] > 0 ? min(100, round(($j['diterima']/$j['kuota'])*100)) : 0;
                $color = $pct >= 90 ? 'bg-red-500' : ($pct >= 60 ? 'bg-amber-400' : 'bg-green-500');
            ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 <?= !$j['is_active'] ? 'opacity-60' : '' ?>">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center font-extrabold text-slate-700 text-sm">
                            <?= sanitize($j['kode']) ?>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800"><?= sanitize($j['nama']) ?></p>
                            <p class="text-xs text-gray-400"><?= sanitize($j['deskripsi']) ?></p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full <?= $j['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                        <?= $j['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                </div>

                <!-- Kuota progress -->
                <div class="mb-3">
                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                        <span>Diterima: <?= $j['diterima'] ?> / <?= $j['kuota'] ?></span>
                        <span><?= $pct ?>% terisi</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="<?= $color ?> h-2 rounded-full transition-all" style="width:<?= $pct ?>%"></div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>Total pendaftar: <strong class="text-gray-700"><?= $j['total_pendaftar'] ?></strong></span>
                    <div class="flex gap-2">
                        <!-- Edit Modal Trigger -->
                        <button onclick="openEdit(<?= $j['id'] ?>, '<?= addslashes(sanitize($j['nama'])) ?>', '<?= addslashes(sanitize($j['deskripsi'])) ?>', <?= $j['kuota'] ?>)"
                            class="text-xs bg-blue-50 text-blue-700 font-semibold px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">
                            Edit
                        </button>
                        <form method="POST" class="inline">
                            <input type="hidden" name="act" value="toggle">
                            <input type="hidden" name="id" value="<?= $j['id'] ?>">
                            <button type="submit" class="text-xs bg-gray-50 text-gray-600 font-semibold px-3 py-1.5 rounded-lg hover:bg-gray-100 transition">
                                <?= $j['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
</div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <h3 class="font-bold text-gray-800 mb-4">Edit Jurusan</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="act" value="update">
            <input type="hidden" name="id" id="editId">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Jurusan</label>
                <input type="text" name="nama" id="editNama" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" id="editDesk" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kuota</label>
                <input type="number" name="kuota" id="editKuota" min="1"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-slate-700 transition">Simpan</button>
                <button type="button" onclick="closeEdit()" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Batal</button>
            </div>
        </form>
    </div>
</div>
<script>
function openEdit(id, nama, desk, kuota) {
    document.getElementById('editId').value = id;
    document.getElementById('editNama').value = nama;
    document.getElementById('editDesk').value = desk;
    document.getElementById('editKuota').value = kuota;
    document.getElementById('editModal').classList.remove('hidden');
}
function closeEdit() { document.getElementById('editModal').classList.add('hidden'); }
document.getElementById('editModal').addEventListener('click', function(e) { if (e.target === this) closeEdit(); });
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
