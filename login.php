<?php
$page_title = "Log In";
require_once 'includes/header.php';
require_once 'includes/navbar.php';

// If already logged in, redirect
if(isLoggedIn()){
    header("Location: dashboard.php");
    exit;
}
?>

<div class="min-h-screen flex items-center justify-center py-20 relative overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-20 -left-20 w-96 h-96 bg-pixora-pink/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute bottom-20 right-0 w-96 h-96 bg-pixora-purple/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
    </div>

    <div class="container mx-auto px-6">
        <div class="max-w-md mx-auto glass-card p-10 rounded-[2.5rem] relative z-10" data-aos="fade-up">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold font-outfit mb-2">Welcome Back ✨</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Ready to make more aesthetic memories?</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-6 text-sm text-center">
                    Invalid email or password.
                </div>
            <?php endif; ?>

            <form action="backend/auth/login_process.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium mb-2" for="email">Email Address</label>
                    <input type="email" id="email" name="email" required class="w-full px-5 py-3 rounded-2xl bg-white/50 dark:bg-slate-800/50 border border-gray-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-pixora-purple transition-all" placeholder="hello@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" for="password">Password</label>
                    <input type="password" id="password" name="password" required class="w-full px-5 py-3 rounded-2xl bg-white/50 dark:bg-slate-800/50 border border-gray-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-pixora-purple transition-all" placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" class="rounded text-pixora-purple focus:ring-pixora-purple">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="text-pixora-purple hover:underline">Forgot Password?</a>
                </div>

                <button type="submit" class="w-full btn-primary text-lg">Log In</button>
            </form>

            <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-8">
                Don't have an account? <a href="register.php" class="text-pixora-purple font-bold hover:underline">Sign Up</a>
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
