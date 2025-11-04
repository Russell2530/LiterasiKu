<x-app-layout>
    <x-slot name="header">
        📝 Daftar Jurnal Saya
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <!-- Add Jurnal Button -->
            <div class="mb-8">
                <a href="{{ route('jurnal.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <span class="text-xl">➕</span>
                    <span>Tambah Jurnal Baru</span>
                </a>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 border-2 border-green-400 text-green-800 rounded-xl animate-pulse">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Jurnal List -->
            <div class="grid gap-6">
                @forelse ($jurnals as $jurnal)
                    <div class="card bg-white/80 backdrop-blur-md border-2 border-blue-100 rounded-2xl p-6 shadow-md hover:shadow-xl">
                        <div class="flex flex-col md:flex-row gap-6">
                            <!-- Image -->
                            <div class="md:w-48 flex-shrink-0">
                                    <img src="{{ asset('storage/gambarbuku/'.$jurnal->gambar) }}" alt="Gambar Jurnal" class="w-32 h-32 object-cover">
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-2">
                                    <h3 class="text-2xl font-bold text-gray-800">{{ $jurnal->judul }}</h3>
                                    <span class="text-sm font-semibold text-white bg-blue-600 px-3 py-1 rounded-full">📅 {{ $jurnal->tanggal_baca }}</span>
                                </div>
                                <p class="text-gray-600 leading-relaxed mb-4">{{ Illuminate\Support\Str::limit($jurnal->ringkasan, 150) }}</p>
                                
                                <!-- Action Buttons -->
                                <div class="flex gap-3 flex-wrap">
                                    <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white font-semibold px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105">
                                        <span>✏️</span>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('jurnal.destroy', $jurnal->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus jurnal ini? Tindakan tidak dapat dibatalkan.')" class="inline-flex items-center gap-2 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white font-semibold px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105">
                                            <span>🗑️</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-300 rounded-2xl p-12 text-center">
                        <p class="text-2xl text-blue-900 font-semibold mb-2">📚 Belum ada jurnal</p>
                        <p class="text-blue-700 mb-6">Mulai tulis jurnal Anda sekarang untuk mencatat bacaan favorit!</p>
                        <a href="{{ route('jurnal.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 transform hover:scale-105">
                            <span>➕</span>
                            <span>Buat Jurnal Pertama</span>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
