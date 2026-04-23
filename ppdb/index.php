<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$db      = getDB();
$jurusan = $db->query("SELECT * FROM jurusan WHERE is_active=1 ORDER BY kode")->fetch_all(MYSQLI_ASSOC);
$jadwal  = $db->query("SELECT * FROM jadwal_ppdb WHERE is_active=1 ORDER BY tanggal_mulai")->fetch_all(MYSQLI_ASSOC);

$palette = [
    'RPL'    => ['from-blue-600 to-blue-800',    'fa-code'],
    'DKV'    => ['from-pink-500 to-rose-700',     'fa-pen-nib'],
    'TKJ'    => ['from-purple-600 to-purple-800', 'fa-network-wired'],
    'IPA'    => ['from-cyan-600 to-teal-700',     'fa-flask'],
    'IPS'    => ['from-green-600 to-green-800',   'fa-earth-asia'],
    'BAHASA' => ['from-amber-500 to-orange-600',  'fa-book-open'],
    'AKL'    => ['from-indigo-600 to-indigo-800', 'fa-calculator'],
    'OTKP'   => ['from-slate-600 to-slate-800',   'fa-briefcase'],
    'BDP'    => ['from-emerald-600 to-teal-800',  'fa-store'],
];
$default = ['from-gray-600 to-gray-800', 'fa-graduation-cap'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online SMK IT Amal Islami 2025/2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); }
        .card-float { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased">

    <nav class="fixed top-0 w-full z-50 bg-white/90 backdrop-blur border-b border-gray-100 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo SMK IT Amal Islami" class="w-9 h-9 rounded-xl object-cover">
                <div>
                    <p class="font-extrabold text-blue-900 text-sm leading-tight">SMK IT Amal Islami</p>
                    <p class="text-gray-400 text-xs">PPDB Online 2025/2026</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="/ppdb/cek-status.php" class="text-sm font-semibold text-gray-600 hover:text-blue-900 transition hidden sm:block">
                    <i class="fa-solid fa-magnifying-glass mr-1.5"></i>Cek Status
                </a>
                <a href="/ppdb/daftar.php" class="bg-blue-900 text-white text-sm font-bold px-5 py-2 rounded-xl hover:bg-blue-800 transition shadow-lg">
                    <i class="fa-solid fa-user-plus mr-1.5"></i>Daftar Sekarang
                </a>
            </div>
        </div>
    </nav>

    <section class="hero-gradient min-h-screen flex items-center pt-16 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        <div class="absolute top-20 right-10 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl"></div>
        <div class="max-w-6xl mx-auto px-6 py-20 grid lg:grid-cols-2 gap-12 items-center relative">
            <div>
                <span class="inline-flex items-center gap-2 bg-white/10 text-blue-200 text-xs font-semibold px-4 py-2 rounded-full border border-white/20 mb-6">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                    Pendaftaran Dibuka — 1 Jun s/d 30 Jun 2025
                </span>
                <h1 class="text-4xl lg:text-5xl font-black text-white leading-tight mb-5">
                    Selamat Datang di<br><span class="text-blue-300">PPDB Online</span><br>SMK IT Amal Islami
                </h1>
                <p class="text-blue-200 text-lg leading-relaxed mb-8">
                    Daftarkan dirimu secara online, mudah, cepat, dan transparan. Raih masa depan cerah bersama kami di Tahun Ajaran 2025/2026.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="/ppdb/daftar.php" class="flex items-center gap-2 bg-white text-blue-900 font-extrabold px-7 py-3.5 rounded-2xl hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm">
                        <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="/ppdb/cek-status.php" class="flex items-center gap-2 bg-white/10 border border-white/30 text-white font-bold px-7 py-3.5 rounded-2xl hover:bg-white/20 transition text-sm">
                        <i class="fa-solid fa-magnifying-glass"></i> Cek Status
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex flex-col gap-4">
                <?php
                $cardIcons = ['fa-calendar-check','fa-file-magnifying-glass','fa-megaphone'];
                $cardBgs   = ['bg-white','bg-blue-50','bg-indigo-50'];
                $today     = date('Y-m-d');
                foreach (array_slice($jadwal, 0, 3) as $idx => $j):
                    $isNow = $today >= $j['tanggal_mulai'] && $today <= $j['tanggal_selesai'];
                ?>
                <div class="flex items-center gap-4 <?= $cardBgs[$idx] ?> rounded-2xl p-4 shadow-xl <?= $idx===0?'card-float':'' ?>" style="animation-delay:<?= $idx*0.4 ?>s">
                    <div class="w-10 h-10 bg-blue-900 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid <?= $cardIcons[$idx] ?> text-white text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <p class="font-bold text-gray-800 text-sm truncate"><?= sanitize($j['nama_tahap']) ?></p>
                            <?php if ($isNow): ?><span class="text-xs bg-green-100 text-green-700 font-bold px-2 py-0.5 rounded-full flex-shrink-0">Aktif</span><?php endif; ?>
                        </div>
                        <p class="text-gray-500 text-xs mt-0.5">
                            <?= formatTanggal($j['tanggal_mulai']) ?><?= $j['tanggal_mulai'] !== $j['tanggal_selesai'] ? ' – '.formatTanggal($j['tanggal_selesai']) : '' ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Kenapa Daftar Online?</h2>
            <p class="text-gray-500">Lebih mudah, lebih cepat, lebih transparan.</p>
        </div>
        <div class="max-w-6xl mx-auto px-6 grid sm:grid-cols-3 gap-6">
            <?php foreach ([
                ['fa-laptop',          'Daftar dari Mana Saja',   'Tidak perlu datang ke sekolah. Isi formulir dari rumah kapan pun.', 'bg-blue-50 text-blue-600'],
                ['fa-clock-rotate-left','Pantau Status Real-time', 'Cek perkembangan pendaftaran dan hasil seleksi secara langsung.',   'bg-green-50 text-green-600'],
                ['fa-shield-halved',   'Data Aman & Terjamin',    'Data pendaftar dijaga keamanannya oleh sistem kami.',               'bg-indigo-50 text-indigo-600'],
            ] as [$icon, $title, $desc, $cls]): ?>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all">
                <div class="w-12 h-12 <?= $cls ?> rounded-xl flex items-center justify-center mb-4">
                    <i class="fa-solid <?= $icon ?> text-xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2"><?= $title ?></h3>
                <p class="text-gray-500 text-sm leading-relaxed"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if (!empty($jurusan)): ?>
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Program Keahlian</h2>
            <p class="text-gray-500">Tersedia <?= count($jurusan) ?> program keahlian unggulan</p>
        </div>
        <div class="max-w-4xl mx-auto px-6 grid sm:grid-cols-2 gap-5">
            <?php foreach ($jurusan as $j):
                [$grad, $icon] = $palette[strtoupper($j['kode'])] ?? $default;
            ?>
            <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br <?= $grad ?> text-white p-6 hover:scale-[1.02] transition-transform shadow-lg">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid <?= $icon ?> text-white text-xl"></i>
                        </div>
                        <span class="text-white/70 text-xs font-bold bg-white/10 px-3 py-1 rounded-full">Kuota <?= intval($j['kuota']) ?></span>
                    </div>
                    <span class="text-white/70 text-xs font-bold uppercase tracking-wide"><?= sanitize($j['kode']) ?></span>
                    <h3 class="text-lg font-extrabold mt-1 mb-2"><?= sanitize($j['nama']) ?></h3>
                    <?php if ($j['deskripsi']): ?>
                    <p class="text-white/70 text-sm leading-relaxed"><?= sanitize($j['deskripsi']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($jadwal)): ?>
    <section class="py-20 bg-gray-50">
        <div class="max-w-3xl mx-auto px-6 text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Jadwal PPDB</h2>
            <p class="text-gray-500">Tahun Ajaran 2025/2026</p>
        </div>
        <div class="max-w-3xl mx-auto px-6 space-y-3">
            <?php
            $today = date('Y-m-d');
            foreach ($jadwal as $idx => $j):
                $isNow  = $today >= $j['tanggal_mulai'] && $today <= $j['tanggal_selesai'];
                $isPast = $today > $j['tanggal_selesai'];
            ?>
            <div class="flex gap-4 items-start bg-white rounded-2xl border <?= $isNow ? 'border-blue-300 shadow-md' : 'border-gray-100 shadow-sm' ?> px-5 py-4 <?= $isPast ? 'opacity-50' : '' ?>">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 font-bold text-sm <?= $isNow ? 'bg-blue-600 text-white' : ($isPast ? 'bg-gray-200 text-gray-400' : 'bg-gray-100 text-gray-500') ?>">
                    <?= $idx + 1 ?>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="font-bold text-gray-800 text-sm"><?= sanitize($j['nama_tahap']) ?></p>
                        <?php if ($isNow): ?><span class="text-xs bg-blue-100 text-blue-700 font-bold px-2.5 py-0.5 rounded-full">Sedang Berlangsung</span><?php endif; ?>
                        <?php if ($isPast): ?><span class="text-xs bg-gray-100 text-gray-400 font-medium px-2.5 py-0.5 rounded-full">Selesai</span><?php endif; ?>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <?= formatTanggal($j['tanggal_mulai']) ?><?= $j['tanggal_mulai'] !== $j['tanggal_selesai'] ? ' – '.formatTanggal($j['tanggal_selesai']) : '' ?>
                    </p>
                    <?php if ($j['keterangan']): ?>
                    <p class="text-xs text-gray-500 mt-1"><?= sanitize($j['keterangan']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="py-20 bg-gradient-to-r from-blue-900 to-indigo-800 text-white text-center">
        <div class="max-w-2xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold mb-4">Siap Bergabung Bersama Kami?</h2>
            <p class="text-blue-200 text-lg mb-8">Jangan lewatkan kesempatan ini. Daftar sekarang sebelum kuota terpenuhi!</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/ppdb/daftar.php" class="inline-flex items-center gap-3 bg-white text-blue-900 font-extrabold px-10 py-4 rounded-2xl hover:shadow-2xl hover:-translate-y-1 transition-all text-base">
                    <i class="fa-solid fa-rocket"></i> Mulai Pendaftaran
                </a>
                <a href="/ppdb/cek-status.php" class="inline-flex items-center gap-3 bg-white/10 border border-white/30 text-white font-bold px-8 py-4 rounded-2xl hover:bg-white/20 transition text-base">
                    <i class="fa-solid fa-magnifying-glass"></i> Cek Status
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-400 py-12 text-sm">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                <!-- Branding -->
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

                <!-- Alamat Sekolah -->
                <div>
                    <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">Alamat Sekolah</h4>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-blue-400 mt-1 flex-shrink-0"></i>
                        <p class="leading-relaxed">Jl. Sindangsari Rt 01/05<br>Kel. Sindangsari, Kec. Lembursitu<br>Kota Sukabumi</p>
                    </div>
                </div>

                <!-- Kontak -->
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
