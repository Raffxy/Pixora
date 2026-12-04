<?php
require_once '../backend/config.php';
if (!isAdmin()) { header("Location: ../index.php"); exit; }

// Handle role change
if (isset($_POST['change_role'])) {
    $uid  = (int)$_POST['user_id'];
    $role = $_POST['role'];
    if (in_array($role, ['member','admin'])) {
        $conn->prepare("UPDATE users SET role = :role WHERE id = :id")->execute([':role'=>$role, ':id'=>$uid]);
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->prepare("DELETE FROM users WHERE id = :id AND role != 'admin'")->execute([':id'=>$id]);
}

$users = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Pixora Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Outfit:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<script>if(localStorage.theme==='dark'){document.documentElement.classList.add('dark')}</script>
</head>
<body class="antialiased min-h-screen bg-pixora-light-bg dark:bg-pixora-dark-bg text-pixora-light-text-primary dark:text-pixora-dark-text-primary font-poppins">
<div class="flex min-h-screen">
  <aside class="hidden md:flex flex-col w-64 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-r border-gray-100 dark:border-slate-800 p-6 sticky top-0 h-screen">
    <div class="text-2xl font-bold font-fredoka gradient-text mb-2">✨ Pixora</div>
    <p class="text-xs text-gray-400 mb-8 font-semibold uppercase tracking-wider">Admin Panel</p>
    <nav class="flex flex-col gap-2">
      <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">🏠 Dashboard</a>
      <a href="templates.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">🖼️ Templates</a>
      <a href="stickers.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">🧸 Stickers</a>
      <a href="users.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold bg-gradient-to-r from-pixora-pink to-pixora-purple text-white">👥 Users</a>
    </nav>
    <div class="mt-auto">
      <a href="../backend/auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 font-semibold transition-all">🚪 Logout</a>
      <a href="../index.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-500 hover:bg-gray-50 dark:hover:bg-slate-800 font-semibold transition-all text-sm mt-1">← Back to Site</a>
    </div>
  </aside>

  <main class="flex-1 p-6 md:p-10">
    <h1 class="text-3xl font-bold font-outfit mb-2">User Manager 👥</h1>
    <p class="text-gray-500 mb-8 text-sm">Manage user roles and accounts. (<?= count($users) ?> users)</p>

    <div class="glass-card rounded-3xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-slate-800/50">
            <tr>
              <?php foreach(['#','Username','Email','Role','Joined','Actions'] as $h): ?>
                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase"><?= $h ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
            <?php foreach($users as $u): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition-colors">
              <td class="px-5 py-4 text-gray-400 font-mono text-xs">#<?= $u['id'] ?></td>
              <td class="px-5 py-4 font-semibold"><?= htmlspecialchars($u['username']) ?></td>
              <td class="px-5 py-4 text-gray-500"><?= htmlspecialchars($u['email']) ?></td>
              <td class="px-5 py-4">
                <form method="POST" class="flex items-center gap-2">
                  <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                  <select name="role" class="px-2 py-1 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold">
                    <option value="member" <?= $u['role']==='member'?'selected':'' ?>>Member</option>
                    <option value="admin"  <?= $u['role']==='admin' ?'selected':'' ?>>Admin</option>
                  </select>
                  <button type="submit" name="change_role" class="px-3 py-1 rounded-xl bg-purple-100 text-purple-700 text-xs font-bold hover:bg-purple-200 transition-colors">Save</button>
                </form>
              </td>
              <td class="px-5 py-4 text-gray-500"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
              <td class="px-5 py-4">
                <?php if($u['role'] !== 'admin'): ?>
                  <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete user?')" class="text-red-500 hover:text-red-700 font-semibold text-xs">Delete</a>
                <?php else: ?>
                  <span class="text-gray-300 text-xs">Protected</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
</body>
</html>
