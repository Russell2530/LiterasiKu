<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <!-- Added smooth animations and transitions -->
        <style>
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

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }

            @keyframes slideInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-20px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            body {
                animation: fadeIn 0.6s ease-out;
            }

            .form-container {
                animation: slideInUp 0.7s ease-out;
            }

            .logo-container {
                animation: slideInLeft 0.8s ease-out;
            }

            input:focus, textarea:focus, select:focus {
                transition: all 0.3s ease;
            }

            button {
                transition: all 0.3s ease;
            }

            button:hover {
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-blue-50 via-white to-blue-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <!-- Logo Section -->
            <div class="logo-container mb-8">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-2xl">📚</span>
                    </div>
                    <span class="text-3xl font-bold bg-gradient-to-r from-blue-700 to-blue-900 bg-clip-text text-transparent">LiterasiKu</span>
                </a>
            </div>

            <!-- Form Container -->
            <div class="w-full sm:max-w-md form-container">
                <div class="bg-white/80 backdrop-blur-md shadow-2xl rounded-2xl overflow-hidden border border-blue-100">
                    <div class="h-1 bg-gradient-to-r from-blue-600 to-blue-800"></div>
                    <div class="px-8 py-8">
                        <?php echo e($slot); ?>

                    </div>
                </div>
            </div>

            <!-- Decorative elements -->
            <div class="fixed top-10 right-10 w-32 h-32 bg-blue-200 rounded-full opacity-10 blur-3xl pointer-events-none"></div>
            <div class="fixed bottom-10 left-10 w-40 h-40 bg-blue-300 rounded-full opacity-10 blur-3xl pointer-events-none"></div>
        </div>
    </body>
</html>
<?php /**PATH C:\laragon\www\LiterasiKu\resources\views/layouts/guest.blade.php ENDPATH**/ ?>