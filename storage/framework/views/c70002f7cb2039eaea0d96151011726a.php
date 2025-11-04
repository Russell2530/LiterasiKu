<!-- Updated navbar to use lighter colors matching welcome page: white background instead of dark, blue-700 text, blue-50 buttons -->
<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white border-b-2 border-blue-600 shadow-lg transition-all duration-300">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Left Side: Logo + Links -->
            <div class="flex items-center space-x-8">
                <!-- Logo with animation -->
                <div class="shrink-0 flex items-center">
                    <a href="<?php echo e(route('dashboard')); ?>" class="group relative flex items-center space-x-2 transition-all duration-300 hover:scale-105">
                        
                        <span class="hidden sm:inline font-bold text-lg bg-gradient-to-r from-blue-700 to-blue-800 bg-clip-text text-transparent">LiterasiKu</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:flex">
                    <a href="<?php echo e(route('dashboard')); ?>" class="group relative px-3 py-2 text-sm font-medium transition-all duration-300 <?php echo e(request()->routeIs('dashboard') ? 'text-gray-700 hover:text-blue-700'  : 'text-gray-700 hover:text-blue-700'); ?>">
                        Dashboard
                        <!-- Animated underline using blue-700 -->
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-700 rounded-full transition-all duration-300 group-hover:w-full <?php echo e(request()->routeIs('dashboard') ? 'w-full' : ''); ?>"></span>
                    </a>
                </div>
                <div class="hidden space-x-2 sm:-my-px sm:flex">
                    <a href="<?php echo e(route('dokumentasi')); ?>" class="group relative px-3 py-2 text-sm font-medium transition-all duration-300 <?php echo e(request()->routeIs('dashboard') ? 'text-gray-700 hover:text-blue-700'  : 'text-gray-700 hover:text-blue-700'); ?>">
                        Dokumentasi
                        <!-- Animated underline using blue-700 -->
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-700 rounded-full transition-all duration-300 group-hover:w-full <?php echo e(request()->routeIs('dashboard') ? 'w-full' : ''); ?>"></span>
                    </a>
                </div>
            </div>

            <!-- Right Side: User Menu + Hamburger -->
            <div class="flex items-center space-x-4">
                <!-- Settings Dropdown for Desktop -->
                <div class="hidden sm:flex sm:items-center">
                    <div class="relative group">
                        <button class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg bg-gradient-to-r from-blue-50 to-white border-2 border-blue-600 text-blue-700 text-sm font-medium transition-all duration-300 hover:shadow-lg hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2">
                            <!-- Avatar with blue gradient -->
                            <div class="relative w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-800 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-md">
                                <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                            </div>
                            <span><?php echo e(Auth::user()->name); ?></span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>

                        <!-- Dropdown menu with light blue colors -->
                        <div class="absolute right-0 mt-2 w-48 rounded-lg bg-white shadow-xl border-2 border-blue-600 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-1 group-hover:translate-y-0 z-50">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 first:rounded-t-lg transition-colors duration-200 flex items-center space-x-2 hover:text-blue-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>Profile</span>
                            </a>

                            <!-- Logout Form -->
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="block">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 last:rounded-b-lg transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Hamburger Menu for Mobile -->
                <div class="sm:hidden">
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-700">
                        <svg class="w-6 h-6 transition-transform duration-300" :class="{'rotate-90': open}" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <!-- Mobile menu with light background colors matching welcome -->
    <div :class="{'max-h-64': open, 'max-h-0': !open}" class="overflow-hidden sm:hidden transition-all duration-300 ease-in-out bg-white border-t-2 border-blue-600">
        <div class="px-4 py-4 space-y-2">
            <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-3 rounded-lg text-gray-700 font-medium transition-all duration-200 <?php echo e(request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-700' : 'hover:bg-blue-50'); ?>">
                Dashboard
            </a>
        </div>

        <!-- Responsive User Info & Settings -->
        <div class="border-t-2 border-blue-600 px-4 py-4">
            <div class="flex items-center space-x-3 mb-4">
                <div class="relative w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-md">
                    <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                </div>
                <div>
                    <div class="font-semibold text-blue-800"><?php echo e(Auth::user()->name); ?></div>
                    <div class="text-xs text-gray-500"><?php echo e(Auth::user()->email); ?></div>
                </div>
            </div>

            <div class="space-y-2">
                <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200">
                    Profile
                </a>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-left px-4 py-2 rounded-lg text-red-600 hover:bg-red-50 transition-colors duration-200">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\LiterasiKu\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>