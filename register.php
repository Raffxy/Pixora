<?php
$page_title = "Sign Up";
require_once 'includes/header.php';
require_once 'includes/navbar.php';

if(isLoggedIn()){
    header("Location: dashboard.php");
    exit;
}
?>

<div class="min-h-screen flex items-center justify-center py-20 relative overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-20 right-20 w-96 h-96 bg-pixora-skyblue/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute bottom-20 left-0 w-96 h-96 bg-pixora-pink/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
    </div>

    <div class="container mx-auto px-6">
        <div class="max-w-md mx-auto glass-card p-10 rounded-[2.5rem] relative z-10" data-aos="fade-up">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold font-outfit mb-2">Create Account 💖</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Join Pixora and save your aesthetic photostrips forever.</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-6 text-sm text-center">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <form action="backend/auth/register_process.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-2" for="username">Username</label>
                    <input type="text" id="username" name="username" required class="w-full px-5 py-3 rounded-2xl bg-white/50 dark:bg-slate-800/50 border border-gray-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-pixora-pink transition-all" placeholder="AestheticGirl99">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" for="email">Email Address</label>
                    <input type="email" id="email" name="email" required class="w-full px-5 py-3 rounded-2xl bg-white/50 dark:bg-slate-800/50 border border-gray-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-pixora-pink transition-all" placeholder="hello@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" for="password">Password</label>
                    <input type="password" id="password" name="password" required class="w-full px-5 py-3 rounded-2xl bg-white/50 dark:bg-slate-800/50 border border-gray-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-pixora-pink transition-all" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full btn-primary bg-gradient-to-r from-pixora-pink to-pixora-purple text-lg mt-4">Sign Up</button>
            </form>

            <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-8">
                Already have an account? <a href="login.php" class="text-pixora-pink font-bold hover:underline">Log In</a>
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
