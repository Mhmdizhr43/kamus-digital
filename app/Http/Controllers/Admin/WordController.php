<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Word;
use App\Models\Language;
use Illuminate\Http\Request;
// Import untuk Excel
use App\Imports\WordsImport;
use Maatwebsite\Excel\Facades\Excel;
// Import untuk Reset Database (Truncate aman)
use Illuminate\Support\Facades\Schema;

class WordController extends Controller
{
    /**
     * Menampilkan daftar kosakata dengan fitur PENCARIAN & PAGINATION.
     */
    public function index(Request $request)
    {
        // 1. Mulai Query dengan Eager Loading
        $query = Word::with('language');

        // 2. LOGIKA PENCARIAN (Fitur Baru)
        if ($request->filled('search')) {
            $search = $request->search;
            
            // Cari di kolom 'word' (kata daerah) ATAU 'meaning' (arti)
            $query->where(function($q) use ($search) {
                $q->where('word', 'like', '%' . $search . '%')
                  ->orWhere('meaning', 'like', '%' . $search . '%');
            });
        }

        // 3. Ambil data (10 per halaman) & pertahankan query string saat pindah halaman
        $words = $query->latest()->paginate(10)->withQueryString();

        return view('admin.words.index', compact('words'));
    }

    /**
     * Menampilkan form tambah data.
     */
    public function create()
    {
        $languages = Language::all();
        return view('admin.words.create', compact('languages'));
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'word' => 'required|string|max:255',
            'meaning' => 'required|string',
            'language_id' => 'required|exists:languages,id',
            'example_sentence' => 'nullable|string',
        ]);

        Word::create($request->all());

        return redirect()->route('admin.words.index')
            ->with('success', 'Kosakata berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit data.
     */
    public function edit($id)
    {
        // Menggunakan findOrFail agar jika ID tidak ada langsung 404
        $word = Word::findOrFail($id);
        $languages = Language::all();
        return view('admin.words.edit', compact('word', 'languages'));
    }

    /**
     * Update data yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'word' => 'required|string|max:255',
            'meaning' => 'required|string',
            'language_id' => 'required|exists:languages,id',
            'example_sentence' => 'nullable|string',
        ]);

        $word = Word::findOrFail($id);
        $word->update($request->all());

        return redirect()->route('admin.words.index')
            ->with('success', 'Kosakata berhasil diperbarui!');
    }

    /**
     * Hapus satu data.
     */
    public function destroy($id)
    {
        $word = Word::findOrFail($id);
        $word->delete();
        
        return redirect()->route('admin.words.index')
            ->with('success', 'Kosakata dihapus.');
    }

    /**
     * FUNGSI: IMPORT EXCEL
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new WordsImport, $request->file('file'));
            return redirect()->route('admin.words.index')
                ->with('success', 'Data Excel berhasil diimport! Database telah diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * FUNGSI: HAPUS SEMUA DATA (RESET)
     */
    public function destroyAll()
    {
        // Matikan pengecekan Foreign Key sementara agar truncate aman
        Schema::disableForeignKeyConstraints();

        // Kosongkan tabel (Reset ID kembali ke 1)
        Word::truncate();

        // Hidupkan kembali pengecekan Foreign Key
        Schema::enableForeignKeyConstraints();

        return redirect()->route('admin.words.index')
            ->with('success', 'SEMUA data kosakata berhasil dihapus. Database bersih.');
    }
}