<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Word;
use App\Models\Language;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWords = Word::count();
        $totalLanguages = Language::count();
        $recentWords = Word::with('language')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalWords', 'totalLanguages', 'recentWords'));
    }
}