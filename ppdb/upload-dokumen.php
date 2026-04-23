<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$db = getDB();
$error   = '';
$token   = sanitize($_GET['token'] ?? '');
$pendaftaran = null;

// Cari pendaftaran berdasarkan token
if ($token) {
    $stmt = $db->prepare("SELECT * FROM pendaftaran WHERE upload_token = ? LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $pendaftaran = $stmt->get_result()->fetch_assoc();
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenPost = sanitize($_POST['upload_token'] ?? '');
    $docType   = sanitize($_POST['doc_type'] ?? '');

    // Validasi token
    $stmt2 = $db->prepare("SELECT * FROM pendaftaran WHERE upload_token = ? LIMIT 1");
    $stmt2->bind_param("s", $tokenPost);
    $stmt2->execute();
    $pendaftaran = $stmt2->get_result()->fetch_assoc();

    if (!$pendaftaran) {
        $error = 'Token tidak valid. Pastikan token yang Anda masukkan benar.';
    } elseif (!in_array($docType, ['foto','dokumen_ijazah','dokumen_kk','dokumen_akta'])) {
        $error = 'Tipe dokumen tidak valid.';
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        $error = 'Harap pilih file untuk diunggah.';
    } else {
        $file = $_FILES['file'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        $allowed = ['image/jpeg','image/png','application/pdf'];

        if (!in_array($mime, $allowed)) {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran file maksimal 2 MB.';
        } else {
            $uploadDir = __DIR__ . '/assets/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = $docType . '_' . $pendaftaran['id'] . '_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                $upd = $db->prepare("UPDATE pendaftaran SET $docType = ? WHERE id = ?");
                $upd->bind_param("si", $filename, $pendaftaran['id']);
                $upd->execute();
                // Refresh data
                $stmt3 = $db->prepare("SELECT * FROM pendaftaran WHERE id = ?");
                $stmt3->bind_param("i", $pendaftaran['id']);
                $stmt3->execute();
                $pendaftaran = $stmt3->get_result()->fetch_assoc();
                $token = $pendaftaran['upload_token'];
                $successMsg = 'Dokumen "' . $docType . '" berhasil diunggah!';
            } else {
                $error = 'Gagal mengunggah file. Coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dokumen | PPDB SMK IT Amal Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 antialiased">

<header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
    <div class="max-w-3xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/ppdb/index.php" class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-900 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-graduation-cap text-white"></i>
            </div>
            <div>
                <p class="font-extrabold text-blue-900 text-sm leading-tight">SMK IT Amal Islami</p>
                <p class="text-gray-400 text-xs">PPDB Online 2025/2026</p>
            </div>
        </a>
        <a href="/ppdb/cek-status.php" class="text-sm font-semibold text-gray-500 hover:text-blue-900 transition">
            <i class="fa-solid fa-magnifying-glass mr-1.5"></i>Cek Status
        </a>
    </div>
</header>

<main class="max-w-3xl mx-auto px-4 py-10">

    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-blue-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fa-solid fa-file-arrow-up text-white text-xl"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Upload Dokumen Pendaftaran</h1>
        <p class="text-gray-500 text-sm">Masukkan token upload Anda, lalu unggah dokumen persyaratan.</p>
    </div>

    <!-- Form token (jika belum ada token di URL) -->
    <?php if (!$pendaftaran): ?>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <h3 class="font-bold text-gray-800 mb-4">Masukkan Token Upload</h3>
        <?php if ($error): ?>
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">
            <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
        </div>
        <?php endif; ?>
        <form method="GET" class="flex gap-3">
            <div class="flex-1 relative">
                <i class="fa-solid fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="token" placeholder="Tempel token upload Anda di sini..."
                    class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 font-mono">
            </div>
            <button type="submit" class="bg-blue-900 text-white font-bold px-5 py-3 rounded-xl hover:bg-blue-800 transition text-sm">
                Masuk
            </button>
        </form>
        <p class="text-xs text-gray-400 mt-3">
            Token diberikan saat Anda menyelesaikan formulir pendaftaran. Jika token hilang, hubungi panitia PPDB.
        </p>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-700 flex items-start gap-3">
        <i class="fa-solid fa-triangle-exclamation mt-0.5"></i>
        <p>Token upload <strong>hanya diberikan sekali</strong> saat pendaftaran berhasil. Simpan baik-baik.</p>
    </div>

    <?php else: ?>
    <!-- Sudah ada token & data pendaftaran -->

    <?php if (!empty($successMsg)): ?>
    <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-5">
        <i class="fa-solid fa-circle-check"></i> <?= sanitize($successMsg) ?>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
    </div>
    <?php endif; ?>

    <!-- Info pendaftar -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0 text-blue-700 font-extrabold text-lg">
            <?= strtoupper(substr($pendaftaran['nama_lengkap'], 0, 1)) ?>
        </div>
        <div>
            <p class="font-bold text-gray-800"><?= sanitize($pendaftaran['nama_lengkap']) ?></p>
            <p class="text-xs text-gray-400">No. Pendaftaran: <span class="font-mono font-semibold text-blue-700"><?= sanitize($pendaftaran['no_pendaftaran']) ?></span></p>
        </div>
        <div class="ml-auto">
            <?php [$bc, $bt] = getStatusBadge($pendaftaran['status']); ?>
            <span class="text-xs font-bold px-3 py-1.5 rounded-full <?= $bc ?>"><?= $bt ?></span>
        </div>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-700 mb-6 flex items-start gap-3">
        <i class="fa-solid fa-circle-info mt-0.5"></i>
        <p>Format file: <strong>JPG, PNG, atau PDF</strong>. Ukuran maksimal <strong>2 MB</strong> per file. Pastikan dokumen terbaca dengan jelas.</p>
    </div>

    <!-- Upload cards -->
    <?php
    $docs = [
        'foto'           => ['Pas Foto 3×4', 'fa-image', 'Foto terbaru berwarna, latar merah/biru'],
        'dokumen_ijazah' => ['Ijazah / SKHUN', 'fa-scroll', 'Fotocopy ijazah atau surat keterangan lulus'],
        'dokumen_kk'     => ['Kartu Keluarga', 'fa-id-card', 'Fotocopy kartu keluarga yang masih berlaku'],
        'dokumen_akta'   => ['Akta Kelahiran', 'fa-file-lines', 'Fotocopy akta kelahiran'],
    ];
    foreach ($docs as $key => [$label, $icon, $hint]):
        $uploaded = !empty($pendaftaran[$key]);
    ?>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 <?= $uploaded ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' ?> rounded-xl flex items-center justify-center">
                    <i class="fa-solid <?= $icon ?>"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 text-sm"><?= $label ?></p>
                    <p class="text-xs text-gray-400"><?= $hint ?></p>
                </div>
            </div>
            <span class="flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full <?= $uploaded ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                <?php if ($uploaded): ?>
                <i class="fa-solid fa-check"></i> Diunggah
                <?php else: ?>
                <i class="fa-solid fa-clock"></i> Belum
                <?php endif; ?>
            </span>
        </div>
        <form method="POST" enctype="multipart/form-data" class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <input type="hidden" name="upload_token" value="<?= sanitize($pendaftaran['upload_token']) ?>">
            <input type="hidden" name="doc_type" value="<?= $key ?>">
            <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required
                class="flex-1 text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
            <button type="submit"
                class="flex-shrink-0 bg-blue-900 text-white text-sm font-bold px-5 py-2 rounded-xl hover:bg-blue-800 transition">
                <?= $uploaded ? 'Ganti' : 'Upload' ?>
            </button>
        </form>
    </div>
    <?php endforeach; ?>

    <div class="flex gap-3 mt-4">
        <a href="/ppdb/cek-status.php?no=<?= urlencode($pendaftaran['no_pendaftaran']) ?>"
           class="flex-1 flex items-center justify-center gap-2 border-2 border-blue-900 text-blue-900 font-bold py-3 rounded-xl hover:bg-blue-50 transition text-sm">
            <i class="fa-solid fa-arrow-left"></i> Lihat Status Pendaftaran
        </a>
    </div>

    <?php endif; ?>

</main>

<footer class="bg-gray-900 text-gray-400 py-12 text-sm mt-10">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo SMK IT Amal Islami" class="w-10 h-10 rounded-xl object-cover">
                    <div>
                        <p class="font-extrabold text-white text-base leading-tight">SMK IT Amal Islami</p>
                        <p class="text-gray-500 text-xs">PPDB Online 2025/2026</p>
                    </div>
                </div>
                <p class="text-gray-500 leading-relaxed text-sm">Daftarkan dirimu secara online, mudah, cepat, dan transparan bersama SMK IT Amal Islami.</p>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Alamat Sekolah</h4>
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-location-dot text-blue-400 mt-1 flex-shrink-0"></i>
                    <p class="leading-relaxed">Jl. Sindangsari Rt 01/05<br>Kel. Sindangsari, Kec. Lembursitu<br>Kota Sukabumi</p>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Hubungi Kami</h4>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-blue-400 flex-shrink-0"></i>
                        <a href="mailto:smkit.amalislami@gmail.com" class="hover:text-white transition">smkit.amalislami@gmail.com</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-brands fa-whatsapp text-green-400 flex-shrink-0"></i>
                        <a href="https://wa.me/6285817337572" target="_blank" class="hover:text-white transition">0858-1733-7572</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-6 text-center text-gray-500">
            <p>&copy; <?= date('Y') ?> SMK IT Amal Islami — PPDB Online Tahun Ajaran 2025/2026</p>
        </div>
    </div>
</footer>
</body>
</html>
