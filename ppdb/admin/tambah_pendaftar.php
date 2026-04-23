<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db      = getDB();
$jurusan = $db->query("SELECT * FROM jurusan WHERE is_active=1 ORDER BY kode")->fetch_all(MYSQLI_ASSOC);
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $wajib = ['nama_lengkap','jenis_kelamin','tempat_lahir','tanggal_lahir','agama',
              'alamat','kota','provinsi','nama_ayah','nama_ibu','asal_sekolah','pilihan_jurusan'];
    foreach ($wajib as $f) {
        if (empty($_POST[$f])) { $error = 'Harap lengkapi semua field wajib (bertanda *).'; break; }
    }
    if (!$error) {
        $year          = date('Y');
        $count         = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE YEAR(created_at)=$year")->fetch_row()[0] + 1;
        $noPendaftaran = 'PPDB-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $cols = "no_pendaftaran, user_id, nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir,
                 agama, kewarganegaraan, anak_ke, jml_saudara, alamat, rt, rw, kelurahan, kecamatan,
                 kota, provinsi, jarak_rumah, transportasi, no_hp_siswa, email_siswa,
                 nama_ayah, pekerjaan_ayah, no_hp_ayah,
                 nama_ibu, pekerjaan_ibu, no_hp_ibu, penghasilan_ortu,
                 asal_sekolah, alamat_asal_sekolah, pilihan_jurusan, status";

        $status = sanitize($_POST['status'] ?? 'pending');
        $vals = [
            $noPendaftaran, null,
            ucwords(strtolower(sanitize($_POST['nama_lengkap']))),   sanitize($_POST['nisn'] ?? ''),
            sanitize($_POST['jenis_kelamin']),  sanitize($_POST['tempat_lahir']),
            sanitize($_POST['tanggal_lahir']),  sanitize($_POST['agama']),
            sanitize($_POST['kewarganegaraan'] ?? 'Indonesia'),
            intval($_POST['anak_ke'] ?? 1),     intval($_POST['jml_saudara'] ?? 0),
            sanitize($_POST['alamat']),
            sanitize($_POST['rt'] ?? ''),       sanitize($_POST['rw'] ?? ''),
            sanitize($_POST['kelurahan'] ?? ''),sanitize($_POST['kecamatan'] ?? ''),
            sanitize($_POST['kota']),           sanitize($_POST['provinsi']),
            sanitize($_POST['jarak_rumah'] ?? ''), sanitize($_POST['transportasi'] ?? ''),
            sanitize($_POST['no_hp_siswa'] ?? ''), sanitize($_POST['email_siswa'] ?? ''),
            sanitize($_POST['nama_ayah']),      sanitize($_POST['pekerjaan_ayah'] ?? ''),
            sanitize($_POST['no_hp_ayah'] ?? ''),
            sanitize($_POST['nama_ibu']),       sanitize($_POST['pekerjaan_ibu'] ?? ''),
            sanitize($_POST['no_hp_ibu'] ?? ''),$status,
            sanitize($_POST['penghasilan_ortu'] ?? ''),
            sanitize($_POST['asal_sekolah']),   sanitize($_POST['alamat_asal_sekolah'] ?? ''),
            sanitize($_POST['pilihan_jurusan']), $status,
        ];
        // Rebuild bersih
        $cols  = "no_pendaftaran, user_id, nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir,
                  agama, kewarganegaraan, anak_ke, jml_saudara, alamat, rt, rw, kelurahan, kecamatan,
                  kota, provinsi, jarak_rumah, transportasi, no_hp_siswa, email_siswa,
                  nama_ayah, pekerjaan_ayah, no_hp_ayah,
                  nama_ibu, pekerjaan_ibu, no_hp_ibu, penghasilan_ortu,
                  asal_sekolah, alamat_asal_sekolah, pilihan_jurusan, status";
        $vals  = [
            $noPendaftaran, null,
            ucwords(strtolower(sanitize($_POST['nama_lengkap']))),    sanitize($_POST['nisn'] ?? ''),
            sanitize($_POST['jenis_kelamin']),   sanitize($_POST['tempat_lahir']),
            sanitize($_POST['tanggal_lahir']),   sanitize($_POST['agama']),
            sanitize($_POST['kewarganegaraan'] ?? 'Indonesia'),
            intval($_POST['anak_ke'] ?? 1),      intval($_POST['jml_saudara'] ?? 0),
            sanitize($_POST['alamat']),
            sanitize($_POST['rt'] ?? ''),        sanitize($_POST['rw'] ?? ''),
            sanitize($_POST['kelurahan'] ?? ''), sanitize($_POST['kecamatan'] ?? ''),
            sanitize($_POST['kota']),            sanitize($_POST['provinsi']),
            sanitize($_POST['jarak_rumah'] ?? ''), sanitize($_POST['transportasi'] ?? ''),
            sanitize($_POST['no_hp_siswa'] ?? ''), sanitize($_POST['email_siswa'] ?? ''),
            sanitize($_POST['nama_ayah']),       sanitize($_POST['pekerjaan_ayah'] ?? ''),
            sanitize($_POST['no_hp_ayah'] ?? ''),
            sanitize($_POST['nama_ibu']),        sanitize($_POST['pekerjaan_ibu'] ?? ''),
            sanitize($_POST['no_hp_ibu'] ?? ''), sanitize($_POST['penghasilan_ortu'] ?? ''),
            sanitize($_POST['asal_sekolah']),    sanitize($_POST['alamat_asal_sekolah'] ?? ''),
            sanitize($_POST['pilihan_jurusan']), sanitize($_POST['status'] ?? 'pending'),
        ];
        $ph    = implode(',', array_fill(0, count($vals), '?'));
        $types = 'si' . str_repeat('s', count($vals) - 2);
        $ins   = $db->prepare("INSERT INTO pendaftaran ($cols) VALUES ($ph)");
        $ins->bind_param($types, ...$vals);
        if ($ins->execute()) {
            setFlash('success', "Pendaftar berhasil ditambahkan. No: $noPendaftaran");
            redirect('/ppdb/admin/pendaftar.php');
        } else {
            $error = 'Gagal menyimpan: ' . $db->error;
        }
    }
}

$isAdmin   = true;
$pageTitle = 'Tambah Pendaftar';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6">

<?php if ($error): ?>
<div class="max-w-4xl mx-auto mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
    <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
</div>
<?php endif; ?>

<form method="POST" class="max-w-4xl mx-auto space-y-5">

<?php
function aSection(string $title, string $icon): void {
    echo '<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">';
    echo '<div class="bg-gradient-to-r from-slate-800 to-slate-700 px-6 py-4 flex items-center gap-3">';
    echo '<i class="fa-solid fa-'.$icon.' text-white text-sm"></i>';
    echo '<h3 class="text-white font-bold text-sm">'.$title.'</h3></div><div class="p-6">';
}
function aEnd(): void { echo '</div></div>'; }
function aInp(string $label, string $name, string $type='text', bool $req=true, string $extra=''): void {
    $val  = htmlspecialchars($_POST[$name] ?? '');
    $star = $req ? '<span class="text-red-500">*</span>' : '';
    $ra   = $req ? 'required' : '';
    echo "<div>
        <label class='block text-sm font-semibold text-gray-700 mb-1.5'>$label $star</label>
        <input type='$type' name='$name' value='$val' $ra $extra
            class='w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition'>
    </div>";
}
function aSel(string $label, string $name, array $opts, bool $req=false): void {
    $star = $req ? '<span class="text-red-500">*</span>' : '';
    $ra   = $req ? 'required' : '';
    $cur  = $_POST[$name] ?? '';
    echo "<div><label class='block text-sm font-semibold text-gray-700 mb-1.5'>$label $star</label>";
    echo "<select name='$name' $ra class='w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition'>";
    echo "<option value=''>-- Pilih --</option>";
    foreach ($opts as $v => $l) echo "<option value='$v'" . ($cur===$v?' selected':'') . ">$l</option>";
    echo "</select></div>";
}
?>

    <?php aSection('Data Diri Calon Siswa', 'user'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <?php aInp('Nama Lengkap','nama_lengkap'); aInp('NISN','nisn','text',false); ?>
        <?php aSel('Jenis Kelamin','jenis_kelamin',['L'=>'Laki-laki','P'=>'Perempuan'],true); ?>
        <?php aSel('Agama','agama',array_combine(
            ['Islam','Kristen Protestan','Kristen Katolik','Hindu','Budha','Konghucu'],
            ['Islam','Kristen Protestan','Kristen Katolik','Hindu','Budha','Konghucu']
        ),true); ?>
        <?php aInp('Tempat Lahir','tempat_lahir'); aInp('Tanggal Lahir','tanggal_lahir','date'); ?>
        <?php aInp('No. HP / WA','no_hp_siswa','text',false); aInp('Email','email_siswa','email',false); ?>
    </div>
    <?php aEnd(); ?>

    <?php aSection('Alamat Domisili','location-dot'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
            <textarea name="alamat" required rows="2"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 hover:bg-white transition resize-none"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
        </div>
        <?php
        aInp('RT','rt','text',false); aInp('RW','rw','text',false);
        aInp('Kelurahan','kelurahan','text',false); aInp('Kecamatan','kecamatan','text',false);
        aInp('Kota / Kabupaten','kota'); aInp('Provinsi','provinsi');
        ?>
    </div>
    <?php aEnd(); ?>

    <?php aSection('Data Orang Tua / Wali','users'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2"><p class="text-xs font-bold text-blue-800 uppercase tracking-wide bg-blue-50 px-3 py-2 rounded-lg">Ayah</p></div>
        <?php aInp('Nama Ayah','nama_ayah'); aInp('Pekerjaan','pekerjaan_ayah','text',false); aInp('No. HP','no_hp_ayah','text',false); ?>
        <div class="sm:col-span-2"><p class="text-xs font-bold text-pink-800 uppercase tracking-wide bg-pink-50 px-3 py-2 rounded-lg">Ibu</p></div>
        <?php aInp('Nama Ibu','nama_ibu'); aInp('Pekerjaan','pekerjaan_ibu','text',false); aInp('No. HP','no_hp_ibu','text',false); ?>
        <?php aSel('Penghasilan Gabungan','penghasilan_ortu',[
            '< Rp 1.000.000'=>'< Rp 1.000.000',
            'Rp 1.000.000 - Rp 3.000.000'=>'Rp 1.000.000 - Rp 3.000.000',
            'Rp 3.000.000 - Rp 5.000.000'=>'Rp 3.000.000 - Rp 5.000.000',
            '> Rp 5.000.000'=>'> Rp 5.000.000',
        ]); ?>
    </div>
    <?php aEnd(); ?>

    <?php aSection('Asal Sekolah & Pilihan Jurusan','school'); ?>
    <div class="grid sm:grid-cols-2 gap-4">
        <?php aInp('Nama Sekolah Asal','asal_sekolah'); aInp('Alamat Sekolah Asal','alamat_asal_sekolah','text',false); ?>
        <div class="sm:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilihan Jurusan <span class="text-red-500">*</span></label>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <?php foreach ($jurusan as $j):
                    $checked = ($_POST['pilihan_jurusan'] ?? '') === $j['kode'];
                ?>
                <label class="flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-400 hover:bg-blue-50 <?= $checked ? 'border-blue-600 bg-blue-50' : 'border-gray-200 bg-white' ?>">
                    <input type="radio" name="pilihan_jurusan" value="<?= $j['kode'] ?>" required <?= $checked?'checked':'' ?> class="text-blue-600">
                    <div>
                        <p class="text-sm font-bold text-gray-800"><?= sanitize($j['kode']) ?></p>
                        <p class="text-xs text-gray-500"><?= sanitize($j['nama']) ?></p>
                    </div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php aEnd(); ?>

    <!-- Status Awal -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-gray-700 mb-3 text-sm">Status Awal Pendaftaran</h3>
        <div class="flex flex-wrap gap-3">
            <?php foreach (['pending'=>['Menunggu','bg-amber-100 text-amber-700'],'review'=>['Direview','bg-blue-100 text-blue-700'],'accepted'=>['Diterima','bg-green-100 text-green-700'],'rejected'=>['Ditolak','bg-red-100 text-red-700']] as $v=>[$l,$cls]):
                $checked = ($_POST['status'] ?? 'pending') === $v;
            ?>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="status" value="<?= $v ?>" <?= $checked?'checked':'' ?> class="text-blue-600">
                <span class="text-xs font-bold px-3 py-1.5 rounded-full <?= $cls ?>"><?= $l ?></span>
            </label>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="flex gap-3 justify-end">
        <a href="/ppdb/admin/pendaftar.php" class="px-6 py-2.5 border border-gray-300 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Batal</a>
        <button type="submit" class="px-8 py-2.5 bg-slate-800 text-white rounded-xl text-sm font-bold hover:bg-slate-700 transition shadow-lg">
            <i class="fa-solid fa-plus mr-2"></i> Tambahkan Pendaftar
        </button>
    </div>
</form>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
