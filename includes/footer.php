    <footer class="mt-auto bg-white/50 dark:bg-slate-900/50 backdrop-blur-md border-t border-white/20 dark:border-slate-800 py-8">
        <div class="container mx-auto px-6 text-center">
            <h3 class="text-2xl font-bold font-fredoka gradient-text mb-4">Pixora ✨</h3>
            <p class="text-pixora-light-text-secondary dark:text-pixora-dark-text-secondary mb-6">Create aesthetic photobooth memories directly from your browser.</p>
            <div class="flex justify-center gap-6 mb-6">
                <a href="#" class="text-gray-400 hover:text-pixora-pink transition-colors"><i class="fab fa-instagram text-xl"></i> Instagram</a>
                <a href="#" class="text-gray-400 hover:text-pixora-purple transition-colors"><i class="fab fa-tiktok text-xl"></i> TikTok</a>
                <a href="#" class="text-gray-400 hover:text-pixora-skyblue transition-colors"><i class="fab fa-pinterest text-xl"></i> Pinterest</a>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">© <?= date('Y'); ?> Pixora Photobooth. All rights reserved.</p>
        </div>
    </footer>

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
            offset: 50
        });
    </script>
    
    <!-- Theme Toggle JS -->
    <script src="assets/js/theme.js"></script>
</body>
</html>
