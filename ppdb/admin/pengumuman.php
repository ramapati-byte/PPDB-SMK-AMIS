<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = sanitize($_POST['act'] ?? '');

    if ($act === 'create') {
        $judul = sanitize($_POST['judul'] ?? '');
        $isi   = sanitize($_POST['isi'] ?? '');
        $st    = sanitize($_POST['status'] ?? 'draft');
        if ($judul && $isi) {
            $ins = $db->prepare("INSERT INTO pengumuman (judul, isi, status, created_by) VALUES (?,?,?,?)");
            $ins->bind_param("sssi", $judul, $isi, $st, $_SESSION['user_id']);
            $ins->execute();
            setFlash('success', 'Pengumuman berhasil dibuat.');
        }
        redirect('/ppdb/admin/pengumuman.php');

    } elseif ($act === 'update') {
        $id    = intval($_POST['id']);
        $judul = sanitize($_POST['judul'] ?? '');
        $isi   = sanitize($_POST['isi'] ?? '');
        $st    = sanitize($_POST['status'] ?? 'draft');
        $upd = $db->prepare("UPDATE pengumuman SET judul=?, isi=?, status=? WHERE id=?");
        $upd->bind_param("sssi", $judul, $isi, $st, $id);
        $upd->execute();
        setFlash('success', 'Pengumuman berhasil diperbarui.');
        redirect('/ppdb/admin/pengumuman.php');

    } elseif ($act === 'delete') {
        $id = intval($_POST['id']);
        $db->prepare("DELETE FROM pengumuman WHERE id=?")->bind_param("i",$id) && null;
        $stmt2 = $db->prepare("DELETE FROM pengumuman WHERE id=?");
        $stmt2->bind_param("i",$id); $stmt2->execute();
        setFlash('success', 'Pengumuman berhasil dihapus.');
        redirect('/ppdb/admin/pengumuman.php');
    }
}

$editId = intval($_GET['edit'] ?? 0);
$editData = null;
if ($editId) {
    $es = $db->prepare("SELECT * FROM pengumuman WHERE id=?");
    $es->bind_param("i",$editId); $es->execute();
    $editData = $es->get_result()->fetch_assoc();
}

$list = $db->query("SELECT p.*, u.nama as creator FROM pengumuman p LEFT JOIN users u ON p.created_by=u.id ORDER BY p.created_at DESC")->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Kelola Pengumuman';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6">

    <div class="grid lg:grid-cols-5 gap-6">
        <!-- Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4"><?= $editData ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' ?></h3>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="act" value="<?= $editData ? 'update' : 'create' ?>">
                    <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Judul <span class="text-red-500">*</span></label>
                        <input type="text" name="judul" required value="<?= sanitize($editData['judul'] ?? '') ?>"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Isi Pengumuman <span class="text-red-500">*</span></label>
                        <textarea name="isi" required rows="6"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 resize-none"><?= sanitize($editData['isi'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                        <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                            <option value="draft" <?= ($editData['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($editData['status'] ?? '') === 'published' ? 'selected' : '' ?>>Publish</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-slate-700 transition">
                            <?= $editData ? 'Simpan Perubahan' : 'Buat Pengumuman' ?>
                        </button>
                        <?php if ($editData): ?>
                        <a href="/ppdb/admin/pengumuman.php" class="px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- List -->
        <div class="lg:col-span-3 space-y-3">
            <?php if (empty($list)): ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center text-gray-400 text-sm">
                Belum ada pengumuman.
            </div>
            <?php else: foreach ($list as $ann): ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <div>
                        <h4 class="font-bold text-gray-800"><?= sanitize($ann['judul']) ?></h4>
                        <p class="text-xs text-gray-400 mt-0.5"><?= date('d M Y H:i', strtotime($ann['created_at'])) ?> · <?= sanitize($ann['creator'] ?? 'System') ?></p>
                    </div>
                    <span class="flex-shrink-0 text-xs font-bold px-2.5 py-1 rounded-full <?= $ann['status']==='published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                        <?= $ann['status'] === 'published' ? 'Published' : 'Draft' ?>
                    </span>
                </div>
                <p class="text-sm text-gray-500 line-clamp-2 mb-3"><?= sanitize(substr($ann['isi'], 0, 150)) ?>...</p>
                <div class="flex gap-2">
                    <a href="/ppdb/admin/pengumuman.php?edit=<?= $ann['id'] ?>"
                       class="text-xs bg-blue-50 text-blue-700 font-semibold px-3.5 py-1.5 rounded-lg hover:bg-blue-100 transition">
                        <i class="fa-solid fa-pen mr-1"></i> Edit
                    </a>
                    <form method="POST" onsubmit="return confirm('Hapus pengumuman ini?')" class="inline">
                        <input type="hidden" name="act" value="delete">
                        <input type="hidden" name="id" value="<?= $ann['id'] ?>">
                        <button type="submit" class="text-xs bg-red-50 text-red-600 font-semibold px-3.5 py-1.5 rounded-lg hover:bg-red-100 transition">
                            <i class="fa-solid fa-trash mr-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
