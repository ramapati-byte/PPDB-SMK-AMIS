<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';


$db     = getDB();
$jadwal = $db->query("SELECT * FROM jadwal_ppdb WHERE is_active=1 ORDER BY tanggal_mulai")->fetch_all(MYSQLI_ASSOC);

$error         = '';
$success       = false;
$noPendaftaran = '';

// Jurusan tetap: RPL dan DKV
$jurusanList = [
    'RPL' => 'Rekayasa Perangkat Lunak',
    'DKV' => 'Desain Komunikasi Visual',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $wajib = [
        'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'alamat', 'kota', 'provinsi',
        'nama_ayah', 'nama_ibu', 'asal_sekolah', 'pilihan_jurusan',
    ];
    foreach ($wajib as $f) {
        if (empty($_POST[$f])) {
            $error = 'Harap lengkapi semua field yang wajib diisi (bertanda *).';
            break;
        }
    }

    if (!$error && !array_key_exists(sanitize($_POST['pilihan_jurusan']), $jurusanList)) {
        $error = 'Pilihan jurusan tidak valid.';
    }

    if (!$error) {
        $year          = date('Y');
        $count         = $db->query("SELECT COUNT(*) as c FROM pendaftaran WHERE YEAR(created_at)=$year")->fetch_assoc()['c'] + 1;
        $noPendaftaran = 'PPDB-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        $cols = "no_pendaftaran, user_id,
                 nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir,
                 kewarganegaraan, anak_ke, jml_saudara,
                 alamat, rt, rw, kelurahan, kecamatan, kota, provinsi,
                 no_hp_siswa, email_siswa,
                 nama_ayah, pekerjaan_ayah, no_hp_ayah,
                 nama_ibu, pekerjaan_ibu, no_hp_ibu, penghasilan_ortu,
                 asal_sekolah, alamat_asal_sekolah,
                 pilihan_jurusan";

        $vals = [
            $noPendaftaran,
            null,
            ucwords(strtolower(sanitize($_POST['nama_lengkap']))),
            sanitize($_POST['nisn'] ?? ''),
            sanitize($_POST['jenis_kelamin']),
            sanitize($_POST['tempat_lahir']),
            sanitize($_POST['tanggal_lahir']),
            'Indonesia',
            intval($_POST['anak_ke']     ?? 1),
            intval($_POST['jml_saudara'] ?? 0),
            sanitize($_POST['alamat']),
            sanitize($_POST['rt']        ?? ''),
            sanitize($_POST['rw']        ?? ''),
            sanitize($_POST['kelurahan'] ?? ''),
            sanitize($_POST['kecamatan'] ?? ''),
            sanitize($_POST['kota']),
            sanitize($_POST['provinsi']),
            sanitize($_POST['no_hp_siswa']  ?? ''),
            sanitize($_POST['email_siswa']  ?? ''),
            sanitize($_POST['nama_ayah']),
            sanitize($_POST['pekerjaan_ayah']  ?? ''),
            sanitize($_POST['no_hp_ayah']      ?? ''),
            sanitize($_POST['nama_ibu']),
            sanitize($_POST['pekerjaan_ibu']   ?? ''),
            sanitize($_POST['no_hp_ibu']       ?? ''),
            sanitize($_POST['penghasilan_ortu'] ?? ''),
            sanitize($_POST['asal_sekolah']),
            sanitize($_POST['alamat_asal_sekolah'] ?? ''),
            sanitize($_POST['pilihan_jurusan']),
        ];

        $placeholders = implode(',', array_fill(0, count($vals), '?'));
        $types        = 'si' . str_repeat('s', count($vals) - 2);

        $ins = $db->prepare("INSERT INTO pendaftaran ($cols) VALUES ($placeholders)");
        $ins->bind_param($types, ...$vals);

        if ($ins->execute()) {
            $success = true;
        } else {
            $error = 'Gagal menyimpan data. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran | PPDB SMK IT Amal Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }</script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 antialiased">

<!-- Topbar -->
<header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
    <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/ppdb/index.php" class="flex items-center gap-3">
            <img src="/ppdb/assets/favicon_io/android-chrome-192x192.png" alt="Logo SMK IT Amal Islami" class="w-9 h-9 rounded-xl object-cover">
            <div>
                <p class="font-extrabold text-blue-900 text-sm leading-tight">SMK IT Amal Islami</p>
                <p class="text-gray-400 text-xs">PPDB Online 2025/2026</p>
            </div>
        </a>
        <a href="/ppdb/cek-status.php" class="flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-blue-900 transition">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span class="hidden sm:inline">Cek Status</span>
        </a>
    </div>
</header>

<main class="max-w-4xl mx-auto px-4 py-8">

<?php if ($success): ?>
<!-- ── Sukses ───────────────────────────────────────────── -->
<div class="max-w-xl mx-auto text-center py-8">
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
        <i class="fa-solid fa-circle-check text-green-500 text-5xl"></i>
    </div>
    <h2 class="text-2xl font-extrabold text-gray-900 mb-2">Pendaftaran Berhasil!</h2>
    <p class="text-gray-500 text-sm mb-7">
        Formulir Anda telah diterima. Catat nomor pendaftaran berikut untuk memantau status Anda.
    </p>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-md divide-y divide-gray-100 mb-6 text-left">
        <div class="flex items-center justify-between px-6 py-4">
            <span class="text-sm text-gray-500">Nomor Pendaftaran</span>
            <span class="font-extrabold text-blue-900 text-lg tracking-widest font-mono">
                <?= sanitize($noPendaftaran) ?>
            </span>
        </div>
        <div class="flex items-center justify-between px-6 py-4">
            <span class="text-sm text-gray-500">Status</span>
            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full">
                Menunggu Verifikasi
            </span>
        </div>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mb-7 text-left">
        <h4 class="font-bold text-amber-800 flex items-center gap-2 mb-2 text-sm">
            <i class="fa-solid fa-triangle-exclamation"></i> Simpan Nomor Pendaftaran Anda
        </h4>
        <p class="text-sm text-amber-700">
            Gunakan nomor <strong><?= sanitize($noPendaftaran) ?></strong> untuk memantau status
            pendaftaran Anda kapan saja.
        </p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="/ppdb/cek-status.php?no=<?= urlencode($noPendaftaran) ?>"
           class="flex items-center justify-center gap-2 bg-blue-900 text-white font-bold py-3 px-7 rounded-xl hover:bg-blue-800 transition shadow-lg text-sm">
            <i class="fa-solid fa-magnifying-glass"></i> Cek Status Sekarang
        </a>
        <a href="/ppdb/index.php"
           class="flex items-center justify-center gap-2 border border-gray-200 text-gray-600 font-semibold py-3 px-7 rounded-xl hover:bg-gray-50 transition text-sm">
            Kembali ke Beranda
        </a>
    </div>
</div>

<?php else: ?>
<!-- ── Form ──────────────────────────────────────────────── -->

<div class="text-center mb-8">
    <h1 class="text-2xl lg:text-3xl font-extrabold text-gray-900 mb-2">Formulir Pendaftaran PPDB</h1>
    <p class="text-gray-500 text-sm">Tahun Ajaran 2025/2026 · SMK IT Amal Islami</p>
</div>

<?php if ($jadwal): ?>
<div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6 flex flex-wrap gap-x-6 gap-y-1.5">
    <?php foreach ($jadwal as $j):
        $isNow = date('Y-m-d') >= $j['tanggal_mulai'] && date('Y-m-d') <= $j['tanggal_selesai']; ?>
    <div class="flex items-center gap-1.5 text-xs <?= $isNow ? 'text-blue-800 font-bold' : 'text-blue-500' ?>">
        <?php if ($isNow): ?>
            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse inline-block"></span>
        <?php endif; ?>
        <?= sanitize($j['nama_tahap']) ?>:
        <?= formatTanggal($j['tanggal_mulai']) ?>
        <?= $j['tanggal_mulai'] !== $j['tanggal_selesai'] ? ' – '.formatTanggal($j['tanggal_selesai']) : '' ?>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-sm mb-6">
    <i class="fa-solid fa-triangle-exclamation flex-shrink-0"></i>
    <?= sanitize($error) ?>
</div>
<?php endif; ?>

<form method="POST" class="space-y-5">

<?php
/* ── helper: section wrapper ── */
function sec(string $title, string $icon): void {
    echo '<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">';
    echo '<div class="bg-gradient-to-r from-blue-900 to-indigo-700 px-6 py-4 flex items-center gap-3">';
    echo '<i class="fa-solid fa-'.$icon.' text-white text-sm"></i>';
    echo '<h3 class="text-white font-bold text-sm">'.$title.'</h3>';
    echo '</div><div class="p-6">';
}
function endsec(): void { echo '</div></div>'; }

/* ── helper: text input ── */
function inp(string $label, string $name, string $type = 'text', bool $req = true, string $extra = ''): void {
    $val  = htmlspecialchars($_POST[$name] ?? '');
    $star = $req ? '<span class="text-red-500">*</span>' : '';
    $ra   = $req ? 'required' : '';
    echo "<div>
            <label class='block text-sm font-semibold text-gray-700 mb-1.5'>$label $star</label>
            <input type='$type' name='$name' value='$val' $ra $extra
                   class='w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-500
                          bg-gray-50 hover:bg-white transition'>
          </div>";
}
?>

    <!-- ① Data Diri -->
    <?php sec('Data Diri Calon Siswa', 'user'); ?>
    <div class="grid sm:grid-cols-2 gap-4">

        <?php inp('Nama Lengkap', 'nama_lengkap'); ?>
        <?php inp('NISN', 'nisn', 'text', false); ?>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Jenis Kelamin <span class="text-red-500">*</span>
            </label>
            <select name="jenis_kelamin" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           bg-gray-50 hover:bg-white transition">
                <option value="">-- Pilih --</option>
                <option value="L" <?= ($_POST['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= ($_POST['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>

        <?php inp('Tempat Lahir',   'tempat_lahir'); ?>
        <?php inp('Tanggal Lahir',  'tanggal_lahir', 'date'); ?>
        <?php
        $ake = htmlspecialchars($_POST['anak_ke']     ?? '1');
        $sdr = htmlspecialchars($_POST['jml_saudara'] ?? '0');
        inp('Anak Ke-',       'anak_ke',      'number', false, "min='1' value='$ake'");
        inp('Jumlah Saudara', 'jml_saudara',  'number', false, "min='0' value='$sdr'");
        ?>
        <?php inp('No. HP / WA', 'no_hp_siswa', 'text',  false); ?>
        <?php inp('Email',       'email_siswa', 'email', false); ?>

    </div>
    <?php endsec(); ?>

    <!-- ② Alamat -->
    <?php sec('Alamat Domisili', 'location-dot'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Alamat Lengkap <span class="text-red-500">*</span>
            </label>
            <textarea name="alamat" required rows="2"
                      class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                             focus:outline-none focus:ring-2 focus:ring-blue-500
                             bg-gray-50 hover:bg-white transition resize-none"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
        </div>
        <?php
        inp('RT',               'rt',        'text', false);
        inp('RW',               'rw',        'text', false);
        inp('Kelurahan / Desa', 'kelurahan', 'text', false);
        inp('Kecamatan',        'kecamatan', 'text', false);
        inp('Kota / Kabupaten', 'kota');
        inp('Provinsi',         'provinsi');
        ?>
    </div>
    <?php endsec(); ?>

    <!-- ③ Orang Tua / Wali -->
    <?php sec('Data Orang Tua / Wali', 'users'); ?>
    <div class="grid sm:grid-cols-2 gap-4">

        <div class="sm:col-span-2">
            <p class="text-xs font-bold text-blue-800 uppercase tracking-wide bg-blue-50 px-3 py-2 rounded-lg">Ayah</p>
        </div>
        <?php
        inp('Nama Ayah',           'nama_ayah');
        inp('Pekerjaan Ayah',      'pekerjaan_ayah',  'text', false);
        inp('No. HP Ayah',         'no_hp_ayah',      'text', false);
        ?>

        <div class="sm:col-span-2">
            <p class="text-xs font-bold text-pink-800 uppercase tracking-wide bg-pink-50 px-3 py-2 rounded-lg">Ibu</p>
        </div>
        <?php
        inp('Nama Ibu',            'nama_ibu');
        inp('Pekerjaan Ibu',       'pekerjaan_ibu',  'text', false);
        inp('No. HP Ibu',          'no_hp_ibu',      'text', false);
        ?>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Penghasilan Gabungan</label>
            <select name="penghasilan_ortu"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           bg-gray-50 hover:bg-white transition">
                <option value="">-- Pilih --</option>
                <?php foreach (['< Rp 1.000.000','Rp 1.000.000 – Rp 3.000.000','Rp 3.000.000 – Rp 5.000.000','> Rp 5.000.000'] as $p): ?>
                <option value="<?= $p ?>" <?= ($_POST['penghasilan_ortu'] ?? '') === $p ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>
        </div>

    </div>
    <?php endsec(); ?>

    <!-- ④ Asal Sekolah & Jurusan -->
    <?php sec('Asal Sekolah &amp; Pilihan Jurusan', 'school'); ?>
    <div class="space-y-4">

        <div class="grid sm:grid-cols-2 gap-4">
            <?php inp('Nama Sekolah Asal',    'asal_sekolah'); ?>
            <?php inp('Alamat Sekolah Asal',  'alamat_asal_sekolah', 'text', false); ?>
        </div>

        <!-- Pilihan Jurusan -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-3">
                Pilihan Jurusan <span class="text-red-500">*</span>
            </label>
            <div class="grid sm:grid-cols-2 gap-4">

                <?php
                $selectedJurusan = $_POST['pilihan_jurusan'] ?? '';
                $cards = [
                    'RPL' => [
                        'nama'  => 'Rekayasa Perangkat Lunak',
                        'desc'  => 'Pemrograman, pengembangan aplikasi & sistem informasi',
                        'icon'  => 'fa-laptop-code',
                        'color' => 'blue',
                    ],
                    'DKV' => [
                        'nama'  => 'Desain Komunikasi Visual',
                        'desc'  => 'Desain grafis, ilustrasi & media komunikasi visual',
                        'icon'  => 'fa-pen-nib',
                        'color' => 'purple',
                    ],
                ];
                foreach ($cards as $kode => $info):
                    $c       = $info['color'];
                    $checked = $selectedJurusan === $kode;
                ?>
                <label id="card-<?= $kode ?>"
                       class="relative flex gap-4 p-4 border-2 rounded-2xl cursor-pointer transition-all
                              hover:border-<?= $c ?>-400 hover:bg-<?= $c ?>-50
                              <?= $checked ? "border-{$c}-600 bg-{$c}-50" : 'border-gray-200 bg-white' ?>">

                    <input type="radio" name="pilihan_jurusan" value="<?= $kode ?>" required
                           <?= $checked ? 'checked' : '' ?> class="sr-only">

                    <div class="w-12 h-12 bg-<?= $c ?>-100 text-<?= $c ?>-700 rounded-xl
                                flex items-center justify-center flex-shrink-0 text-xl">
                        <i class="fa-solid <?= $info['icon'] ?>"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-900 text-sm"><?= $kode ?></p>
                        <p class="text-xs text-gray-500 mt-0.5 font-medium"><?= $info['nama'] ?></p>
                        <p class="text-xs text-gray-400 mt-1"><?= $info['desc'] ?></p>
                    </div>

                    <!-- Dot indikator -->
                    <div id="dot-<?= $kode ?>"
                         class="absolute top-3 right-3 w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition-all
                                <?= $checked ? "bg-{$c}-600 border-{$c}-600" : 'border-gray-300 bg-white' ?>">
                        <?php if ($checked): ?>
                        <i class="fa-solid fa-check text-white text-xs"></i>
                        <?php endif; ?>
                    </div>
                </label>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
    <?php endsec(); ?>

    <!-- Persetujuan & Kirim -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-start gap-3 mb-5">
            <input type="checkbox" id="agree" required
                   class="mt-0.5 w-4 h-4 text-blue-600 border-gray-300 rounded flex-shrink-0 cursor-pointer">
            <label for="agree" class="text-sm text-gray-600 cursor-pointer leading-relaxed">
                Saya menyatakan bahwa seluruh data yang diisi adalah
                <strong class="text-gray-800">benar dan dapat dipertanggungjawabkan</strong>.
                Data palsu dapat mengakibatkan pembatalan pendaftaran.
            </label>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="submit"
                    class="flex-1 flex items-center justify-center gap-2 bg-blue-900 text-white
                           font-bold py-3.5 rounded-xl hover:bg-blue-800 active:scale-[.98]
                           transition shadow-lg text-sm">
                <i class="fa-solid fa-paper-plane"></i> Kirim Formulir Pendaftaran
            </button>
            <a href="/ppdb/index.php"
               class="flex items-center justify-center gap-2 border border-gray-300 text-gray-600
                      font-semibold py-3.5 px-6 rounded-xl hover:bg-gray-50 transition text-sm">
                Batal
            </a>
        </div>
    </div>

</form>
<?php endif; ?>
</main>

<footer class="bg-gray-900 text-gray-400 py-12 text-sm mt-12">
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

<script>
// Interaktivitas kartu jurusan
const colorMap = { RPL: 'blue', DKV: 'purple' };

document.querySelectorAll('input[name="pilihan_jurusan"]').forEach(radio => {
    radio.addEventListener('change', () => {
        Object.keys(colorMap).forEach(kode => {
            const card = document.getElementById('card-' + kode);
            const dot  = document.getElementById('dot-'  + kode);
            const c    = colorMap[kode];
            const active = radio.value === kode && radio.checked;

            // Card border & bg
            card.classList.toggle(`border-${c}-600`, active);
            card.classList.toggle(`bg-${c}-50`,      active);
            card.classList.toggle('border-gray-200',  !active);
            card.classList.toggle('bg-white',          !active);

            // Dot
            dot.classList.toggle(`bg-${c}-600`,     active);
            dot.classList.toggle(`border-${c}-600`, active);
            dot.classList.toggle('border-gray-300',  !active);
            dot.classList.toggle('bg-white',          !active);
            dot.innerHTML = active ? '<i class="fa-solid fa-check text-white text-xs"></i>' : '';
        });
    });
});
</script>
</body>
</html>
