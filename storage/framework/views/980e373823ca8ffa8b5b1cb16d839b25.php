<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LiterasiKu | Catatan Literasi Digital</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <!-- Added comprehensive animations and transitions -->
    <style>
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(37, 99, 235, 0.3);
            }
            50% {
                box-shadow: 0 0 40px rgba(37, 99, 235, 0.6);
            }
        }

        body {
            animation: slideInDown 0.6s ease-out;
        }

        nav {
            animation: slideInDown 0.5s ease-out;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8) !important;
            border-bottom: 2px solid rgba(37, 99, 235, 0.1);
        }

        .hero-section {
            animation: slideInUp 0.8s ease-out;
        }

        .feature-card {
            animation: slideInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.3s; }
        .feature-card:nth-child(3) { animation-delay: 0.5s; }

        .feature-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(37, 99, 235, 0.2);
        }

        .btn-primary {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary {
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            background-color: #1e40af !important;
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.2);
        }

        .logo-text {
            animation: float 3s ease-in-out infinite;
        }

        .icon-float {
            animation: float 3.5s ease-in-out infinite;
        }

        .section-title {
            animation: slideInDown 0.7s ease-out;
        }

        .cta-box {
            animation: scaleIn 0.6s ease-out;
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            background-size: 200% 200%;
            animation: scaleIn 0.6s ease-out, gradientShift 6s ease-in-out infinite;
        }

        .nav-link {
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2563eb, #1e40af);
            transition: width 0.3s ease;
        }

        .nav-link:hover:after {
            width: 100%;
        }

        .feature-icon {
            display: inline-block;
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: float 4s ease-in-out infinite;
        }

        .feature-icon:nth-child(1) { animation-delay: 0s; }
        .feature-icon:nth-child(2) { animation-delay: 0.2s; }
        .feature-icon:nth-child(3) { animation-delay: 0.4s; }

        .bg-glow {
            position: relative;
        }

        .bg-glow:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .footer-section {
            animation: slideInUp 0.8s ease-out;
        }
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- Modern navbar with backdrop blur and enhanced styling -->
    <nav class="sticky top-0 z-50 bg-white shadow-md py-4 px-8 flex justify-between items-center">
        <a href="/" class="flex items-center gap-2 group">
            <span class="text-3xl logo-text">📚</span>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">LiterasiKu</h1>
        </a>
        <div class="space-x-4 flex items-center">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(auth()->user()->role === 'guru' ? route('dashboard') : route('jurnal.index')); ?>" 
                   class="nav-link text-blue-700 font-medium hover:text-blue-800">Dashboard</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium nav-link">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="nav-link text-blue-700 font-medium hover:text-blue-800">Masuk</a>
                <a href="<?php echo e(route('register')); ?>" class="btn-secondary bg-blue-600 text-white px-5 py-2 rounded-lg font-medium">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Enhanced hero section with gradient and better typography -->
    <section class="hero-section text-center py-32 bg-gradient-to-b from-blue-50 via-white to-blue-50 relative overflow-hidden">
        <div class="absolute inset-0 bg-grid-pattern opacity-5 pointer-events-none"></div>
        <div class="max-w-4xl mx-auto px-6 relative z-10">
            <div class="mb-6 inline-block">
                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">✨ Platform Literasi Digital</span>
            </div>
            <h2 class="text-5xl md:text-6xl font-bold text-blue-800 mb-6 leading-tight">
                Membiasakan <span class="bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Literasi Digital</span> di Sekolah
            </h2>
            <p class="text-gray-700 text-xl md:text-2xl max-w-3xl mx-auto mb-8 leading-relaxed">
                LiterasiKu membantu siswa menulis dan menyimpan jurnal baca mereka secara online, 
                sekaligus memudahkan guru memantau perkembangan literasi siswa dengan mudah.
            </p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="<?php echo e(route('register')); ?>" class="btn-primary bg-blue-600 text-white px-8 py-4 rounded-lg text-lg font-semibold shadow-lg">
                    🚀 Mulai Sekarang
                </a>
                <a href="#fitur" class="btn-secondary bg-white border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-lg text-lg font-semibold">
                    ⬇️ Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Modern features section with enhanced card design -->
    <section id="fitur" class="max-w-6xl mx-auto py-24 px-6">
        <div class="text-center mb-16">
            <h3 class="section-title text-4xl font-bold text-blue-800 mb-4">⚙️ Fitur Utama</h3>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Semua fitur yang Anda butuhkan untuk meningkatkan literasi digital</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature card 1 with enhanced styling and hover effects -->
            <div class="feature-card group">
                <div class="h-full bg-white rounded-2xl p-8 border border-blue-100 shadow-md hover:shadow-2xl transition-all duration-300">
                    <div class="mb-4 text-4xl inline-block group-hover:scale-110 transition-transform duration-300">📝</div>
                    <h4 class="font-bold text-xl text-blue-800 mb-4">Jurnal Literasi</h4>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Siswa bisa menulis, mengedit, dan menghapus jurnal bacaan mereka dengan interface yang mudah dan intuitif.
                    </p>
                    <div class="text-blue-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">→ Baca Selengkapnya</div>
                </div>
            </div>

            <!-- Feature card 2 -->
            <div class="feature-card group">
                <div class="h-full bg-white rounded-2xl p-8 border border-blue-100 shadow-md hover:shadow-2xl transition-all duration-300">
                    <div class="mb-4 text-4xl inline-block group-hover:scale-110 transition-transform duration-300">👩‍🏫</div>
                    <h4 class="font-bold text-xl text-blue-800 mb-4">Dashboard Guru</h4>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Guru dapat melihat seluruh jurnal siswa dan memantau kemajuan literasi mereka secara real-time dan terstruktur.
                    </p>
                    <div class="text-blue-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">→ Baca Selengkapnya</div>
                </div>
            </div>

            <!-- Feature card 3 -->
            <div class="feature-card group">
                <div class="h-full bg-white rounded-2xl p-8 border border-blue-100 shadow-md hover:shadow-2xl transition-all duration-300">
                    <div class="mb-4 text-4xl inline-block group-hover:scale-110 transition-transform duration-300">📘</div>
                    <h4 class="font-bold text-xl text-blue-800 mb-4">Dokumentasi Mudah</h4>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Panduan penggunaan tersedia langsung dalam website dengan bahasa yang mudah dipahami oleh semua kalangan.
                    </p>
                    <div class="text-blue-600 font-semibold group-hover:translate-x-2 transition-transform duration-300">→ Baca Selengkapnya</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA section with gradient background -->
    <section class="cta-box my-16 mx-6 md:mx-12 rounded-2xl p-12 text-white text-center">
        <h3 class="text-3xl md:text-4xl font-bold mb-4">Siap Meningkatkan Literasi Digital?</h3>
        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
            Bergabunglah dengan ribuan siswa dan guru yang telah merasakan manfaat LiterasiKu dalam meningkatkan literasi digital mereka.
        </p>
        <a href="<?php echo e(route('register')); ?>" class="inline-block btn-primary bg-white text-blue-700 px-8 py-3 rounded-lg font-bold text-lg shadow-lg hover:bg-blue-50">
            Daftar Gratis Sekarang
        </a>
    </section>

    <!-- Enhanced footer with modern design -->
    <footer class="footer-section text-center py-8 bg-gradient-to-r from-blue-800 to-blue-900 text-white mt-20">
        <div class="max-w-6xl mx-auto px-6">
            <p class="mb-2 font-medium">&copy; <?php echo e(date('Y')); ?> LiterasiKu — Platform Literasi Digital Sekolah</p>
            <p class="text-blue-100 text-sm">Dikembangkan untuk mendukung kegiatan literasi digital dan penulisan kreatif siswa Indonesia</p>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\LiterasiKu\resources\views/welcome.blade.php ENDPATH**/ ?>