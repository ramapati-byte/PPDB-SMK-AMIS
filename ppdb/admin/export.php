<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db   = getDB();
$type = sanitize($_GET['type'] ?? 'all');

$where = $type === 'accepted' ? "WHERE p.status='accepted'" : '';

$data = $db->query("
    SELECT p.no_pendaftaran, p.nama_lengkap, p.nisn, p.jenis_kelamin, p.tempat_lahir, p.tanggal_lahir,
           p.alamat, p.kota, p.provinsi, p.no_hp_siswa, u.email,
           p.nama_ayah, p.nama_ibu, p.no_hp_ayah,
           p.asal_sekolah, p.pilihan_jurusan, p.status,
           p.created_at
    FROM pendaftaran p
    LEFT JOIN users u ON p.user_id = u.id
    $where
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$filename = 'ppdb_' . $type . '_' . date('Ymd_His') . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Output as HTML table that Excel can read
echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
echo '<head><meta charset="UTF-8"><style>td,th{border:1px solid #ccc;padding:5px;font-family:Arial,sans-serif;font-size:12px;} th{background:#1e3a8a;color:#fff;font-weight:bold;} .number{mso-number-format:\@;}</style></head>';
echo '<body>';
echo '<table>';

// Header row
echo '<tr>';
$headers = ['No. Pendaftaran', 'Nama Lengkap', 'NISN', 'Jenis Kelamin',
    'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'Kota', 'Provinsi',
    'No. HP', 'Email', 'Nama Ayah', 'Nama Ibu', 'HP Ayah',
    'Asal Sekolah', 'Jurusan', 'Status', 'Tanggal Daftar'];
foreach ($headers as $h) {
    echo '<th>' . htmlspecialchars($h) . '</th>';
}
echo '</tr>';

// Data rows
$statusLabels = ['pending' => 'Menunggu', 'review' => 'Direview', 'accepted' => 'Diterima', 'rejected' => 'Ditolak'];
foreach ($data as $row) {
    $row['jenis_kelamin'] = $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';
    $row['status'] = $statusLabels[$row['status']] ?? $row['status'];
    $row['tanggal_lahir'] = date('d/m/Y', strtotime($row['tanggal_lahir']));
    $row['created_at'] = date('d/m/Y H:i', strtotime($row['created_at']));
    echo '<tr>';
    foreach (array_values($row) as $val) {
        echo '<td class="number">' . htmlspecialchars($val ?? '') . '</td>';
    }
    echo '</tr>';
}

echo '</table></body></html>';
exit();
