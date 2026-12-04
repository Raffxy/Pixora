<?php
$page_title = "Home";
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="relative pt-20 pb-32 overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute -top-20 -left-20 w-96 h-96 bg-pixora-pink/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-20 -right-20 w-96 h-96 bg-pixora-purple/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-40 w-96 h-96 bg-pixora-skyblue/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- Left Text Content -->
            <div class="flex-1 text-center lg:text-left" data-aos="fade-up">
                <div class="inline-block px-4 py-2 rounded-full glass-card text-sm font-semibold text-pixora-purple mb-6">
                    🎉 #1 Aesthetic Web Photobooth
                </div>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold font-outfit mb-6 leading-tight">
                    Create Aesthetic <br>
                    <span class="gradient-text">Photobooth Memories</span> 📸
                </h1>
                <p class="text-lg text-pixora-light-text-secondary dark:text-pixora-dark-text-secondary mb-8 max-w-2xl mx-auto lg:mx-0 font-nunito">
                    Fun, colorful, and customizable photobooth experience for everyone. No app downloads required. Just strike a pose, add stickers, and download!
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="editor.php" class="btn-primary w-full sm:w-auto text-lg px-8 py-4 flex items-center justify-center gap-2">
                        Start Creating <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#templates" class="btn-secondary w-full sm:w-auto text-lg px-8 py-4">
                        Explore Templates
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="mt-12 flex items-center justify-center lg:justify-start gap-8 border-t border-gray-200 dark:border-slate-800 pt-8">
                    <div>
                        <h4 class="text-3xl font-bold font-fredoka gradient-text">50+</h4>
                        <p class="text-sm font-medium text-gray-500">Aesthetic Frames</p>
                    </div>
                    <div>
                        <h4 class="text-3xl font-bold font-fredoka gradient-text">Realtime</h4>
                        <p class="text-sm font-medium text-gray-500">Camera Filters</p>
                    </div>
                    <div>
                        <h4 class="text-3xl font-bold font-fredoka gradient-text">100+</h4>
                        <p class="text-sm font-medium text-gray-500">Cute Stickers</p>
                    </div>
                </div>
            </div>

            <!-- Right Hero Image (CSS Photostrip) -->
            <div class="flex-1 relative w-full max-w-md mx-auto" data-aos="fade-left" data-aos-delay="200">
                <!-- Floating Photostrip wrapper -->
                <div class="relative transform rotate-3 hover:rotate-0 transition-transform duration-500 hover:scale-105 z-10">
                    <div class="bg-white p-4 pb-16 rounded-lg shadow-2xl border border-gray-100">
                        <!-- Strip top pattern -->
                        <div class="flex justify-between items-center mb-4 px-2">
                            <span class="text-xs font-bold text-gray-400 font-poppins">PIXORA FILM</span>
                            <span class="text-xs font-bold text-gray-400 font-poppins">ISO 400</span>
                        </div>
                        
                        <!-- Photos Container -->
                        <div class="space-y-4">
                            <!-- Photo 1 -->
                            <div class="w-full aspect-[4/3] bg-gradient-to-tr from-pink-300 to-purple-300 rounded-md overflow-hidden relative">
                                <div class="absolute inset-0 bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <span class="text-4xl">✌️</span>
                                </div>
                            </div>
                            <!-- Photo 2 -->
                            <div class="w-full aspect-[4/3] bg-gradient-to-tr from-purple-300 to-blue-300 rounded-md overflow-hidden relative">
                                <div class="absolute inset-0 bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <span class="text-4xl">😘</span>
                                </div>
                            </div>
                            <!-- Photo 3 -->
                            <div class="w-full aspect-[4/3] bg-gradient-to-tr from-blue-300 to-teal-300 rounded-md overflow-hidden relative">
                                <div class="absolute inset-0 bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <span class="text-4xl">✨</span>
                                </div>
                            </div>
                        </div>

                        <!-- Strip Bottom Text -->
                        <div class="absolute bottom-4 left-0 w-full text-center">
                            <h3 class="font-dancing text-2xl text-gray-800" style="font-family: 'Dancing Script', cursive;">Besties Forever</h3>
                            <p class="text-xs text-gray-400 mt-1">2026.05.13</p>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Elements behind -->
                <div class="absolute -top-10 -right-10 text-6xl animate-bounce" style="animation-duration: 3s;">✨</div>
                <div class="absolute bottom-10 -left-10 text-5xl animate-bounce" style="animation-duration: 4s;">💖</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 bg-white/30 dark:bg-slate-900/30">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold font-outfit mb-4">Why You'll Love Pixora</h2>
            <p class="text-pixora-light-text-secondary dark:text-pixora-dark-text-secondary max-w-2xl mx-auto">Everything you need to create the perfect photostrip.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="glass-card p-8 rounded-3xl text-center hover:-translate-y-2 transition-transform duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 mx-auto bg-pink-100 dark:bg-pink-900/30 text-pink-500 rounded-2xl flex items-center justify-center text-2xl mb-6">📸</div>
                <h3 class="text-xl font-bold mb-3">Realtime Camera</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Apply beautiful filters live before you even snap the picture.</p>
            </div>
            <!-- Feature 2 -->
            <div class="glass-card p-8 rounded-3xl text-center hover:-translate-y-2 transition-transform duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 mx-auto bg-purple-100 dark:bg-purple-900/30 text-purple-500 rounded-2xl flex items-center justify-center text-2xl mb-6">🎨</div>
                <h3 class="text-xl font-bold mb-3">Custom Frames</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Choose from Pinterest-worthy and Korean photobooth styles.</p>
            </div>
            <!-- Feature 3 -->
            <div class="glass-card p-8 rounded-3xl text-center hover:-translate-y-2 transition-transform duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 mx-auto bg-blue-100 dark:bg-blue-900/30 text-blue-500 rounded-2xl flex items-center justify-center text-2xl mb-6">🧸</div>
                <h3 class="text-xl font-bold mb-3">Cute Stickers</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Decorate your photos with ribbons, stars, and doodles.</p>
            </div>
            <!-- Feature 4 -->
            <div class="glass-card p-8 rounded-3xl text-center hover:-translate-y-2 transition-transform duration-300" data-aos="fade-up" data-aos-delay="400">
                <div class="w-16 h-16 mx-auto bg-green-100 dark:bg-green-900/30 text-green-500 rounded-2xl flex items-center justify-center text-2xl mb-6">⬇️</div>
                <h3 class="text-xl font-bold mb-3">HQ Export</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Download high-resolution PNGs ready for printing.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-24">
    <div class="container mx-auto px-6">
        <div class="glass-card rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden" data-aos="zoom-in">
            <div class="absolute inset-0 bg-gradient-to-r from-pixora-pink/20 via-pixora-purple/20 to-pixora-skyblue/20 mix-blend-overlay"></div>
            <div class="relative z-10">
                <h2 class="text-4xl md:text-5xl font-bold font-outfit mb-6">Ready to strike a pose?</h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-10 max-w-xl mx-auto">Join the fun and start creating your own aesthetic photostrips for free.</p>
                <a href="editor.php" class="btn-primary text-xl px-10 py-5 inline-block">Open Photobooth</a>
            </div>
        </div>
    </div>
</section>

<style>
/* Custom animations that we couldn't easily add via Tailwind config without modifying the file */
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
.animation-delay-4000 {
  animation-delay: 4s;
}
</style>

<!-- Custom Font for Photostrip Bottom Text -->
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

<?php require_once 'includes/footer.php'; ?>
