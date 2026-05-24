<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $word->word }} - Kamus Sultra</title>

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
            .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
            .dark .glass { background: rgba(30, 41, 59, 0.8); }
        </style>
    </head>
    
    <body class="bg-gray-50 text-gray-900 dark:bg-[#0f172a] dark:text-gray-100 flex flex-col min-h-screen font-sans antialiased selection:bg-brand-500 selection:text-white relative overflow-x-hidden transition-colors duration-300">
        
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-200 dark:bg-brand-900 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-blue-200 dark:bg-blue-900 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-cyan-200 dark:bg-cyan-900 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
        </div>

        <nav class="w-full glass border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-brand-500 to-brand-700 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg group-hover:scale-105 transition-transform">
                            K
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-xl leading-none tracking-tight text-gray-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                Kamus<span class="text-brand-600 dark:text-brand-400">Digital</span>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                                Sulawesi Tenggara
                            </span>
                        </div>
                    </a>

                    <div class="flex items-center gap-3">
                        <button id="theme-toggle" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none rounded-lg text-sm p-2.5 transition-colors">
                            <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                            <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-12 relative z-10">
            
            <div class="w-full max-w-3xl animate-fade-in-up">
                
                <a href="{{ url()->previous() == url()->current() ? route('home') : url()->previous() }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400 mb-6 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Pencarian
                </a>

                <div class="bg-white dark:bg-[#1e293b] rounded-3xl shadow-2xl shadow-brand-900/10 dark:shadow-none border border-gray-200 dark:border-gray-700 overflow-hidden relative">
                    
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-400 via-brand-500 to-blue-600"></div>

                    <div class="p-8 md:p-12 text-center md:text-left">
                        
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-50 text-brand-700 dark:bg-brand-900/50 dark:text-brand-300 border border-brand-100 dark:border-brand-800 mb-3">
                                    Bahasa {{ $word->language->name }}
                                </span>
                                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 dark:text-white tracking-tight leading-tight">
                                    {{ $word->word }}
                                </h1>
                            </div>
                            
                            <button onclick="copyLink()" class="p-3 rounded-full bg-gray-50 dark:bg-gray-800 text-gray-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:text-brand-400 transition" title="Salin Link">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                            </button>
                        </div>

                        <div class="mb-10">
                            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-2">Arti dalam Bahasa Indonesia</h2>
                            <p class="text-2xl md:text-3xl font-medium text-gray-700 dark:text-gray-200 leading-relaxed border-l-4 border-brand-500 pl-6">
                                {{ $word->meaning }}
                            </p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-2xl p-6 border border-dashed border-gray-200 dark:border-gray-700 relative">
                            <div class="absolute -top-3 left-6 bg-white dark:bg-[#1e293b] px-2 text-sm font-bold text-gray-400">Contoh Penggunaan</div>
                            
                            @if($word->example_sentence)
                                <p class="text-lg text-gray-600 dark:text-gray-300 italic font-serif leading-loose">
                                    <span class="text-brand-400 font-bold text-3xl leading-none mr-1">“</span>
                                    {{ $word->example_sentence }}
                                    <span class="text-brand-400 font-bold text-3xl leading-none ml-1">”</span>
                                </p>
                            @else
                                <div class="text-center py-4 text-gray-400 italic">
                                    Belum ada contoh kalimat untuk kata ini.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-800/80 px-8 py-4 flex justify-end items-center text-xs md:text-sm font-medium text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-700">
                        <div>Kamus Digital Sultra</div>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('home') }}" class="text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 font-semibold hover:underline">
                        Cari kata lainnya &rarr;
                    </a>
                </div>

            </div>
        </main>

        <footer class="bg-white dark:bg-[#1e293b] border-t border-gray-200 dark:border-gray-800 pt-10 pb-6 relative z-10">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left">
                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Balai Bahasa Provinsi Sulawesi Tenggara</p>
                    <p class="text-xs text-gray-400 mt-1">Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi.</p>
                </div>
                <div class="text-xs text-gray-400 text-center md:text-right">
                    <p>&copy; {{ date('Y') }} Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </footer>

        <script>
            // Theme Logic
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

            // Fitur Salin Link
            function copyLink() {
                navigator.clipboard.writeText(window.location.href);
                alert('Link berhasil disalin!');
            }
        </script>
    </body>
</html>