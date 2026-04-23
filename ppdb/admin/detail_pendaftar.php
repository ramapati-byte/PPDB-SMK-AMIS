<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);
if (!$id) redirect('/ppdb/admin/pendaftar.php');

$stmt = $db->prepare("SELECT p.*, u.email, u.no_hp as hp_akun, j.nama as nama_jurusan FROM pendaftaran p LEFT JOIN users u ON p.user_id=u.id LEFT JOIN jurusan j ON p.pilihan_jurusan=j.kode WHERE p.id=?");
$stmt->bind_param("i", $id); $stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) redirect('/ppdb/admin/pendaftar.php');

// Handle aksi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action  = sanitize($_POST['action']);
    $catatan = sanitize($_POST['catatan'] ?? '');
    $newStatus = match ($action) {
        'review'   => 'review',
        'accept'   => 'accepted',
        'reject'   => 'rejected',
        'pending'  => 'pending',
        default    => null,
    };
    if ($newStatus) {
        $upd = $db->prepare("UPDATE pendaftaran SET status=?, catatan_admin=? WHERE id=?");
        $upd->bind_param("ssi", $newStatus, $catatan, $id);
        $upd->execute();
        setFlash('success', 'Status pendaftar berhasil diperbarui.');

        // Kirim notifikasi WhatsApp untuk keputusan diterima/ditolak
        if (in_array($newStatus, ['accepted', 'rejected'])) {
            // Ambil data terbaru setelah update
            $fresh = $db->prepare("SELECT nama_lengkap, no_pendaftaran, no_hp_siswa, no_hp_ayah, no_hp_ibu FROM pendaftaran WHERE id=?");
            $fresh->bind_param("i", $id);
            $fresh->execute();
            $data = $fresh->get_result()->fetch_assoc();

            // Fallback nomor HP: siswa → ayah → ibu
            $phone = $data['no_hp_siswa'] ?: ($data['no_hp_ayah'] ?: ($data['no_hp_ibu'] ?: ''));

            if ($phone) {
                // Normalisasi nomor ke format internasional (62xxx)
                $phone = preg_replace('/[^0-9]/', '', $phone);
                if (str_starts_with($phone, '0')) {
                    $phone = '62' . substr($phone, 1);
                } elseif (!str_starts_with($phone, '62')) {
                    $phone = '62' . $phone;
                }

                $nama = $data['nama_lengkap'];
                $noPendaftaran = $data['no_pendaftaran'];

                if ($newStatus === 'accepted') {
                    $msg = "Assalamu'alaikum {$nama},\n\n"
                         . "Alhamdulillah, pendaftaran Anda di PPDB SMK IT Amal Islami dengan nomor *{$noPendaftaran}* telah *DITERIMA*. ✅\n\n"
                         . "Silakan lakukan daftar ulang sesuai jadwal yang telah ditentukan.\n\n";
                    if ($catatan) $msg .= "Catatan: {$catatan}\n\n";
                    $msg .= "Terima kasih.\n_PPDB SMK IT Amal Islami 2025/2026_";
                } else {
                    $msg = "Assalamu'alaikum {$nama},\n\n"
                         . "Mohon maaf, pendaftaran Anda di PPDB SMK IT Amal Islami dengan nomor *{$noPendaftaran}* *belum dapat diterima* pada saat ini. ❌\n\n";
                    if ($catatan) $msg .= "Alasan: {$catatan}\n\n";
                    $msg .= "Jangan menyerah, tetap semangat!\n_PPDB SMK IT Amal Islami 2025/2026_";
                }

                $waUrl = 'https://wa.me/' . $phone . '?text=' . rawurlencode($msg);
                redirect($waUrl);
            }
        }

        redirect('/ppdb/admin/detail_pendaftar.php?id=' . $id);
    }
}

[$bc, $bt] = getStatusBadge($p['status']);
$isAdmin = true;
$pageTitle = 'Detail Pendaftar';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>

<main class="flex-1 p-6 max-w-5xl mx-auto w-full">
    <div class="flex items-center gap-3 mb-6">
        <a href="/ppdb/admin/pendaftar.php" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-arrow-left"></i></a>
        <h2 class="text-lg font-bold text-gray-800">Detail Pendaftar</h2>
        <span class="ml-auto text-xs font-bold px-3 py-1.5 rounded-full <?= $bc ?>"><?= $bt ?></span>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Data Utama -->
        <div class="lg:col-span-2 space-y-5">
            <?php
            function detailSection($title, $icon, $rows) {
                echo '<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">';
                echo '<div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">';
                echo '<i class="fa-solid fa-'.$icon.' text-slate-500"></i>';
                echo '<h3 class="font-bold text-gray-800">'.$title.'</h3>';
                echo '</div><div class="p-5 grid sm:grid-cols-2 gap-4">';
                foreach ($rows as $label => $val) {
                    echo '<div>';
                    echo '<p class="text-xs text-gray-400 mb-0.5">'.$label.'</p>';
                    echo '<p class="text-sm font-semibold text-gray-700">'.($val ?: '<span class="text-gray-300">-</span>').'</p>';
                    echo '</div>';
                }
                echo '</div></div>';
            }
            detailSection('Identitas Siswa', 'user', [
                'Nama Lengkap'    => sanitize($p['nama_lengkap']),
                'No. Pendaftaran' => sanitize($p['no_pendaftaran']),
                'NISN'            => sanitize($p['nisn']),
                'Jenis Kelamin'   => $p['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan',
                'Agama'           => sanitize($p['agama']),
                'Tempat, Tgl Lahir' => sanitize($p['tempat_lahir']) . ', ' . formatTanggal($p['tanggal_lahir']),
                'Email Akun'      => sanitize($p['email']),
                'No. HP Siswa'    => sanitize($p['no_hp_siswa']),
            ]);
            detailSection('Alamat', 'location-dot', [
                'Alamat'     => sanitize($p['alamat']),
                'RT/RW'      => ($p['rt'] && $p['rw']) ? $p['rt'].'/'.$p['rw'] : '-',
                'Kelurahan'  => sanitize($p['kelurahan']),
                'Kecamatan'  => sanitize($p['kecamatan']),
                'Kota'       => sanitize($p['kota']),
                'Provinsi'   => sanitize($p['provinsi']),
                
            ]);
            detailSection('Data Orang Tua', 'users', [
                'Nama Ayah'        => sanitize($p['nama_ayah']),
                'Pekerjaan Ayah'   => sanitize($p['pekerjaan_ayah']),
                'No. HP Ayah'      => sanitize($p['no_hp_ayah']),
                'Nama Ibu'         => sanitize($p['nama_ibu']),
                'Pekerjaan Ibu'    => sanitize($p['pekerjaan_ibu']),
                'Penghasilan OT'   => sanitize($p['penghasilan_ortu']),
            ]);
            detailSection('Akademik & Jurusan', 'graduation-cap', [
                'Asal Sekolah'    => sanitize($p['asal_sekolah']),
                'Nilai Rata-rata' => $p['nilai_rata_rata'] ?: '-',
                'Pilihan Jurusan' => sanitize($p['pilihan_jurusan']) . ' – ' . sanitize($p['nama_jurusan']),
            ]);
            ?>

        </div>

        <!-- Panel Aksi -->
        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Tindakan Verifikasi</h3>
                <form method="POST" id="actionForm">
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Admin</label>
                        <textarea name="catatan" rows="4" placeholder="Tambahkan catatan untuk pendaftar..."
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none bg-gray-50"><?= sanitize($p['catatan_admin'] ?? '') ?></textarea>
                    </div>
                    <div class="space-y-2">
                        <button type="submit" name="action" value="review"
                            class="w-full flex items-center justify-center gap-2 py-2.5 bg-blue-50 text-blue-700 font-semibold text-sm rounded-xl hover:bg-blue-100 transition border border-blue-200">
                            <i class="fa-solid fa-magnifying-glass"></i> Tandai Direview
                        </button>
                        <button type="submit" name="action" value="accept"
                            class="w-full flex items-center justify-center gap-2 py-2.5 bg-green-500 text-white font-bold text-sm rounded-xl hover:bg-green-600 transition">
                            <i class="fa-solid fa-check-circle"></i> Terima Pendaftar
                        </button>
                        <button type="submit" name="action" value="reject"
                            onclick="return confirm('Yakin menolak pendaftar ini?')"
                            class="w-full flex items-center justify-center gap-2 py-2.5 bg-red-50 text-red-600 font-semibold text-sm rounded-xl hover:bg-red-100 transition border border-red-200">
                            <i class="fa-solid fa-times-circle"></i> Tolak Pendaftar
                        </button>
                        <button type="submit" name="action" value="pending"
                            class="w-full flex items-center justify-center gap-2 py-2 text-gray-400 font-medium text-xs rounded-xl hover:text-gray-600 transition">
                            Reset ke Pending
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Waktu -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-sm">
                <h4 class="font-bold text-gray-800 mb-3">Informasi</h4>
                <div class="space-y-2 text-xs text-gray-500">
                    <div class="flex justify-between">
                        <span>Tanggal Daftar</span>
                        <span class="font-semibold text-gray-700"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Terakhir Update</span>
                        <span class="font-semibold text-gray-700"><?= date('d/m/Y H:i', strtotime($p['updated_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
