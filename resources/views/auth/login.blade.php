<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Kamus Sultra</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'] 
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff', 
                            100: '#e0f2fe', 
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8', 
                            500: '#0ea5e9', 
                            600: '#0284c7', 
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e', 
                            950: '#082f49',
                        }
                    },
                    animation: { 
                        'float-slow': 'float 8s ease-in-out infinite',
                        'pulse-slow': 'pulse 10s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-15px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .bg-grid-white {
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40' stroke='rgba(255, 255, 255, 0.05)' stroke-width='1' fill='none'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-slate-50 text-gray-900 dark:bg-brand-950 dark:text-gray-100 font-sans min-h-screen antialiased selection:bg-brand-500 selection:text-white">

    <div class="flex min-h-screen w-full">
        
        <div class="hidden lg:flex lg:w-7/12 relative bg-brand-950 overflow-hidden flex-col justify-between items-center text-center py-16 z-10">
            
            <div class="absolute inset-0 bg-gradient-to-b from-brand-900/80 to-brand-950 z-0"></div>
            <div class="absolute inset-0 bg-grid-white opacity-30 z-0"></div>
            
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-brand-500/20 rounded-full blur-[120px] animate-pulse-slow mix-blend-screen"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] mix-blend-screen"></div>

            <div class="relative z-10 w-full px-12 pt-4 text-left">
                <div class="inline-flex items-center space-x-2 bg-white/5 backdrop-blur-md px-4 py-2 rounded-full border border-white/10 shadow-lg shadow-black/5">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                      </span>
                    <span class="text-xs font-medium text-brand-100 tracking-wider uppercase">
                        Sistem v2.0
                    </span>
                </div>
            </div>

            <div class="relative z-10 px-12 flex flex-col items-center justify-center w-full max-w-4xl mt-8">
                <div class="mb-10 animate-float-slow relative">
                   <div class="absolute -inset-6 bg-brand-500/20 blur-2xl rounded-full opacity-40"></div>
                   <img src="{{ asset('images/Logo-Kemendikdasmen.png') }}" 
                        alt="Logo Kemendikdasmen" 
                        class="h-28 md:h-32 w-auto object-contain relative drop-shadow-[0_4px_20px_rgba(0,0,0,0.25)]">
                </div>
                
                <h1 class="text-white mb-8 text-center">
                    <span class="block text-lg md:text-xl font-medium tracking-[0.2em] text-brand-200/90 uppercase mb-2 drop-shadow-sm">
                        Sistem Informasi
                    </span>
                    <span class="block text-5xl md:text-6xl lg:text-[5rem] font-extrabold tracking-tight leading-none text-transparent bg-clip-text bg-gradient-to-br from-white via-brand-100 to-brand-300 drop-shadow-md">
                       Kamus Digital
                    </span>
                </h1>
                
                <div class="h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-500/70 to-transparent rounded-full mb-8"></div>
                
                <p class="text-xl text-brand-100 font-light tracking-wide max-w-xl mx-auto leading-relaxed drop-shadow-sm">
                    Balai Bahasa Provinsi Sulawesi Tenggara
                </p>
            </div>

            <div class="relative z-10 px-12 pb-4 w-full max-w-2xl">
                <blockquote class="text-center border-t border-white/10 pt-8 relative">
                    <svg class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 text-brand-500/30 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.570 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <p class="text-brand-200/80 text-lg italic font-light leading-relaxed font-serif pt-4">
                        "Utamakan Bahasa Indonesia, Lestarikan Bahasa Daerah, Kuasai Bahasa Asing."
                    </p>
                </blockquote>
            </div>
        </div>

        <div class="w-full lg:w-5/12 flex flex-col items-center justify-center p-6 md:p-12 relative bg-slate-50 dark:bg-brand-950 transition-colors duration-300 border-l border-brand-900/5 dark:border-white/5">
            
            <button id="theme-toggle" type="button" class="absolute top-8 right-8 text-gray-400 hover:text-brand-600 dark:text-gray-500 dark:hover:text-brand-400 transition-colors p-2.5 rounded-full hover:bg-white dark:hover:bg-brand-900/50 focus:outline-none shadow-sm hover:shadow-md">
                <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
            </button>

            <div class="w-full max-w-[440px] mx-auto animate-fade-in-up">
                
            <div class="lg:hidden text-center mb-10">
                    <img src="{{ asset('images/Logo-Kemendikdasmen.png') }}" class="h-16 w-auto mx-auto mb-6 object-contain drop-shadow-lg" alt="Logo">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Kamus Sultra</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Balai Bahasa Prov. Sultra</p>
                </div>

                <div class="mb-12 text-center lg:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-4">Selamat Datang</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">Silakan masuk untuk melanjutkan ke panel administrator.</p>
                </div>

                @if ($errors->any())
                     @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label for="email" class="text-sm font-bold text-gray-700 dark:text-gray-200 ml-1">Email</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-brand-500 transition-colors">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="contoh@email.com" 
                                class="w-full pl-14 pr-5 py-4 bg-white dark:bg-brand-900/40 border border-gray-200 dark:border-brand-800 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all outline-none dark:text-white placeholder-gray-400 text-lg font-medium shadow-sm group-hover:border-gray-300 dark:group-hover:border-brand-700">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center ml-1">
                            <label for="password" class="text-sm font-bold text-gray-700 dark:text-gray-200">Kata Sandi</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-brand-500 transition-colors">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input id="password" type="password" name="password" required placeholder="••••••••" 
                                class="w-full pl-14 pr-5 py-4 bg-white dark:bg-brand-900/40 border border-gray-200 dark:border-brand-800 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all outline-none dark:text-white placeholder-gray-400 text-lg font-medium shadow-sm group-hover:border-gray-300 dark:group-hover:border-brand-700">
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <label class="flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 text-brand-600 bg-white border-gray-300 rounded focus:ring-brand-500 dark:focus:ring-brand-600 dark:ring-offset-brand-950 dark:bg-brand-900 dark:border-brand-700 transition cursor-pointer">
                            <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900 dark:text-gray-300 dark:group-hover:text-white transition-colors select-none">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 transition-colors">Lupa Sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-brand-600 to-brand-500 hover:from-brand-700 hover:to-brand-600 text-white text-lg font-bold rounded-2xl shadow-xl shadow-brand-500/20 transform transition-all hover:-translate-y-1 hover:shadow-brand-500/40 focus:outline-none focus:ring-4 focus:ring-brand-500/50 mt-8 active:scale-[0.98]">
                        Masuk Aplikasi
                    </button>
                </form>

                <div class="mt-12 text-center border-t border-gray-200/50 dark:border-brand-800/50 pt-8">
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                        &copy; {{ date('Y') }} <span class="font-bold text-brand-700 dark:text-brand-400">Balai Bahasa Prov. Sultra</span>.<br>
                        Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        var themeToggleBtn = document.getElementById('theme-toggle');

        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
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
    </script>
</body>
</html>