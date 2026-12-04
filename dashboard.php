<?php
$page_title = "Dashboard";
require_once 'includes/header.php';
require_once 'includes/navbar.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Fetch user stats
$stats = ['projects' => 0, 'downloads' => 0, 'favorites' => 0];
try {
    $uid = $_SESSION['user_id'];
    $s = $conn->prepare("SELECT COUNT(*) FROM projects WHERE user_id = :uid");
    $s->bindParam(':uid', $uid); $s->execute();
    $stats['projects'] = $s->fetchColumn();

    $s = $conn->prepare("SELECT COUNT(*) FROM downloads WHERE user_id = :uid");
    $s->bindParam(':uid', $uid); $s->execute();
    $stats['downloads'] = $s->fetchColumn();

    $s = $conn->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = :uid");
    $s->bindParam(':uid', $uid); $s->execute();
    $stats['favorites'] = $s->fetchColumn();
} catch(PDOException $e) {}
?>

<div class="container mx-auto px-6 py-10">
    <!-- Welcome Header -->
    <div class="mb-10" data-aos="fade-up">
        <h1 class="text-4xl font-bold font-outfit mb-2">
            Hi, <span class="gradient-text"><?= htmlspecialchars($_SESSION['username']) ?></span> ✨
        </h1>
        <p class="text-gray-500 dark:text-gray-400">Welcome back to your Pixora dashboard!</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
        <?php
        $statCards = [
            ['icon'=>'🖼️','label'=>'Projects Saved','val'=>$stats['projects'],'color'=>'from-pink-400 to-purple-400'],
            ['icon'=>'⬇️','label'=>'Photos Downloaded','val'=>$stats['downloads'],'color'=>'from-purple-400 to-blue-400'],
            ['icon'=>'❤️','label'=>'Favorites','val'=>$stats['favorites'],'color'=>'from-blue-400 to-teal-400'],
        ];
        foreach($statCards as $i => $sc): ?>
        <div class="glass-card p-6 rounded-3xl flex items-center gap-5" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br <?= $sc['color'] ?> flex items-center justify-center text-2xl text-white shadow-lg">
                <?= $sc['icon'] ?>
            </div>
            <div>
                <p class="text-3xl font-bold font-fredoka gradient-text"><?= $sc['val'] ?></p>
                <p class="text-sm text-gray-500 dark:text-gray-400"><?= $sc['label'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Quick Actions -->
    <div class="glass-card p-8 rounded-3xl mb-10" data-aos="fade-up">
        <h2 class="text-2xl font-bold font-outfit mb-6">Quick Actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="editor.php" class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-gradient-to-br from-pink-50 to-purple-50 dark:from-slate-800 dark:to-slate-700 hover:scale-105 transition-transform duration-200">
                <span class="text-3xl">📸</span>
                <span class="font-semibold text-sm">New Photobooth</span>
            </a>
            <a href="#templates" class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-blue-50 dark:from-slate-800 dark:to-slate-700 hover:scale-105 transition-transform duration-200">
                <span class="text-3xl">🖼️</span>
                <span class="font-semibold text-sm">Browse Templates</span>
            </a>
            <a href="backend/auth/logout.php" class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-800 dark:to-slate-700 hover:scale-105 transition-transform duration-200">
                <span class="text-3xl">🚪</span>
                <span class="font-semibold text-sm">Logout</span>
            </a>
            <?php if(isAdmin()): ?>
            <a href="admin/index.php" class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-gradient-to-br from-yellow-50 to-orange-50 dark:from-slate-800 dark:to-slate-700 hover:scale-105 transition-transform duration-200">
                <span class="text-3xl">⚙️</span>
                <span class="font-semibold text-sm">Admin Panel</span>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Role Badge -->
    <div class="glass-card p-6 rounded-3xl flex items-center justify-between" data-aos="fade-up">
        <div>
            <h3 class="font-bold text-lg mb-1">Your Account</h3>
            <p class="text-sm text-gray-500"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></p>
        </div>
        <div class="px-5 py-2 rounded-full text-sm font-bold
            <?= getUserRole() === 'admin' ? 'bg-yellow-100 text-yellow-700' : 'bg-purple-100 text-purple-700' ?>">
            <?= strtoupper(getUserRole()) ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
