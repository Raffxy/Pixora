<?php
require_once '../backend/config.php';
if (!isAdmin()) { header("Location: ../index.php"); exit; }

// Stats
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalTemplates = $conn->query("SELECT COUNT(*) FROM templates")->fetchColumn();
$totalDownloads = $conn->query("SELECT COUNT(*) FROM downloads")->fetchColumn();
$totalStickers = $conn->query("SELECT COUNT(*) FROM stickers")->fetchColumn();

$page_title = "Admin Dashboard";
?>
<!DOCTYPE html>
<html lang="en" class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme']==='dark') ? 'dark' : '' ?>">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pixora Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Outfit:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
if(localStorage.theme==='dark'||(!('theme' in localStorage)&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.classList.add('dark')}else{document.documentElement.classList.remove('dark')}
</script>
</head>
<body class="antialiased min-h-screen bg-pixora-light-bg dark:bg-pixora-dark-bg text-pixora-light-text-primary dark:text-pixora-dark-text-primary font-poppins">

<!-- Sidebar + Content Layout -->
<div class="flex min-h-screen">

  <!-- Admin Sidebar -->
  <aside class="hidden md:flex flex-col w-64 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-r border-gray-100 dark:border-slate-800 p-6 sticky top-0 h-screen">
    <div class="text-2xl font-bold font-fredoka gradient-text mb-2">✨ Pixora</div>
    <p class="text-xs text-gray-400 mb-8 font-semibold uppercase tracking-wider">Admin Panel</p>
    <nav class="flex flex-col gap-2">
      <?php
      $navItems = [
        ['href'=>'index.php','icon'=>'🏠','label'=>'Dashboard'],
        ['href'=>'templates.php','icon'=>'🖼️','label'=>'Templates'],
        ['href'=>'stickers.php','icon'=>'🧸','label'=>'Stickers'],
        ['href'=>'users.php','icon'=>'👥','label'=>'Users'],
      ];
      $current = basename($_SERVER['PHP_SELF']);
      foreach($navItems as $n):
        $active = $current === basename($n['href']) ? 'bg-gradient-to-r from-pixora-pink to-pixora-purple text-white' : 'hover:bg-purple-50 dark:hover:bg-slate-800';
      ?>
        <a href="<?= $n['href'] ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all <?= $active ?>">
          <span><?= $n['icon'] ?></span> <?= $n['label'] ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="mt-auto">
      <a href="../backend/auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 font-semibold transition-all">
        🚪 Logout
      </a>
      <a href="../index.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-500 hover:bg-gray-50 dark:hover:bg-slate-800 font-semibold transition-all text-sm mt-1">
        ← Back to Site
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6 md:p-10 overflow-y-auto">
    <div class="flex justify-between items-center mb-10">
      <div>
        <h1 class="text-3xl font-bold font-outfit">Dashboard Overview</h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?> 👋</p>
      </div>
      <button onclick="if(document.documentElement.classList.contains('dark')){document.documentElement.classList.remove('dark');localStorage.theme='light';}else{document.documentElement.classList.add('dark');localStorage.theme='dark';}"
        class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-slate-800 transition-colors text-xl">🌙</button>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <?php
      $cards = [
        ['icon'=>'👥','label'=>'Total Users','val'=>$totalUsers,'grad'=>'from-pink-400 to-rose-400'],
        ['icon'=>'🖼️','label'=>'Templates','val'=>$totalTemplates,'grad'=>'from-purple-400 to-indigo-400'],
        ['icon'=>'⬇️','label'=>'Downloads','val'=>$totalDownloads,'grad'=>'from-blue-400 to-cyan-400'],
        ['icon'=>'🧸','label'=>'Stickers','val'=>$totalStickers,'grad'=>'from-teal-400 to-green-400'],
      ];
      foreach($cards as $i => $c): ?>
      <div class="glass-card p-6 rounded-3xl" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br <?= $c['grad'] ?> flex items-center justify-center text-xl text-white mb-4 shadow-md">
          <?= $c['icon'] ?>
        </div>
        <p class="text-3xl font-bold font-fredoka gradient-text"><?= $c['val'] ?></p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium"><?= $c['label'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Recent Users Table -->
    <div class="glass-card rounded-3xl overflow-hidden" data-aos="fade-up">
      <div class="p-6 border-b border-gray-100 dark:border-slate-800 flex justify-between items-center">
        <h2 class="text-xl font-bold font-outfit">Recent Users</h2>
        <a href="users.php" class="text-sm text-pixora-purple font-semibold hover:underline">View All →</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-slate-800/50">
            <tr>
              <?php foreach(['#','Username','Email','Role','Joined'] as $h): ?>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider"><?= $h ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
            <?php
            $users = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
            foreach($users as $u): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition-colors">
              <td class="px-6 py-4 font-mono text-xs text-gray-400">#<?= $u['id'] ?></td>
              <td class="px-6 py-4 font-semibold"><?= htmlspecialchars($u['username']) ?></td>
              <td class="px-6 py-4 text-gray-500"><?= htmlspecialchars($u['email']) ?></td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold
                  <?= $u['role']==='admin' ? 'bg-yellow-100 text-yellow-700' : ($u['role']==='member' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600') ?>">
                  <?= strtoupper($u['role']) ?>
                </span>
              </td>
              <td class="px-6 py-4 text-gray-500"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({once:true,duration:600});</script>
</body>
</html>
