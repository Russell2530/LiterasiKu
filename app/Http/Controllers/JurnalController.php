<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    // 🏠 Halaman Beranda: daftar jurnal milik siswa yang login
    public function index()
    {
        $jurnals = Jurnal::where('user_id', Auth::id())->latest()->get();
        return view('jurnal.index', compact('jurnals'));
    }

    // ➕ Form tambah jurnal
    public function create()
    {
        return view('jurnal.create');
    }

   public function store(Request $request)
{
    $validateData = $request->validate([
        'user_id' => 'required|exists:users,id',
        'judul' => 'required|string|max:255',
        'ringkasan' => 'required|string',
        'tanggal_baca' => 'required|date',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();

        // simpan langsung di public/storage/gambarbuku
        $destinationPath = public_path('storage/gambarbuku');

        // buat folder jika belum ada
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // pindahkan file
        $file->move($destinationPath, $filename);

        // simpan nama file saja ke database
        $validateData['gambar'] = $filename;
    }

    Jurnal::create($validateData);

    return redirect()->route('siswa.dashboard')->with('success', 'Jurnal berhasil ditambahkan!');
}



    // ✏️ Form edit jurnal
    public function edit(Jurnal $jurnal)
    {
        if ($jurnal->user_id !== Auth::id()) {
            abort(403);
        }

        return view('jurnal.edit', compact('jurnal'));
    }

    // 🔄 Update jurnal
    public function update(Request $request, Jurnal $jurnal)
    {
        if ($jurnal->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'required|string',
            'tanggal_baca' => 'required|date',
        ]);

        $jurnal->update($request->only(['judul', 'ringkasan', 'tanggal_baca']));

        return redirect()->route('siswa.dashboard')->with('success', 'Jurnal berhasil diperbarui!');
    }

    // 🗑️ Hapus jurnal
    public function destroy(Jurnal $jurnal)
    {
        if ($jurnal->user_id !== Auth::id()) {
            abort(403);
        }

        $jurnal->delete();

        return redirect()->route('siswa.dashboard')->with('success', 'Jurnal berhasil dihapus!');
    }

    // 📊 Dashboard guru (lihat semua jurnal + fitur pencarian & filter)
    public function dashboard(Request $request)
    {
        $query = Jurnal::with('user')->latest();

        // 🔍 Filter berdasarkan keyword (nama siswa / judul)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('judul', 'like', "%{$search}%");
        }

        // 📅 Filter berdasarkan tanggal baca
        if ($request->filled('tanggal_baca')) {
            $query->whereDate('tanggal_baca', $request->tanggal_baca);
        }

        $jurnals = $query->get();

        return view('dashboard', compact('jurnals'));
    }
}
