<?php
require_once '../backend/config.php';
if (!isAdmin()) { header("Location: ../index.php"); exit; }

$message = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->prepare("DELETE FROM templates WHERE id = :id")->execute([':id' => $id]);
    $message = 'Template deleted.';
}

// Handle toggle active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->prepare("UPDATE templates SET is_active = NOT is_active WHERE id = :id")->execute([':id' => $id]);
}

// Handle upload new template
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name       = trim($_POST['name']);
    $photoCount = (int)$_POST['photo_count'];
    $isPremium  = isset($_POST['is_premium']) ? 1 : 0;

    // Build config JSON from form fields
    $config = [
        'name'            => $name,
        'photoCount'      => $photoCount,
        'canvasWidth'     => (int)($_POST['canvas_width'] ?? 600),
        'canvasHeight'    => (int)($_POST['canvas_height'] ?? 1800),
        'backgroundColor' => $_POST['bg_color'] ?? '#ffffff',
        'slots'           => [],
        'text'            => [
            'x'          => 300,
            'y'          => (int)($_POST['canvas_height'] ?? 1800) - 150,
            'fontSize'   => 32,
            'color'      => $_POST['text_color'] ?? '#1E293B',
            'fontFamily' => $_POST['font_family'] ?? 'Poppins',
            'default'    => $_POST['default_text'] ?? 'Pixora ✨',
            'textAlign'  => 'center',
        ],
    ];

    // Parse slots from JSON textarea
    $slotsRaw = $_POST['slots_json'] ?? '[]';
    $config['slots'] = json_decode($slotsRaw, true) ?: [];

    // Handle frame image upload
    $frameImg = null;
    if (!empty($_FILES['frame_image']['name'])) {
        $ext = pathinfo($_FILES['frame_image']['name'], PATHINFO_EXTENSION);
        $fname = 'assets/uploads/frames/' . uniqid('frame_') . '.' . $ext;
        move_uploaded_file($_FILES['frame_image']['tmp_name'], '../' . $fname);
        $frameImg = $fname;
    }

    // Handle preview image upload
    $previewImg = null;
    if (!empty($_FILES['preview_image']['name'])) {
        $ext = pathinfo($_FILES['preview_image']['name'], PATHINFO_EXTENSION);
        $pname = 'assets/uploads/previews/' . uniqid('preview_') . '.' . $ext;
        move_uploaded_file($_FILES['preview_image']['tmp_name'], '../' . $pname);
        $previewImg = $pname;
    }

    $stmt = $conn->prepare("INSERT INTO templates (name, photo_count, config_json, preview_image, frame_image, is_premium, is_active) VALUES (:name, :count, :config, :preview, :frame, :premium, 1)");
    $stmt->execute([
        ':name'    => $name,
        ':count'   => $photoCount,
        ':config'  => json_encode($config),
        ':preview' => $previewImg,
        ':frame'   => $frameImg,
        ':premium' => $isPremium,
    ]);
    $message = 'Template "' . htmlspecialchars($name) . '" added successfully!';
}

$templates = $conn->query("SELECT * FROM templates ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Templates - Pixora Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Outfit:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
      <a href="templates.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold bg-gradient-to-r from-pixora-pink to-pixora-purple text-white">🖼️ Templates</a>
      <a href="stickers.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">🧸 Stickers</a>
      <a href="users.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold hover:bg-purple-50 dark:hover:bg-slate-800 transition-all">👥 Users</a>
    </nav>
    <div class="mt-auto">
      <a href="../backend/auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 font-semibold transition-all">🚪 Logout</a>
      <a href="../index.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-500 hover:bg-gray-50 dark:hover:bg-slate-800 font-semibold transition-all text-sm mt-1">← Back to Site</a>
    </div>
  </aside>

  <main class="flex-1 p-6 md:p-10">
    <h1 class="text-3xl font-bold font-outfit mb-2">Template Manager 🖼️</h1>
    <p class="text-gray-500 mb-8 text-sm">Upload, configure, and manage photobooth frame templates.</p>

    <?php if($message): ?>
    <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-2xl font-semibold text-sm"><?= $message ?></div>
    <?php endif; ?>

    <!-- Add Template Form -->
    <div class="glass-card rounded-3xl p-8 mb-10">
      <h2 class="text-xl font-bold font-outfit mb-6">+ Add New Template</h2>
      <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <input type="hidden" name="action" value="add">

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Template Name</label>
          <input name="name" required placeholder="e.g. Korean Pastel 4" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Photo Count</label>
          <select name="photo_count" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
            <option value="2">2 Photos</option>
            <option value="3">3 Photos</option>
            <option value="4" selected>4 Photos</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Canvas Width (px)</label>
          <input name="canvas_width" type="number" value="600" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Canvas Height (px)</label>
          <input name="canvas_height" type="number" value="2200" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Background Color</label>
          <input name="bg_color" type="color" value="#ffffff" class="w-full h-12 rounded-2xl border border-gray-200 dark:border-slate-700 cursor-pointer bg-white dark:bg-slate-800">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Default Text Color</label>
          <input name="text_color" type="color" value="#1E293B" class="w-full h-12 rounded-2xl border border-gray-200 dark:border-slate-700 cursor-pointer bg-white dark:bg-slate-800">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Default Text</label>
          <input name="default_text" placeholder="e.g. Pixora ✨" value="Pixora ✨" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Default Font</label>
          <select name="font_family" class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple">
            <?php foreach(['Poppins','Pacifico','Fredoka','Bebas Neue','Playfair Display','Outfit','Nunito','Dancing Script'] as $f): ?>
              <option><?= $f ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="md:col-span-2">
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Photo Slots (JSON Array)</label>
          <p class="text-xs text-gray-400 mb-2">Format: <code>[{"x":60,"y":80,"width":480,"height":420}, ...]</code></p>
          <textarea name="slots_json" rows="5" placeholder='[{"x":60,"y":80,"width":480,"height":420}]'
            class="w-full px-4 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-pixora-purple font-mono text-sm"></textarea>
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Frame Image (PNG transparent)</label>
          <input type="file" name="frame_image" accept="image/png" class="w-full text-sm file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-purple-100 file:text-purple-700 file:font-semibold hover:file:bg-purple-200">
        </div>

        <div>
          <label class="block text-xs font-bold mb-1 text-gray-500 uppercase">Preview Image</label>
          <input type="file" name="preview_image" accept="image/*" class="w-full text-sm file:mr-3 file:px-4 file:py-2 file:rounded-full file:border-0 file:bg-pink-100 file:text-pink-700 file:font-semibold hover:file:bg-pink-200">
        </div>

        <div class="flex items-center gap-3">
          <input type="checkbox" name="is_premium" id="isPremium" class="rounded text-pixora-purple focus:ring-pixora-purple w-5 h-5">
          <label for="isPremium" class="font-semibold text-sm">Premium Template (Members Only)</label>
        </div>

        <div class="md:col-span-2">
          <button type="submit" class="btn-primary px-8 py-3">Upload Template ✨</button>
        </div>
      </form>
    </div>

    <!-- Templates List -->
    <div class="glass-card rounded-3xl overflow-hidden">
      <div class="p-6 border-b border-gray-100 dark:border-slate-800">
        <h2 class="text-xl font-bold font-outfit">All Templates (<?= count($templates) ?>)</h2>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-slate-800/50">
            <tr>
              <?php foreach(['Preview','Name','Photos','Premium','Status','Actions'] as $h): ?>
                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase"><?= $h ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
            <?php foreach($templates as $t): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40 transition-colors">
              <td class="px-5 py-4">
                <?php if($t['preview_image']): ?>
                  <img src="../<?= htmlspecialchars($t['preview_image']) ?>" class="w-10 h-16 object-cover rounded-lg">
                <?php else: ?>
                  <div class="w-10 h-16 rounded-lg bg-gradient-to-b from-pink-200 to-purple-200 flex items-center justify-center text-sm">🖼️</div>
                <?php endif; ?>
              </td>
              <td class="px-5 py-4 font-semibold"><?= htmlspecialchars($t['name']) ?></td>
              <td class="px-5 py-4"><span class="px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold"><?= $t['photo_count'] ?> Photos</span></td>
              <td class="px-5 py-4"><?= $t['is_premium'] ? '<span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">PREMIUM</span>' : '<span class="text-gray-400 text-xs">Free</span>' ?></td>
              <td class="px-5 py-4">
                <a href="?toggle=<?= $t['id'] ?>" class="px-3 py-1 rounded-full text-xs font-bold <?= $t['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                  <?= $t['is_active'] ? 'Active' : 'Inactive' ?>
                </a>
              </td>
              <td class="px-5 py-4">
                <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Delete this template?')" class="text-red-500 hover:text-red-700 font-semibold text-xs">Delete</a>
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
