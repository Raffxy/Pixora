<nav class="fixed w-full z-50 top-0 transition-all duration-300 glass-card">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <a href="index.php" class="text-3xl font-bold font-fredoka gradient-text flex items-center gap-2">
            ✨ Pixora
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8 font-medium">
            <a href="index.php" class="hover:text-pixora-pink transition-colors">Home</a>
            <a href="#templates" class="hover:text-pixora-purple transition-colors">Templates</a>
            <a href="#features" class="hover:text-pixora-skyblue transition-colors">Features</a>
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-4">
            <!-- Theme Toggle -->
            <button onclick="toggleTheme()" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-slate-800 transition-colors" aria-label="Toggle Dark Mode">
                <svg class="w-6 h-6 hidden dark:block text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <svg class="w-6 h-6 block dark:hidden text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
            </button>

            <?php if(isLoggedIn()): ?>
                <div class="hidden md:flex items-center gap-4">
                    <span class="font-medium text-sm">Hi, <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
                    <a href="dashboard.php" class="btn-primary py-2 px-4 text-sm">Dashboard</a>
                    <a href="backend/auth/logout.php" class="text-sm text-red-500 hover:text-red-600 font-semibold">Logout</a>
                </div>
            <?php else: ?>
                <div class="hidden md:flex gap-3">
                    <a href="login.php" class="font-semibold px-4 py-2 hover:text-pixora-purple transition-colors">Log In</a>
                    <a href="register.php" class="btn-primary py-2 px-5 text-sm">Sign Up</a>
                </div>
            <?php endif; ?>

            <!-- Mobile Menu Button -->
            <button class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </div>
</nav>
<!-- Spacer to prevent content from hiding behind fixed navbar -->
<div class="h-20"></div>
