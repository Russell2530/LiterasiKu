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
        📘 Dokumentasi Penggunaan LiterasiKu
     <?php $__env->endSlot(); ?>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Navigation Tabs -->
            <div class="flex gap-4 mb-8 flex-wrap">
                <button class="tab-btn active bg-gradient-to-r from-blue-600 to-blue-800 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300" onclick="showTab('siswa')">
                    👩‍🎓 Panduan Siswa
                </button>
                <button class="tab-btn bg-white border-2 border-blue-300 text-blue-700 px-6 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-300" onclick="showTab('guru')">
                    👨‍🏫 Panduan Guru
                </button>
                <button class="tab-btn bg-white border-2 border-blue-300 text-blue-700 px-6 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-300" onclick="showTab('umum')">
                    💡 Informasi Umum
                </button>
            </div>

            <!-- Tab Contents -->
            <!-- Panduan Siswa -->
            <div id="siswa" class="tab-content active">
                <div class="bg-gradient-to-br from-blue-50 to-white border-2 border-blue-200 rounded-2xl p-8 shadow-md">
                    <h2 class="text-3xl font-bold text-blue-900 mb-6 flex items-center gap-3">
                        <span class="text-4xl">👩‍🎓</span>
                        Panduan untuk Siswa
                    </h2>
                    <ul class="space-y-4">
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-blue-800 transition-colors">1</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Login dengan akun Anda</p>
                                <p class="text-gray-600 mt-1">Masukkan email dan password yang sudah terdaftar untuk mengakses LiterasiKu.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-blue-800 transition-colors">2</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Buka halaman <strong>"Daftar Jurnal Saya"</strong></p>
                                <p class="text-gray-600 mt-1">Di sini Anda dapat melihat semua jurnal yang sudah dibuat.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-blue-800 transition-colors">3</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Klik tombol <strong>"Tambah Jurnal Baru"</strong></p>
                                <p class="text-gray-600 mt-1">Isi formulir dengan judul buku, ringkasan bacaan, tanggal baca, dan gambar sampul.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-blue-800 transition-colors">4</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Klik tombol <strong>"Simpan Jurnal"</strong></p>
                                <p class="text-gray-600 mt-1">Jurnal Anda telah tersimpan dan dapat dilihat di daftar jurnal.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-blue-800 transition-colors">5</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Edit atau Hapus jurnal</p>
                                <p class="text-gray-600 mt-1">Gunakan tombol <strong>Edit</strong> untuk mengubah jurnal atau <strong>Hapus</strong> untuk menghapusnya.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Panduan Guru -->
            <div id="guru" class="tab-content hidden">
                <div class="bg-gradient-to-br from-purple-50 to-white border-2 border-purple-200 rounded-2xl p-8 shadow-md">
                    <h2 class="text-3xl font-bold text-purple-900 mb-6 flex items-center gap-3">
                        <span class="text-4xl">👨‍🏫</span>
                        Panduan untuk Guru
                    </h2>
                    <ul class="space-y-4">
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-purple-800 transition-colors">1</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Login sebagai Guru</p>
                                <p class="text-gray-600 mt-1">Gunakan akun guru (admin) yang sudah terdaftar untuk login ke sistem.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-purple-800 transition-colors">2</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Buka <strong>"Dashboard Guru"</strong></p>
                                <p class="text-gray-600 mt-1">Lihat seluruh daftar jurnal yang telah dibuat oleh siswa Anda.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-purple-800 transition-colors">3</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Gunakan fitur pencarian</p>
                                <p class="text-gray-600 mt-1">Cari jurnal berdasarkan nama siswa, judul bacaan, atau tanggal baca.</p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start group">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold group-hover:bg-purple-800 transition-colors">4</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-lg">Pantau perkembangan siswa</p>
                                <p class="text-gray-600 mt-1">Gunakan data ini untuk memantau perkembangan literasi siswa setiap minggu atau bulan.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Informasi Umum -->
            <div id="umum" class="tab-content hidden">
                <div class="bg-gradient-to-br from-green-50 to-white border-2 border-green-200 rounded-2xl p-8 shadow-md">
                    <h2 class="text-3xl font-bold text-green-900 mb-6 flex items-center gap-3">
                        <span class="text-4xl">💡</span>
                        Informasi Umum
                    </h2>
                    <div class="space-y-6">
                        <div class="p-4 bg-green-100 border-l-4 border-green-600 rounded-lg">
                            <h3 class="font-semibold text-green-900 text-lg mb-2">Tentang LiterasiKu</h3>
                            <p class="text-gray-700">
                                <strong>LiterasiKu</strong> adalah aplikasi sederhana yang dirancang khusus untuk mendukung kegiatan literasi digital di sekolah. 
                                Aplikasi ini memungkinkan siswa untuk menulis dan menyimpan jurnal bacaan mereka, 
                                sementara guru dapat memantau perkembangan literasi siswa secara real-time.
                            </p>
                        </div>

                        <div class="p-4 bg-blue-100 border-l-4 border-blue-600 rounded-lg">
                            <h3 class="font-semibold text-blue-900 text-lg mb-2">Keamanan Data</h3>
                            <p class="text-gray-700">
                                Semua data jurnal Anda disimpan dengan aman di server kami. Hanya akun Anda yang dapat mengakses jurnal pribadi Anda. 
                                Guru hanya dapat melihat jurnal siswa mereka tanpa dapat mengubah atau menghapusnya.
                            </p>
                        </div>

                        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-600 rounded-lg">
                            <h3 class="font-semibold text-yellow-900 text-lg mb-2">Tips Menggunakan LiterasiKu</h3>
                            <ul class="text-gray-700 space-y-2 list-disc pl-5">
                                <li>Tulis ringkasan yang jelas dan deskriptif tentang buku yang Anda baca.</li>
                                <li>Unggah gambar sampul buku untuk membuat jurnal lebih menarik.</li>
                                <li>Perbarui jurnal Anda secara rutin untuk mencatat bacaan baru.</li>
                                <li>Gunakan fitur pencarian untuk menemukan jurnal lama dengan cepat.</li>
                            </ul>
                        </div>

                        <div class="p-4 bg-purple-100 border-l-4 border-purple-600 rounded-lg">
                            <h3 class="font-semibold text-purple-900 text-lg mb-2">Dukungan Teknis</h3>
                            <p class="text-gray-700">
                                Jika Anda mengalami masalah teknis atau memiliki pertanyaan tentang LiterasiKu, 
                                silakan hubungi admin sekolah atau guru yang mengelola sistem ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Remove active state from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.remove('bg-gradient-to-r', 'from-blue-600', 'to-blue-800', 'text-white');
                btn.classList.add('bg-white', 'border-2', 'border-blue-300', 'text-blue-700', 'hover:bg-blue-50');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.remove('hidden');
            
            // Add active state to clicked button
            event.target.classList.add('active');
            event.target.classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-800', 'text-white');
            event.target.classList.remove('bg-white', 'border-2', 'border-blue-300', 'text-blue-700', 'hover:bg-blue-50');
        }
    </script>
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
<?php /**PATH C:\laragon\www\LiterasiKu\resources\views/dokumentasi.blade.php ENDPATH**/ ?>