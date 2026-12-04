<?php
require_once '../backend/config.php';
if (!isAdmin()) { header("Location: ../index.php"); exit; }

$message = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->prepare("DELETE FROM stickers WHERE id = :id")->execute([':id' => $id]);
    $message = 'Sticker deleted.';
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']);
    $category  = trim($_POST['category']);
    $isPremium = isset($_POST['is_premium']) ? 1 : 0;
    $imgPath   = null;

    if (!empty($_FILES['sticker_image']['name'])) {
        $ext    = pathinfo($_FILES['sticker_image']['name'], PATHINFO_EXTENSION);
        $folder = '../assets/stickers/' . $category . '/';
        if (!is_dir($folder)) mkdir($folder, 0755, true);
        $fname  = $folder . uniqid('sticker_') . '.' . $ext;
        $webPath = 'assets/stickers/' . $category . '/' . basename($fname);
        move_uploaded_file($_FILES['sticker_image']['tmp_name'], $fname);
        $imgPath = $webPath;
    }

    if ($imgPath) {
        $stmt = $conn->prepare("INSERT INTO stickers (name, category, image_path, is_premium) VALUES (:name, :cat, :path, :prem)");
        $stmt->execute([':name'=>$name, ':cat'=>$category, ':path'=>$imgPath, ':prem'=>$isPremium]);
        $message = "Sticker '$name' uploaded!";
    }
}

$stickers = $conn->query("SELECT * FROM stickers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$categories = ['heart','ribbon','star','flower','doodle','sparkle','retro','cyber'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Stickers - Pixora Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Outfit:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<script>if(localStorage.theme==='dark'){document.documentElement.classList.add('dark')}</script>
</head>
<body class="antialiased min-h-screen bg-pixora-light-bg dark:bg-pixora-dark-bg text-pixora-light-text-primary dark:text-pixora-dark-text-primary font-poppins">

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <aside class="hidden md:flex flex-col w-64 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-r border-gray-100 dark:border-slate-800 p-6 sticky top-0 h-screen">
    <div class="text-2xl font-bold font-fredoka gradient-text mb-2">✨ Pixora</div>
    <p class="text-xs text-gray-400 mb-8 font-semibold uppercase tracking-wider">Admin Panel</p>
    <nav class="flex flex-col gap-2">
      <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">🏠 Dashboard</a>
      <a href="templates.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">🖼️ Templates</a>
      <a href="stickers.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold bg-gradient-to-r from-pixora-pink to-pixora-purple text-white">🧸 Stickers</a>
      <a href="users.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">👥 Users</a>
    </nav>
    <div class="mt-auto">
      <a href="../backend/auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 font-semibold transition-all">🚪 Logout</a>
      <a href="../index.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-500 hover:bg-gray-50 dark:hover:bg-slate-800 font-semibold transition-all text-sm mt-1">← Back to Site</a>
    </div>
  </aside>

  <main class="flex-1 p-6 md:p-10">
    <h1 class="text-3xl font-bold font-outfit mb-2">Sticker Manager 🧸</h1>
    <p class="text-gray-500 mb-8 text-sm">Upload PNG stickers (transparent background) for each category.</p>

    <?php if($message): ?>
    <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-2xl font-semibold text-sm"><?= $message ?></div>
    <?php endif; ?>

    <!-- Upload Form -->
    <div class="glass-card rounded-3xl p-8 mb-10">
      <h2 class="text-xl font-bold font-outfit mb-6">+ Upload New Sticker</h2>
      <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Sticker Name</label>
          <input name="name" required placeholder="e.g. Heart Pink" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
        </div>
        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Category</label>
          <select name="category" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
            <?php foreach($categories as $cat): ?><option value="<?= $cat ?>"><?= ucfirst($cat) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">PNG File</label>
          <input type="file" name="sticker_image" accept="image/png" required class="w-full text-sm file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-purple-100 file:text-purple-700 file:font-semibold hover:file:bg-purple-200">
        </div>
        <div class="flex items-center gap-3">
          <input type="checkbox" name="is_premium" id="isPrem" class="w-5 h-5 rounded text-pixora-purple">
          <label for="isPrem" class="font-semibold text-sm">Premium Sticker</label>
        </div>
        <div class="md:col-span-2">
          <button type="submit" class="btn-primary px-8 py-3">Upload Sticker 🧸</button>
        </div>
      </form>
    </div>

    <!-- Stickers Grid -->
    <div class="glass-card rounded-3xl p-6">
      <h2 class="text-xl font-bold font-outfit mb-6">All Stickers (<?= count($stickers) ?>)</h2>
      <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-4">
        <?php foreach($stickers as $s): ?>
        <div class="flex flex-col items-center gap-1 group">
          <div class="w-16 h-16 rounded-2xl bg-gray-50 dark:bg-slate-800 p-2 border border-gray-100 dark:border-slate-700 relative">
            <img src="../<?= htmlspecialchars($s['image_path']) ?>" alt="<?= htmlspecialchars($s['name']) ?>" class="w-full h-full object-contain">
            <?php if($s['is_premium']): ?>
              <span class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-400 rounded-full text-xs flex items-center justify-center">⭐</span>
            <?php endif; ?>
          </div>
          <p class="text-xs text-center text-gray-500 truncate w-full text-center"><?= htmlspecialchars($s['name']) ?></p>
          <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this sticker?')" class="text-xs text-red-400 hover:text-red-600 hidden group-hover:block">Delete</a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
</div>
</body>
</html>
