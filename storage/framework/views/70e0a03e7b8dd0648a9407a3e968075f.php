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
        📝 Tambah Jurnal Baru
     <?php $__env->endSlot(); ?>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white/90 backdrop-blur-md border-2 border-blue-100 shadow-2xl rounded-2xl p-8 md:p-12">
                <form action="<?php echo e(route('jurnal.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <?php echo csrf_field(); ?>

                    <input type="text" value="<?php echo e(auth()->user()->id); ?>" name="user_id" class="hidden">
                    <!-- Judul -->
                    <div class="group">
                        <label for="judul" class="block text-lg font-semibold text-gray-800 mb-2 flex items-center gap-2">
                            <span>📖</span>
                            Judul Jurnal
                        </label>
                        <input 
                            type="text" 
                            name="judul" 
                            id="judul"
                            class="w-full border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-xl p-4 transition-all duration-300 text-gray-700"
                            placeholder="Masukkan judul bacaan Anda" 
                            required
                            value="<?php echo e(old('judul')); ?>"
                        >
                    </div>

                    <!-- Ringkasan -->
                    <div class="group">
                        <label for="ringkasan" class="block text-lg font-semibold text-gray-800 mb-2 flex items-center gap-2">
                            <span>📝</span>
                            Ringkasan Bacaan
                        </label>
                        <textarea 
                            name="ringkasan" 
                            id="ringkasan" 
                            rows="6"
                            class="w-full border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-xl p-4 transition-all duration-300 text-gray-700 resize-none"
                            placeholder="Tuliskan ringkasan atau kesan Anda tentang bacaan..." 
                            required
                        ><?php echo e(old('ringkasan')); ?></textarea>
                    </div>

                    <!-- Tanggal Baca -->
                    <div class="group">
                        <label for="tanggal_baca" class="block text-lg font-semibold text-gray-800 mb-2 flex items-center gap-2">
                            <span>📅</span>
                            Tanggal Baca
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_baca" 
                            id="tanggal_baca"
                            class="w-full border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-xl p-4 transition-all duration-300 text-gray-700"
                            required
                            value="<?php echo e(old('tanggal_baca')); ?>"
                        >
                    </div>

                    <!-- Upload Gambar -->
                    <div class="group">
                        <label for="gambar" class="block text-lg font-semibold text-gray-800 mb-2 flex items-center gap-2">
                            <span>🖼️</span>
                            Unggah Gambar (Sampul Buku)
                        </label>
                        <div class="border-2 border-dashed border-blue-300 rounded-xl p-6 text-center hover:bg-blue-50 transition-colors cursor-pointer">
                            <input 
                                type="file" 
                                name="gambar" 
                                id="gambar" 
                                accept="image/*"
                                class="hidden"
                                onchange="document.getElementById('fileName').textContent = this.files[0]?.name || 'Pilih gambar'"
                            >
                            <label for="gambar" class="cursor-pointer block">
                                <p class="text-4xl mb-2">📸</p>
                                <p class="text-gray-700 font-semibold mb-1">Klik untuk unggah gambar</p>
                                <p class="text-sm text-gray-500">atau drag & drop gambar di sini</p>
                                <p id="fileName" class="text-sm text-blue-600 mt-3 font-semibold">Belum ada gambar dipilih</p>
                            </label>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-4 justify-end pt-4">
                        <a href="<?php echo e(route('jurnal.index')); ?>" class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all duration-300">
                            Batal
                        </a>
                        <button 
                            type="submit"
                            class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                        >
                            💾 Simpan Jurnal
                        </button>
                    </div>
                </form>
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
<?php /**PATH C:\laragon\www\LiterasiKu\resources\views/jurnal/create.blade.php ENDPATH**/ ?>