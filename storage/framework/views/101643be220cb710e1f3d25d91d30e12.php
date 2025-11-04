<?php
use Illuminate\Support\Str;

$colors = [
    'bg-blue-100 text-blue-800',
    'bg-green-100 text-green-800',
    'bg-purple-100 text-purple-800',
    'bg-yellow-100 text-yellow-800',
    'bg-red-100 text-red-800',
    'bg-pink-100 text-pink-800',
    'bg-indigo-100 text-indigo-800',
];
?>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        📊 Dashboard Guru
     <?php $__env->endSlot(); ?>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Stats Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="card bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-semibold mb-1">Total Jurnal</p>
                            <p class="text-4xl font-bold"><?php echo e($jurnals->count()); ?></p>
                        </div>
                        <div class="text-5xl opacity-50">📚</div>
                    </div>
                </div>
                
                <div class="card bg-gradient-to-br from-purple-500 to-purple-700 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-semibold mb-1">Total Siswa</p>
                            <p class="text-4xl font-bold"><?php echo e(\App\Models\User::where('role', 'siswa')->count()); ?></p>
                        </div>
                        <div class="text-5xl opacity-50">👥</div>
                    </div>
                </div>

                <div class="card bg-gradient-to-br from-green-500 to-emerald-700 text-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-semibold mb-1">Jurnal Hari Ini</p>
                            <p class="text-4xl font-bold"><?php echo e($jurnals->where('created_at', '>=', now()->startOfDay())->count()); ?></p>
                        </div>
                        <div class="text-5xl opacity-50">✨</div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter Section -->
            <div class="bg-white/90 backdrop-blur-md border-2 border-blue-100 rounded-2xl p-6 shadow-md mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span>🔍</span>
                    Cari & Filter Jurnal
                </h3>
                <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="flex flex-col md:flex-row gap-4">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari nama siswa atau judul..." 
                        value="<?php echo e(request('search')); ?>"
                        class="flex-1 border-2 border-gray-200 rounded-xl p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                    >
                    <input 
                        type="date" 
                        name="tanggal_baca"
                        value="<?php echo e(request('tanggal_baca')); ?>"
                        class="border-2 border-gray-200 rounded-xl p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                    >
                    <button 
                        type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 transform hover:scale-105 whitespace-nowrap"
                    >
                        🔎 Cari
                    </button>
                    <a 
                        href="<?php echo e(route('dashboard')); ?>" 
                        class="border-2 border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-xl hover:bg-gray-100 transition-all whitespace-nowrap text-center"
                    >
                        Reset
                    </a>
                </form>
            </div>

            <!-- Table Section -->
            <div class="bg-white/90 backdrop-blur-md border-2 border-blue-100 rounded-2xl shadow-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
                                <th class="px-6 py-4 text-left font-semibold">👤 Nama Siswa</th>
                                <th class="px-6 py-4 text-left font-semibold">📖 Judul Bacaan</th>
                                <th class="px-6 py-4 text-left font-semibold">🖼️ Gambar</th>
                                <th class="px-6 py-4 text-left font-semibold">📅 Tanggal Baca</th>
                                <th class="px-6 py-4 text-left font-semibold">📝 Ringkasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $jurnals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jurnal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-blue-50 transition-colors">
                                    <!-- Nama Siswa dengan warna berbeda -->
                                    <td class="px-6 py-4">
                                        <?php
                                            $colorClass = $colors[$jurnal->user->id % count($colors)];
                                        ?>
                                        <span class="inline-block <?php echo e($colorClass); ?> px-3 py-1 rounded-full font-semibold text-sm">
                                            <?php echo e($jurnal->user->name); ?>

                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-800"><?php echo e($jurnal->judul); ?></p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?php if($jurnal->gambar): ?>
                                            <img 
                                                src="<?php echo e(asset('storage/gambarbuku/' . $jurnal->gambar)); ?>" 
                                                alt="Gambar Jurnal" 
                                                class="h-16 w-12 object-cover rounded-lg shadow-md hover:shadow-lg transition-shadow"
                                            >
                                        <?php else: ?>
                                            <span class="text-gray-400 text-sm">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-600 font-medium"><?php echo e($jurnal->tanggal_baca); ?></span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600 line-clamp-2"><?php echo e(Str::limit($jurnal->ringkasan, 80)); ?></p>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <p class="text-2xl mb-2">📚</p>
                                            <p class="text-gray-600 font-semibold">Belum ada jurnal ditemukan</p>
                                            <p class="text-sm text-gray-500 mt-1">Coba ubah filter pencarian Anda</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\LiterasiKu\resources\views/dashboard.blade.php ENDPATH**/ ?>