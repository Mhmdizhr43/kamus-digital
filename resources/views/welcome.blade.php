<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Kamus Sultra') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: { sans: ['Inter', 'sans-serif'] },
                        colors: {
                            brand: {
                                50: '#f0f9ff', 100: '#e0f2fe', 500: '#0ea5e9', 600: '#0284c7', 900: '#0c4a6e',
                            }
                        },
                        animation: { 'blob': 'blob 7s infinite' },
                        keyframes: {
                            blob: {
                                '0%': { transform: 'translate(0px, 0px) scale(1)' },
                                '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                                '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                                '100%': { transform: 'translate(0px, 0px) scale(1)' },
                            }
                        }
                    }
                }
            }
        </script>

        <script>
            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <style>
            body { -webkit-tap-highlight-color: transparent; }
            .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
            .dark .glass { background: rgba(30, 41, 59, 0.7); }
        </style>
    </head>
    
    <body class="bg-gray-50 text-gray-900 dark:bg-[#0f172a] dark:text-gray-100 flex flex-col min-h-screen font-sans antialiased selection:bg-brand-500 selection:text-white relative overflow-x-hidden">
        
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-200 dark:bg-brand-900 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-blue-200 dark:bg-blue-900 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-cyan-200 dark:bg-cyan-900 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
        </div>

        <nav class="w-full glass border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-brand-500 to-brand-700 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            K
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-xl leading-none tracking-tight text-gray-900 dark:text-white">
                                Kamus<span class="text-brand-600 dark:text-brand-400">Digital</span>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                                Sulawesi Tenggara
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button id="theme-toggle" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none rounded-lg text-sm p-2.5 transition-colors">
                            <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                            <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                        </button>

                        @auth
                            <a href="{{ url('/admin/dashboard') }}" class="hidden sm:inline-flex items-center justify-center px-5 py-2 text-sm font-semibold text-white transition-all duration-200 bg-brand-600 border border-transparent rounded-full hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-600 shadow-md shadow-brand-500/20">
                                Dashboard
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-12 md:py-20 relative z-10">
            
            <div class="mb-8 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/50 dark:bg-gray-800/50 border border-brand-100 dark:border-gray-700 backdrop-blur-sm shadow-sm">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                </span>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-800 dark:text-brand-200">
                    Pusat Pembinaan Bahasa & Sastra
                </span>
            </div>

            <div class="text-center max-w-4xl mx-auto mb-10">
                <h1 class="text-4xl sm:text-5xl md:text-7xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-6 leading-tight">
                    Lestarikan Budaya,<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-blue-600">
                        Cintai Bahasa Daerah.
                    </span>
                </h1>
                <p class="mt-4 text-base sm:text-lg md:text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto leading-relaxed font-medium antialiased">
                    Platform digital terintegrasi untuk pelestarian bahasa Tolaki, Muna, Wolio, dan bahasa daerah lainnya di Sulawesi Tenggara.
                </p>
            </div>

            <div class="w-full max-w-4xl mx-auto mb-16 relative">
                <form action="{{ route('home') }}" method="GET">
                    <div class="flex flex-col md:flex-row bg-white dark:bg-[#1e293b] rounded-2xl md:rounded-full shadow-2xl shadow-brand-900/10 dark:shadow-none border border-gray-200 dark:border-gray-700 p-2 gap-2 transition-all group focus-within:ring-4 focus-within:ring-brand-500/10 focus-within:border-brand-500">
                        
                        <div class="relative w-full md:w-1/3">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-brand-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" /></svg>
                            </div>
                            <select name="language_id" class="w-full h-12 md:h-14 pl-11 pr-8 bg-gray-50 md:bg-transparent dark:bg-gray-800 md:dark:bg-transparent rounded-xl md:rounded-l-full font-semibold text-gray-700 dark:text-gray-200 text-sm focus:outline-none cursor-pointer appearance-none border-b md:border-b-0 md:border-r border-gray-200 dark:border-gray-700 transition-colors">
                                <option value="" class="dark:bg-[#1e293b]">Semua Bahasa</option>
                                @foreach($languages as $language)
                                    <option value="{{ $language->id }}" {{ request('language_id') == $language->id ? 'selected' : '' }} class="dark:bg-[#1e293b]">
                                        Bahasa {{ $language->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="relative flex-1">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari kata (contoh: Makan)..." class="w-full h-12 md:h-14 pl-11 pr-4 bg-transparent text-gray-900 dark:text-white font-medium placeholder-gray-400 focus:outline-none rounded-xl" autocomplete="off">
                        </div>

                        <button type="submit" class="w-full md:w-auto bg-brand-600 hover:bg-brand-500 text-white rounded-xl md:rounded-full px-8 py-3 md:py-0 font-bold shadow-lg shadow-brand-500/30 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                            Cari
                        </button>
                    </div>
                </form>

                <div class="mt-6 flex flex-wrap justify-center items-center gap-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sedang Tren:</span>
                    
                    @forelse($popularWords as $popular)
                        <a href="{{ route('dictionary.show', $popular->id) }}" class="px-3 py-1 text-xs font-medium rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-brand-500 hover:text-brand-600 transition shadow-sm">
                            {{ $popular->word }}
                        </a>
                    @empty
                        <span class="text-xs text-gray-400 italic">Belum ada data pencarian.</span>
                    @endforelse
                </div>
            </div>

            @if(request('keyword') || request('language_id'))
                <div class="w-full max-w-6xl animate-fade-in-up">
                    <div class="flex flex-col sm:flex-row justify-between items-end mb-6 border-b border-gray-200 dark:border-gray-800 pb-4 gap-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <span class="bg-brand-100 text-brand-600 p-1 rounded-md"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></span>
                                Hasil Pencarian
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Menemukan <span class="font-bold text-brand-600">{{ $words->total() }}</span> kosakata.</p>
                        </div>
                        <a href="{{ route('home') }}" class="text-xs font-medium text-red-500 hover:text-red-700 bg-red-50 dark:bg-red-900/20 px-3 py-2 rounded-lg transition flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Reset Filter
                        </a>
                    </div>

                    @if($words->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($words as $word)
                                <div class="group bg-white dark:bg-[#1e293b] rounded-2xl p-6 border border-gray-200 dark:border-gray-700 hover:border-brand-400 dark:hover:border-brand-500 hover:shadow-xl hover:shadow-brand-500/10 transition-all duration-300 relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-400 to-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                                    <div class="flex justify-between items-start mb-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-brand-50 text-brand-700 dark:bg-brand-900/50 dark:text-brand-300 uppercase tracking-wide">
                                            {{ $word->language->name }}
                                        </span>
                                        <a href="{{ route('dictionary.show', $word->id) }}" class="text-gray-400 hover:text-brand-600 dark:hover:text-white transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    </div>
                                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">{{ $word->word }}</h4>
                                    <div class="mb-4 pb-4 border-b border-dashed border-gray-200 dark:border-gray-700">
                                        <p class="text-gray-600 dark:text-gray-300 font-medium">{{ $word->meaning }}</p>
                                    </div>
                                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-3">
                                        @if($word->example_sentence)
                                            <p class="text-sm text-gray-500 dark:text-gray-400 italic font-serif leading-relaxed">
                                                <span class="text-brand-400 font-bold text-lg leading-none mr-1">“</span>{{ $word->example_sentence }}
                                            </p>
                                        @else
                                            <p class="text-xs text-gray-400 italic">Tidak ada contoh kalimat.</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-12 flex justify-center">{{ $words->links('pagination::simple-tailwind') }}</div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16 bg-white dark:bg-[#1e293b] rounded-3xl border border-dashed border-gray-300 dark:border-gray-700 text-center px-4">
                            <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tidak ditemukan</h3>
                        </div>
                    @endif
                </div>
            @endif

        </main>

        <footer class="bg-white dark:bg-[#0b1120] border-t border-gray-200 dark:border-gray-800 mt-auto">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-2 mb-1">
                            <div class="w-6 h-6 bg-brand-600 rounded flex items-center justify-center text-white text-xs font-bold">K</div>
                            <span class="font-bold text-gray-900 dark:text-white text-lg">Kamus<span class="text-brand-600 dark:text-brand-400">Digital</span></span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Balai Bahasa Provinsi Sulawesi Tenggara</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="https://api.whatsapp.com/send/?phone=6281342520567&text&type=phone_number&app_absent=0" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-900/20 dark:hover:bg-red-900/30 dark:text-red-400 text-xs font-bold rounded-full transition border border-red-100 dark:border-red-900/50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Laporkan Kesalahan
                        </a>
                        
                        <a href="https://balaibahasasultra.kemendikdasmen.go.id/" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-300 text-xs font-bold rounded-full transition border border-gray-200 dark:border-gray-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                            Web Resmi
                        </a>
                    </div>

                    <div class="text-center md:text-right text-xs text-gray-400">
                        <p>&copy; {{ date('Y') }} Hak Cipta Dilindungi.</p>
                        <div class="flex items-center justify-center md:justify-end gap-3 mt-2">
                            <a href="https://www.instagram.com/balaibahasasultra?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="hover:text-brand-600 transition">Instagram</a>
                            <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                            <a href="https://www.facebook.com/balaibahasasultra/" target="_blank" rel="noopener noreferrer" class="hover:text-brand-600 transition">Facebook</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <script>
            var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
            var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
            var themeToggleBtn = document.getElementById('theme-toggle');

            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon.classList.remove('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
            }

            themeToggleBtn.addEventListener('click', function() {
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');
                if (localStorage.getItem('color-theme')) {
                    if (localStorage.getItem('color-theme') === 'light') {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    }
                } else {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    }
                }
            });

            // Shortcut Login Rahasia: Ctrl + Shift + L
            document.addEventListener('keydown', function(event) {
                if (event.ctrlKey && event.shiftKey && (event.key === 'L' || event.key === 'l')) {
                    window.location.href = "{{ route('login') }}";
                }
            });
        </script>
    </body>
</html>