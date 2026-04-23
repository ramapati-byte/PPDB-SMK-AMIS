<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = sanitize($_POST['act'] ?? '');

    if ($act === 'create_admin') {
        $nama  = sanitize($_POST['nama'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $role  = 'admin';
        if ($nama && $email && strlen($pass) >= 6) {
            $chk = $db->prepare("SELECT id FROM users WHERE email=?");
            $chk->bind_param("s", $email); $chk->execute();
            if ($chk->get_result()->num_rows > 0) {
                setFlash('error', 'Email sudah terdaftar.');
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $ins  = $db->prepare("INSERT INTO users (nama, email, password, role) VALUES (?,?,?,?)");
                $ins->bind_param("ssss", $nama, $email, $hash, $role);
                $ins->execute();
                $roleLabel = 'Admin';
                setFlash('success', "$roleLabel baru berhasil ditambahkan.");
            }
        }
        redirect('/ppdb/admin/users.php');

    } elseif ($act === 'reset_pass') {
        $id   = intval($_POST['id']);
        $pass = $_POST['new_password'] ?? '';
        if (strlen($pass) >= 6) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $upd  = $db->prepare("UPDATE users SET password=? WHERE id=?");
            $upd->bind_param("si", $hash, $id);
            $upd->execute();
            setFlash('success', 'Password berhasil direset.');
        }
        redirect('/ppdb/admin/users.php');

    } elseif ($act === 'delete') {
        $id = intval($_POST['id']);
        if ($id !== $_SESSION['user_id']) {
            $del = $db->prepare("DELETE FROM users WHERE id=?");
            $del->bind_param("i", $id); $del->execute();
            setFlash('success', 'User berhasil dihapus.');
        }
        redirect('/ppdb/admin/users.php');
    }
}

$search = sanitize($_GET['search'] ?? '');
$role   = sanitize($_GET['role'] ?? '');
$page   = max(1, intval($_GET['page'] ?? 1));
$perPage = 15;
$offset  = ($page - 1) * $perPage;

$where = ['1=1'];
$params = []; $types = '';
if ($search) {
    $where[] = "(nama LIKE ? OR email LIKE ?)";
    $s = "%$search%"; $params[] = $s; $params[] = $s; $types .= 'ss';
}
if ($role) { $where[] = "role=?"; $params[] = $role; $types .= 's'; }
$whereSQL = implode(' AND ', $where);

$countStmt = $db->prepare("SELECT COUNT(*) FROM users WHERE $whereSQL");
if ($params) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_row()[0];
$totalPages = ceil($total / $perPage);

$dataStmt = $db->prepare("SELECT u.*, (SELECT COUNT(*) FROM pendaftaran WHERE user_id=u.id) as has_daftar FROM users u WHERE $whereSQL ORDER BY u.created_at DESC LIMIT ? OFFSET ?");
$allP = $params; $allP[] = $perPage; $allP[] = $offset;
$allT = $types . 'ii';
$dataStmt->bind_param($allT, ...$allP);
$dataStmt->execute();
$users = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$isAdmin = true;
$pageTitle = 'Kelola User';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="flex min-h-screen">
<?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
<div class="flex-1 lg:ml-64 flex flex-col">
<?php require_once __DIR__ . '/../includes/topbar.php'; ?>
<main class="flex-1 p-6">

    <div class="grid lg:grid-cols-4 gap-6">
        <!-- Form Tambah Admin -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Tambah User Baru</h3>
                <form method="POST" class="space-y-3">
                    <input type="hidden" name="act" value="create_admin">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama</label>
                        <input type="text" name="nama" required class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Password</label>
                        <input type="password" name="password" required minlength="6" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    </div>

                    <button type="submit" class="w-full bg-amber-500 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-amber-600 transition">
                        <i class="fa-solid fa-user-plus mr-1.5"></i> Tambah User
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Users -->
        <div class="lg:col-span-3">
            <!-- Filter -->
            <form method="GET" class="flex gap-3 mb-4">
                <div class="flex-1 relative">
                    <i class="fa-solid fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Cari nama atau email..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <select name="role" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    <option value="">Semua Role</option>
                    <option value="admin" <?= $role==='admin' ? 'selected':'' ?>>Admin</option>
                    <option value="siswa" <?= $role==='siswa' ? 'selected':'' ?>>Siswa</option>
                </select>
                <button type="submit" class="bg-slate-800 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-700 transition">Filter</button>
            </form>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Daftar User <span class="text-gray-400 font-normal text-sm">(<?= $total ?> total)</span></h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="bg-gray-50 text-xs text-gray-500 uppercase">
                            <th class="text-left px-5 py-3 font-semibold">User</th>
                            <th class="text-left px-5 py-3 font-semibold hidden sm:table-cell">Role</th>
                            <th class="text-left px-5 py-3 font-semibold hidden md:table-cell">Terdaftar</th>
                            <th class="text-left px-5 py-3 font-semibold">Aksi</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-50">
                        <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 <?= $u['role']==='admin' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' ?> rounded-full flex items-center justify-center text-xs font-bold">
                                        <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800"><?= sanitize($u['nama']) ?></p>
                                        <p class="text-xs text-gray-400"><?= sanitize($u['email']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 hidden sm:table-cell">
                                <?php
                                $roleBadge = match($u['role']) {
                                    'admin'     => 'bg-amber-100 text-amber-700',
                                    default     => 'bg-blue-100 text-blue-700',
                                };
                                $roleLabel = match($u['role']) {
                                    'admin'     => 'Admin',
                                    default     => 'Siswa',
                                };
                                ?>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full <?= $roleBadge ?>">
                                    <?= $roleLabel ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 hidden md:table-cell text-xs text-gray-400"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td class="px-5 py-3.5">
                                <div class="flex gap-2 items-center">
                                    <button onclick="openReset(<?= $u['id'] ?>, '<?= addslashes(sanitize($u['nama'])) ?>')"
                                        class="text-xs bg-blue-50 text-blue-700 font-semibold px-2.5 py-1.5 rounded-lg hover:bg-blue-100 transition">Reset Pass</button>
                                    <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                    <form method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                        <input type="hidden" name="act" value="delete">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="text-xs bg-red-50 text-red-500 font-semibold px-2.5 py-1.5 rounded-lg hover:bg-red-100 transition">Hapus</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($totalPages > 1): ?>
                <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100">
                    <p class="text-sm text-gray-500">Halaman <?= $page ?> dari <?= $totalPages ?></p>
                    <div class="flex gap-2">
                        <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['page'=>$i])) ?>"
                           class="px-3 py-1.5 border rounded-lg text-sm <?= $i==$page ? 'bg-slate-800 text-white border-slate-800' : 'border-gray-200 text-gray-600 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
</div>
</div>

<!-- Reset Password Modal -->
<div id="resetModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
        <h3 class="font-bold text-gray-800 mb-1">Reset Password</h3>
        <p class="text-sm text-gray-500 mb-4" id="resetName"></p>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="act" value="reset_pass">
            <input type="hidden" name="id" id="resetId">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password Baru (min. 6 karakter)</label>
                <input type="password" name="new_password" required minlength="6"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm hover:bg-slate-700 transition">Reset</button>
                <button type="button" onclick="document.getElementById('resetModal').classList.add('hidden')" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>
<script>
function openReset(id, name) {
    document.getElementById('resetId').value = id;
    document.getElementById('resetName').textContent = 'User: ' + name;
    document.getElementById('resetModal').classList.remove('hidden');
}
document.getElementById('resetModal').addEventListener('click', function(e) { if (e.target === this) this.classList.add('hidden'); });
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
