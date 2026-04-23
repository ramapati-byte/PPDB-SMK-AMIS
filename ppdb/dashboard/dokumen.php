<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireLogin();
if (isAdmin()) redirect('/ppdb/admin/index.php');

$db = getDB();
$stmt = $db->prepare("SELECT * FROM pendaftaran WHERE user_id = ? LIMIT 1");
$stmt->bind_param("i", $_SESSION['user_id']); $stmt->execute();
$pendaftaran = $stmt->get_result()->fetch_assoc();

if (!$pendaftaran) { redirect('/ppdb/dashboard/pendaftaran.php'); }

$error = '';
$uploadDir = __DIR__ . '/../assets/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $docType = sanitize($_POST['doc_type'] ?? '');
    $allowedTypes = ['foto', 'dokumen_ijazah', 'dokumen_kk', 'dokumen_akta'];

    if (!in_array($docType, $allowedTypes)) {
        $error = 'Tipe dokumen tidak valid.';
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        $error = 'Harap pilih file untuk diunggah.';
    } else {
        $file = $_FILES['file'];
        $allowedMime = ['image/jpeg', 'image/png', 'application/pdf'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);

        if (!in_array($mime, $allowedMime)) {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran file maksimal 2 MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = $docType . '_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                $upd = $db->prepare("UPDATE pendaftaran SET $docType = ? WHERE user_id = ?");
                $upd->bind_param("si", $filename, $_SESSION['user_id']);
                $upd->execute();
                setFlash('success', 'Dokumen berhasil diunggah!');
                redirect('/ppdb/dashboard/dokumen.php');
            } else {
                $error = 'Gagal mengunggah file. Coba lagi.';
            }
        }
    }
}

$pageTitle = 'Upload Dokumen';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6 max-w-3xl mx-auto w-full">
    <?php if ($error): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
    </div>
    <?php endif; ?>

    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
        <div class="text-sm text-blue-800">
            <p class="font-semibold">Ketentuan Upload:</p>
            <p>Format: JPG, PNG, atau PDF. Maksimal 2 MB per file. Pastikan dokumen terbaca dengan jelas.</p>
        </div>
    </div>

    <?php
    $docs = [
        'foto'           => ['Pas Foto 3x4', 'fa-image', 'Foto terbaru berwarna latar merah/biru'],
        'dokumen_ijazah' => ['Ijazah / SKHUN', 'fa-scroll', 'Fotocopy ijazah atau surat keterangan'],
        'dokumen_kk'     => ['Kartu Keluarga', 'fa-id-card', 'Fotocopy kartu keluarga'],
        'dokumen_akta'   => ['Akta Kelahiran', 'fa-file-lines', 'Fotocopy akta kelahiran'],
    ];
    foreach ($docs as $key => [$label, $icon, $hint]):
        $uploaded = !empty($pendaftaran[$key]);
    ?>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 <?= $uploaded ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' ?> rounded-xl flex items-center justify-center">
                    <i class="fa-solid <?= $icon ?>"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 text-sm"><?= $label ?></p>
                    <p class="text-xs text-gray-400"><?= $hint ?></p>
                </div>
            </div>
            <?php if ($uploaded): ?>
            <span class="flex items-center gap-1.5 text-xs text-green-600 font-bold bg-green-50 px-3 py-1 rounded-full">
                <i class="fa-solid fa-check"></i> Diunggah
            </span>
            <?php else: ?>
            <span class="text-xs text-gray-400">Belum diunggah</span>
            <?php endif; ?>
        </div>

        <form method="POST" enctype="multipart/form-data" class="flex items-center gap-3 mt-3 pt-3 border-t border-gray-100">
            <input type="hidden" name="doc_type" value="<?= $key ?>">
            <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required
                class="flex-1 text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
            <button type="submit" class="flex-shrink-0 bg-blue-900 text-white text-sm font-bold px-5 py-2 rounded-xl hover:bg-blue-800 transition">
                Upload
            </button>
        </form>
    </div>
    <?php endforeach; ?>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
