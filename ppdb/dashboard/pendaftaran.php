<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireLogin();
if (isAdmin()) redirect('/ppdb/admin/index.php');

$db = getDB();
$userId = $_SESSION['user_id'];

// Cek apakah sudah ada pendaftaran
$stmt = $db->prepare("SELECT * FROM pendaftaran WHERE user_id = ? LIMIT 1");
$stmt->bind_param("i", $userId); $stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

// Ambil data jurusan
$jurusan = $db->query("SELECT * FROM jurusan WHERE is_active=1")->fetch_all(MYSQLI_ASSOC);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing) {
    $fields = ['nama_lengkap','jenis_kelamin','tempat_lahir','tanggal_lahir','agama','alamat',
               'kota','provinsi','nama_ayah','nama_ibu','asal_sekolah','pilihan_jurusan'];
    foreach ($fields as $f) {
        if (empty($_POST[$f])) { $error = 'Harap lengkapi semua field yang wajib diisi.'; break; }
    }

    if (!$error) {
        // Generate nomor pendaftaran
        $year = date('Y');
        $count = $db->query("SELECT COUNT(*) as c FROM pendaftaran WHERE YEAR(created_at)=$year")->fetch_assoc()['c'] + 1;
        $noPendaftaran = 'PPDB-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $cols = "no_pendaftaran,user_id,nama_lengkap,nisn,jenis_kelamin,tempat_lahir,tanggal_lahir,agama,
                 kewarganegaraan,anak_ke,jml_saudara,alamat,rt,rw,kelurahan,kecamatan,kota,provinsi,
                 kode_pos,jarak_rumah,transportasi,no_hp_siswa,email_siswa,
                 nama_ayah,pekerjaan_ayah,pendidikan_ayah,no_hp_ayah,
                 nama_ibu,pekerjaan_ibu,pendidikan_ibu,no_hp_ibu,penghasilan_ortu,
                 asal_sekolah,alamat_asal_sekolah,nilai_rata_rata,pilihan_jurusan";

        $vals = [
            $noPendaftaran, $userId,
            ucwords(strtolower(sanitize($_POST['nama_lengkap']))), sanitize($_POST['nisn'] ?? ''),
            sanitize($_POST['jenis_kelamin']), sanitize($_POST['tempat_lahir']),
            sanitize($_POST['tanggal_lahir']), sanitize($_POST['agama']),
            sanitize($_POST['kewarganegaraan'] ?? 'Indonesia'),
            intval($_POST['anak_ke'] ?? 1), intval($_POST['jml_saudara'] ?? 0),
            sanitize($_POST['alamat']), sanitize($_POST['rt'] ?? ''), sanitize($_POST['rw'] ?? ''),
            sanitize($_POST['kelurahan'] ?? ''), sanitize($_POST['kecamatan'] ?? ''),
            sanitize($_POST['kota']), sanitize($_POST['provinsi']),
            sanitize($_POST['kode_pos'] ?? ''), sanitize($_POST['jarak_rumah'] ?? ''),
            sanitize($_POST['transportasi'] ?? ''), sanitize($_POST['no_hp_siswa'] ?? ''),
            sanitize($_POST['email_siswa'] ?? ''),
            sanitize($_POST['nama_ayah']), sanitize($_POST['pekerjaan_ayah'] ?? ''),
            sanitize($_POST['pendidikan_ayah'] ?? ''), sanitize($_POST['no_hp_ayah'] ?? ''),
            sanitize($_POST['nama_ibu']), sanitize($_POST['pekerjaan_ibu'] ?? ''),
            sanitize($_POST['pendidikan_ibu'] ?? ''), sanitize($_POST['no_hp_ibu'] ?? ''),
            sanitize($_POST['penghasilan_ortu'] ?? ''),
            sanitize($_POST['asal_sekolah']), sanitize($_POST['alamat_asal_sekolah'] ?? ''),
            floatval($_POST['nilai_rata_rata'] ?? 0),
            sanitize($_POST['pilihan_jurusan'])
        ];
        $placeholders = implode(',', array_fill(0, count($vals), '?'));
        $types = str_repeat('s', count($vals));
        $ins = $db->prepare("INSERT INTO pendaftaran ($cols) VALUES ($placeholders)");
        $ins->bind_param($types, ...$vals);
        if ($ins->execute()) {
            setFlash('success', 'Formulir pendaftaran berhasil disimpan! No. Pendaftaran: ' . $noPendaftaran);
            redirect('/ppdb/dashboard/status.php');
        } else {
            $error = 'Gagal menyimpan. Silakan coba lagi.';
        }
    }
}

$pageTitle = 'Formulir Pendaftaran';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6">
<?php if ($existing): ?>
<div class="max-w-2xl mx-auto text-center py-16">
    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fa-solid fa-circle-check text-green-500 text-4xl"></i>
    </div>
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Formulir Sudah Diisi</h2>
    <p class="text-gray-500 mb-2">No. Pendaftaran: <strong><?= sanitize($existing['no_pendaftaran']) ?></strong></p>
    <p class="text-gray-500 mb-6">Formulir pendaftaran Anda telah tersimpan. Silakan cek status pendaftaran Anda.</p>
    <a href="/ppdb/dashboard/status.php" class="inline-flex items-center gap-2 bg-blue-900 text-white font-bold py-2.5 px-6 rounded-xl hover:bg-blue-800 transition">
        <i class="fa-solid fa-clock-rotate-left"></i> Lihat Status Pendaftaran
    </a>
</div>
<?php else: ?>

<?php if ($error): ?>
<div class="max-w-4xl mx-auto mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
    <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
</div>
<?php endif; ?>

<form method="POST" class="max-w-4xl mx-auto space-y-6">
    <!-- Section helper -->
    <?php function section($title, $icon) {
        echo '<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">';
        echo '<div class="bg-gradient-to-r from-blue-900 to-indigo-700 px-6 py-4 flex items-center gap-3">';
        echo '<i class="fa-solid fa-'.$icon.' text-white"></i>';
        echo '<h3 class="text-white font-bold">'.$title.'</h3></div>';
        echo '<div class="p-6">';
    }
    function endSection() { echo '</div></div>'; }
    function field($label, $name, $type='text', $required=true, $value='', $extra='') {
        $req = $required ? '<span class="text-red-500">*</span>' : '';
        echo "<div>";
        echo "<label class='block text-sm font-semibold text-gray-700 mb-1.5'>$label $req</label>";
        $val = htmlspecialchars($value);
        $req_attr = $required ? 'required' : '';
        echo "<input type='$type' name='$name' value='$val' $req_attr $extra
               class='w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition'>";
        echo "</div>";
    }
    ?>

    <!-- Data Diri -->
    <?php section('Data Diri Siswa', 'user'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <?php field('Nama Lengkap', 'nama_lengkap', 'text', true, $_SESSION['nama'] ?? ''); ?>
        <?php field('NISN', 'nisn', 'text', false); ?>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
            <select name="jenis_kelamin" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Agama <span class="text-red-500">*</span></label>
            <select name="agama" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
                <option value="">-- Pilih --</option>
                <?php foreach (['Islam','Kristen Protestan','Kristen Katolik','Hindu','Budha','Konghucu'] as $ag): ?>
                <option value="<?= $ag ?>"><?= $ag ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php field('Tempat Lahir', 'tempat_lahir'); ?>
        <?php field('Tanggal Lahir', 'tanggal_lahir', 'date'); ?>
        <?php field('Anak Ke-', 'anak_ke', 'number', false, '1', 'min="1"'); ?>
        <?php field('Jml. Saudara', 'jml_saudara', 'number', false, '0', 'min="0"'); ?>
        <?php field('No. HP Siswa', 'no_hp_siswa', 'text', false); ?>
        <?php field('Email Siswa', 'email_siswa', 'email', false); ?>
    </div>
    <?php endSection(); ?>

    <!-- Alamat -->
    <?php section('Alamat Domisili', 'location-dot'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
            <textarea name="alamat" required rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition resize-none"></textarea>
        </div>
        <?php field('RT', 'rt', 'text', false); field('RW', 'rw', 'text', false);
              field('Kelurahan', 'kelurahan', 'text', false); field('Kecamatan', 'kecamatan', 'text', false);
              field('Kota/Kabupaten', 'kota'); field('Provinsi', 'provinsi');
              field('Kode Pos', 'kode_pos', 'text', false); field('Jarak dari Sekolah', 'jarak_rumah', 'text', false, '', 'placeholder="contoh: 5 km"'); ?>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Transportasi</label>
            <select name="transportasi" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
                <option value="">-- Pilih --</option>
                <?php foreach (['Jalan Kaki','Sepeda','Sepeda Motor','Kendaraan Pribadi','Angkutan Umum','Lainnya'] as $t): ?>
                <option value="<?= $t ?>"><?= $t ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <?php endSection(); ?>

    <!-- Orang Tua -->
    <?php section('Data Orang Tua / Wali', 'users'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2"><p class="text-xs font-bold text-blue-800 uppercase tracking-wide bg-blue-50 px-3 py-2 rounded-lg">Ayah</p></div>
        <?php field('Nama Ayah', 'nama_ayah'); field('Pekerjaan Ayah', 'pekerjaan_ayah', 'text', false);
              field('Pendidikan Terakhir Ayah', 'pendidikan_ayah', 'text', false); field('No. HP Ayah', 'no_hp_ayah', 'text', false); ?>
        <div class="sm:col-span-2"><p class="text-xs font-bold text-pink-800 uppercase tracking-wide bg-pink-50 px-3 py-2 rounded-lg">Ibu</p></div>
        <?php field('Nama Ibu', 'nama_ibu'); field('Pekerjaan Ibu', 'pekerjaan_ibu', 'text', false);
              field('Pendidikan Terakhir Ibu', 'pendidikan_ibu', 'text', false); field('No. HP Ibu', 'no_hp_ibu', 'text', false); ?>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Penghasilan Orang Tua</label>
            <select name="penghasilan_ortu" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
                <option value="">-- Pilih --</option>
                <?php foreach (['< Rp 1.000.000','Rp 1.000.000 - Rp 3.000.000','Rp 3.000.000 - Rp 5.000.000','> Rp 5.000.000'] as $p): ?>
                <option value="<?= $p ?>"><?= $p ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <?php endSection(); ?>

    <!-- Asal Sekolah & Jurusan -->
    <?php section('Asal Sekolah & Pilihan Jurusan', 'school'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <?php field('Nama Sekolah Asal', 'asal_sekolah'); ?>
        <?php field('Nilai Rata-rata Rapor', 'nilai_rata_rata', 'number', false, '', 'min="0" max="100" step="0.01" placeholder="0.00"'); ?>
        <div class="sm:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Sekolah Asal</label>
            <input type="text" name="alamat_asal_sekolah" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pilihan Jurusan <span class="text-red-500">*</span></label>
            <div class="grid sm:grid-cols-2 gap-3 mt-1">
                <?php foreach ($jurusan as $j): ?>
                <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                    <input type="radio" name="pilihan_jurusan" value="<?= $j['kode'] ?>" required class="text-blue-600">
                    <div>
                        <p class="text-sm font-semibold text-gray-800"><?= sanitize($j['kode']) ?></p>
                        <p class="text-xs text-gray-500"><?= sanitize($j['nama']) ?></p>
                    </div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endSection(); ?>

    <div class="flex gap-3 justify-end">
        <a href="/ppdb/dashboard/index.php" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Batal</a>
        <button type="submit" class="px-8 py-2.5 bg-blue-900 text-white rounded-xl text-sm font-bold hover:bg-blue-800 transition shadow-lg">
            <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Pendaftaran
        </button>
    </div>
</form>
<?php endif; ?>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
