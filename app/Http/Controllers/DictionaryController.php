<?php

namespace App\Http\Controllers;

use App\Models\Word;
use App\Models\Language;
use Illuminate\Http\Request;

class DictionaryController extends Controller
{
    /**
     * Menampilkan halaman depan dengan fitur pencarian & filter.
     */
    public function index(Request $request)
    {
        // 1. Ambil semua data Bahasa untuk mengisi Dropdown Filter
        $languages = Language::orderBy('name', 'asc')->get();

        // 2. Mulai Query dasar ke tabel Word (dengan relasi language)
        $query = Word::with('language');

        // 3. Logika Filter Bahasa (Jika user memilih bahasa tertentu)
        if ($request->filled('language_id')) {
            $query->where('language_id', $request->language_id);
        }

        // 4. Logika Pencarian Kata (Keyword)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            
            // PENTING: Menggunakan Grouping (function($q))
            // Ini memastikan logika "ATAU" (OR) hanya berlaku di dalam kurung pencarian kata,
            // sehingga tidak menabrak filter bahasa yang sudah dipilih di atas.
            $query->where(function($q) use ($keyword) {
                $q->where('word', 'like', '%' . $keyword . '%')       // Cari di kata daerah
                  ->orWhere('meaning', 'like', '%' . $keyword . '%'); // ATAU cari di arti indonesia
            });
        }

        // 5. Eksekusi Query Utama (Hasil Pencarian)
        $words = $query->latest()->paginate(12)->withQueryString();

        // 6. LOGIKA POPULER (BARU)
        // Ambil 5 kata yang paling sering dilihat (views tertinggi)
        // Jika belum ada data views, maka akan mengambil data teratas (karena default 0)
        $popularWords = Word::orderBy('views', 'desc')->take(5)->get();
        
        // 7. Tampilkan ke view 'welcome'
        // Kirim $popularWords ke view agar bisa di-looping
        return view('welcome', compact('words', 'languages', 'popularWords'));
    }

    /**
     * Menampilkan detail satu kata.
     */
    public function show($id)
    {
        $word = Word::with('language')->findOrFail($id);

        // LOGIKA HITUNG VIEWS (BARU)
        // Setiap kali detail kata ini dibuka, tambahkan kolom views +1
        $word->increment('views');

        return view('dictionary.show', compact('word'));
    }
}