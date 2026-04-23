<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireLogin();
if (isAdmin()) redirect('/ppdb/admin/index.php');

$db = getDB();
$userId = $_SESSION['user_id'];

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = sanitize($_POST['act'] ?? '');
    if ($act === 'update_profile') {
        $nama  = sanitize($_POST['nama'] ?? '');
        $no_hp = sanitize($_POST['no_hp'] ?? '');
        if ($nama) {
            $upd = $db->prepare("UPDATE users SET nama=?, no_hp=? WHERE id=?");
            $upd->bind_param("ssi", $nama, $no_hp, $userId);
            $upd->execute();
            $_SESSION['nama'] = $nama;
            setFlash('success', 'Profil berhasil diperbarui.');
            redirect('/ppdb/dashboard/profil.php');
        }
    } elseif ($act === 'change_pass') {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $stmt = $db->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $userId); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if (!password_verify($old, $user['password'])) {
            $error = 'Password lama salah.';
        } elseif (strlen($new) < 8) {
            $error = 'Password baru minimal 8 karakter.';
        } elseif ($new !== $confirm) {
            $error = 'Konfirmasi password tidak cocok.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $upd  = $db->prepare("UPDATE users SET password=? WHERE id=?");
            $upd->bind_param("si", $hash, $userId);
            $upd->execute();
            setFlash('success', 'Password berhasil diubah.');
            redirect('/ppdb/dashboard/profil.php');
        }
    }
}

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $userId); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$pageTitle = 'Profil Saya';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6 max-w-2xl mx-auto w-full">

    <!-- Avatar & Info -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-700 rounded-2xl p-6 text-white mb-6 flex items-center gap-5">
        <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center text-3xl font-extrabold">
            <?= strtoupper(substr($user['nama'], 0, 1)) ?>
        </div>
        <div>
            <p class="text-xl font-extrabold"><?= sanitize($user['nama']) ?></p>
            <p class="text-blue-200 text-sm"><?= sanitize($user['email']) ?></p>
            <p class="text-blue-300 text-xs mt-1">Bergabung: <?= date('d M Y', strtotime($user['created_at'])) ?></p>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= sanitize($error) ?>
    </div>
    <?php endif; ?>

    <!-- Update Profil -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-5">
        <h3 class="font-bold text-gray-800 mb-4">Informasi Akun</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="act" value="update_profile">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" required value="<?= sanitize($user['nama']) ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" value="<?= sanitize($user['email']) ?>" disabled
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-100 text-gray-400 cursor-not-allowed">
                <p class="text-xs text-gray-400 mt-1">Email tidak dapat diubah.</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. Handphone</label>
                <input type="text" name="no_hp" value="<?= sanitize($user['no_hp'] ?? '') ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>
            <button type="submit" class="bg-blue-900 text-white font-bold py-2.5 px-6 rounded-xl text-sm hover:bg-blue-800 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Ganti Password -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4">Ganti Password</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="act" value="change_pass">
            <?php
            function passField($label, $name) {
                echo "<div><label class='block text-sm font-semibold text-gray-700 mb-1.5'>$label</label>";
                echo "<input type='password' name='$name' required class='w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50'></div>";
            }
            passField('Password Lama', 'old_password');
            passField('Password Baru (min. 8 karakter)', 'new_password');
            passField('Konfirmasi Password Baru', 'confirm_password');
            ?>
            <button type="submit" class="bg-gray-800 text-white font-bold py-2.5 px-6 rounded-xl text-sm hover:bg-gray-700 transition">
                Ganti Password
            </button>
        </form>
    </div>
</main>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
