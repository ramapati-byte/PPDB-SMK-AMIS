<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$db = getDB();
$result  = null;
$error   = '';
$keyword = sanitize($_GET['no'] ?? '');

if ($keyword) {
    $stmt = $db->prepare("
        SELECT p.*, j.nama as nama_jurusan
        FROM pendaftaran p
        LEFT JOIN jurusan j ON p.pilihan_jurusan = j.kode
        WHERE p.no_pendaftaran = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if (!$result) $error = 'Nomor pendaftaran tidak ditemukan. Periksa kembali nomor Anda.';
}

$pengumuman = $db->query("SELECT * FROM pengumuman WHERE status='published' ORDER BY created_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran | PPDB SMK IT Amal Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 antialiased">

<!-- Topbar -->
<header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
    <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/ppdb/index.php" class="flex items-center gap-3">
            <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo SMK IT Amal Islami" class="w-9 h-9 rounded-xl object-cover">
            <div>
                <p class="font-extrabold text-blue-900 text-sm leading-tight">SMK IT Amal Islami</p>
                <p class="text-gray-400 text-xs">PPDB Online 2025/2026</p>
            </div>
        </a>
        <a href="/ppdb/daftar.php" class="bg-blue-900 text-white text-sm font-bold px-5 py-2 rounded-xl hover:bg-blue-800 transition">
            <i class="fa-solid fa-user-plus mr-1.5"></i>Daftar
        </a>
    </div>
</header>

<main class="max-w-3xl mx-auto px-4 py-10">

    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-blue-900 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fa-solid fa-magnifying-glass text-white text-xl"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Cek Status Pendaftaran</h1>
        <p class="text-gray-500 text-sm">Masukkan nomor pendaftaran yang Anda terima saat mendaftar.</p>
    </div>

    <!-- Form Pencarian -->
    <form method="GET" class="flex gap-3 mb-8">
        <div class="flex-1 relative">
            <i class="fa-solid fa-hashtag absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="no" value="<?= sanitize($keyword) ?>"
                   placeholder="Contoh: PPDB-2025-0001"
                   class="w-full pl-11 pr-4 py-3.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white shadow-sm font-mono tracking-wide">
        </div>
        <button type="submit" class="bg-blue-900 text-white font-bold px-6 py-3.5 rounded-xl hover:bg-blue-800 transition shadow-lg text-sm">
            Cari
        </button>
    </form>

    <?php if ($error): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-xl text-sm mb-6">
        <i class="fa-solid fa-circle-xmark text-lg"></i>
        <div>
            <p class="font-semibold"><?= sanitize($error) ?></p>
            <p class="text-red-500 text-xs mt-0.5">Format nomor: PPDB-TAHUN-XXXX, contoh: PPDB-2025-0001</p>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($result):
        [$bc, $bt] = getStatusBadge($result['status']);
        $statusStep = ['pending'=>1,'review'=>2,'accepted'=>3,'rejected'=>3][$result['status']] ?? 1;
    ?>
    <!-- Hasil -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md overflow-hidden mb-6">
        <!-- Header status -->
        <div class="bg-gradient-to-r from-blue-900 to-indigo-700 px-6 py-5 flex items-center justify-between">
            <div>
                <p class="text-blue-200 text-xs font-medium">Nomor Pendaftaran</p>
                <p class="text-white font-extrabold text-xl tracking-widest"><?= sanitize($result['no_pendaftaran']) ?></p>
            </div>
            <span class="bg-white/20 text-white text-sm font-bold px-4 py-2 rounded-xl border border-white/30">
                <?= $bt ?>
            </span>
        </div>

        <!-- Timeline -->
        <div class="px-6 py-5 border-b border-gray-100">
            <div class="flex justify-between relative">
                <div class="absolute top-4 left-8 right-8 h-0.5 bg-gray-200 z-0"></div>
                <?php
                $steps = [
                    [1, 'Diterima', 'fa-inbox'],
                    [2, 'Direview', 'fa-magnifying-glass'],
                    [3, $result['status']==='rejected' ? 'Ditolak' : 'Diterima', $result['status']==='rejected' ? 'fa-times-circle' : 'fa-check-circle'],
                ];
                foreach ($steps as [$n, $label, $icon]):
                    $done = $statusStep >= $n;
                    $isRej = $n===3 && $result['status']==='rejected';
                ?>
                <div class="flex flex-col items-center flex-1 relative z-10">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center border-2 text-sm
                        <?= $done ? ($isRej ? 'bg-red-500 border-red-500 text-white' : 'bg-blue-900 border-blue-900 text-white') : 'bg-white border-gray-300 text-gray-400' ?>">
                        <i class="fa-solid <?= $icon ?> text-xs"></i>
                    </div>
                    <p class="text-xs font-semibold mt-2 <?= $done ? ($isRej ? 'text-red-600' : 'text-blue-900') : 'text-gray-400' ?>"><?= $label ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Catatan admin -->
        <?php if ($result['catatan_admin']): ?>
        <div class="px-6 py-4 bg-amber-50 border-b border-amber-100">
            <p class="text-xs font-bold text-amber-700 mb-1"><i class="fa-solid fa-comment-dots mr-1.5"></i>Catatan dari Tim PPDB</p>
            <p class="text-sm text-amber-800"><?= nl2br(sanitize($result['catatan_admin'])) ?></p>
        </div>
        <?php endif; ?>

        <!-- Data ringkas -->
        <div class="px-6 py-5 grid sm:grid-cols-2 gap-4">
            <?php
            $items = [
                'Nama Lengkap'   => $result['nama_lengkap'],
                'Jenis Kelamin'  => $result['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan',
                'Asal Sekolah'   => $result['asal_sekolah'],
                'Jurusan Pilihan'=> ($result['pilihan_jurusan'] ?? '') . ' – ' . ($result['nama_jurusan'] ?? ''),
                'Tanggal Daftar' => date('d M Y', strtotime($result['created_at'])),
                'Terakhir Update'=> date('d M Y H:i', strtotime($result['updated_at'])),
            ];
            foreach ($items as $label => $val): ?>
            <div>
                <p class="text-xs text-gray-400"><?= $label ?></p>
                <p class="text-sm font-semibold text-gray-700"><?= sanitize($val) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <?php if ($result['status'] === 'accepted'): ?>
    <div class="bg-green-50 border border-green-200 rounded-2xl p-5 text-center">
        <i class="fa-solid fa-party-horn text-green-500 text-3xl mb-3 block"></i>
        <p class="font-bold text-green-800">Selamat! Anda dinyatakan <span class="text-green-600">DITERIMA</span></p>
        <p class="text-green-700 text-sm mt-1">Silakan datang ke sekolah untuk proses daftar ulang sesuai jadwal yang telah ditentukan.</p>
    </div>
    <?php endif; ?>

    <?php endif; ?>

    <!-- Pengumuman publik -->
    <?php if ($pengumuman): ?>
    <div class="mt-8">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-bullhorn text-amber-500"></i> Pengumuman Terbaru
        </h3>
        <div class="space-y-3">
            <?php foreach ($pengumuman as $ann): ?>
            <a href="/ppdb/pengumuman-detail.php?id=<?= $ann['id'] ?>"
               class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex gap-4 hover:border-amber-300 hover:shadow-md transition-all group block">
                <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-amber-200 transition-colors">
                    <i class="fa-solid fa-megaphone text-amber-500 text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 group-hover:text-amber-700 transition-colors"><?= sanitize($ann['judul']) ?></p>
                    <p class="text-xs text-gray-400 mt-0.5"><?= date('d M Y', strtotime($ann['created_at'])) ?></p>
                    <p class="text-xs text-gray-500 mt-1 line-clamp-2"><?= sanitize(substr($ann['isi'], 0, 120)) ?>...</p>
                </div>
                <div class="flex-shrink-0 self-center text-amber-400 group-hover:text-amber-600 transition-colors">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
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
