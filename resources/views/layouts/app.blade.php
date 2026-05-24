<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Kamus Sultra') }} - Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
    </script>

    <style>
        /* === 1. PALET WARNA (Tema Navy) === */
        :root {
            --bs-body-font-family: 'Inter', sans-serif;
            --navy-bg: #0f172a;       /* Latar Belakang Utama */
            --navy-card: #1e293b;     /* Latar Card/Kotak */
            --navy-border: #334155;   /* Warna Garis */
            --navy-text: #f8fafc;     /* Warna Teks Utama */
            --navy-input: #0f172a;    /* Latar Input */
        }

        body { transition: background-color 0.3s ease, color 0.3s ease; }
        .navbar { transition: all 0.3s; backdrop-filter: blur(10px); }

        /* === 2. DARK MODE OVERRIDES === */
        
        [data-bs-theme="dark"] body {
            background-color: var(--navy-bg) !important;
            color: var(--navy-text) !important;
        }

        /* Navbar */
        [data-bs-theme="dark"] .navbar {
            background-color: rgba(30, 41, 59, 0.9) !important;
            border-bottom: 1px solid var(--navy-border);
            box-shadow: none !important;
        }

        /* Card & Modal */
        [data-bs-theme="dark"] .card, 
        [data-bs-theme="dark"] .modal-content,
        [data-bs-theme="dark"] .dropdown-menu {
            background-color: var(--navy-card);
            border: 1px solid var(--navy-border);
            color: var(--navy-text);
        }
        
        [data-bs-theme="dark"] .card-header, 
        [data-bs-theme="dark"] .card-footer,
        [data-bs-theme="dark"] .modal-header,
        [data-bs-theme="dark"] .modal-footer {
            border-color: var(--navy-border);
            background-color: rgba(255, 255, 255, 0.02);
        }

        /* === 3. PERBAIKAN INPUT FORM (PENTING!) === */
        /* Ini memperbaiki masalah teks 'nabrak' */
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: var(--navy-input) !important;
            border-color: var(--navy-border);
            color: #fff !important; /* Teks Putih */
        }
        
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            background-color: var(--navy-input) !important;
            color: #fff !important;
        }
        
        [data-bs-theme="dark"] .form-control::placeholder { color: #64748b; opacity: 1; }
        
        /* Input Group Addon */
        [data-bs-theme="dark"] .input-group-text {
            background-color: var(--navy-card);
            border-color: var(--navy-border);
            color: #cbd5e1;
        }

        /* === 4. TYPOGRAPHY & TABLE === */
        [data-bs-theme="dark"] .text-dark-emphasis { color: #f1f5f9 !important; }
        [data-bs-theme="dark"] .text-muted { color: #94a3b8 !important; }
        [data-bs-theme="dark"] .table { --bs-table-color: var(--navy-text); --bs-table-border-color: var(--navy-border); }
        [data-bs-theme="dark"] .dropdown-item { color: #e2e8f0; }
        [data-bs-theme="dark"] .dropdown-item:hover { background-color: rgba(255,255,255,0.1); }
        [data-bs-theme="dark"] .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }

        /* === 5. TOMBOL TEMA === */
        #themeToggle { color: #64748b; }
        [data-bs-theme="dark"] #themeToggle { color: #e2e8f0; /* Putih di mode gelap */ }
        #themeToggle:hover { background-color: rgba(0,0,0,0.05); }
        [data-bs-theme="dark"] #themeToggle:hover { background-color: rgba(255,255,255,0.1); }
    </style>
</head>
<body class="bg-light">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white sticky-top shadow-sm py-3">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
                    <span class="bg-primary text-white rounded px-2 py-1 fs-6 shadow-sm">K</span> 
                    <span class="text-dark-emphasis">Kamus Sultra</span>
                </a>
                
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto ms-lg-4">
                        @auth
                            <li class="nav-item"><a class="nav-link fw-medium {{ request()->is('admin/dashboard') ? 'active text-primary fw-bold' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link fw-medium {{ request()->is('admin/words*') ? 'active text-primary fw-bold' : '' }}" href="{{ route('admin.words.index') }}">Data Kosakata</a></li>
                        @endauth
                    </ul>

                    <ul class="navbar-nav ms-auto align-items-center gap-2">
                        <li class="nav-item">
                            <button id="themeToggle" class="btn btn-link nav-link p-2 rounded-circle" title="Ganti Tema">
                                <i id="themeIcon" class="bi bi-moon-stars-fill fs-5"></i>
                            </button>
                        </li>

                        @guest
                            <li class="nav-item"><a class="nav-link btn btn-sm btn-primary text-white px-4 rounded-pill fw-bold" href="{{ route('login') }}">Login</a></li>
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px;">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <span class="d-none d-lg-inline fw-medium small">{{ Auth::user()->name }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2">
                                    <a class="dropdown-item py-2 small" href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i> Lihat Website</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item py-2 small text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-5">
            @yield('content')
        </main>
        
        <footer class="text-center py-4 text-muted small mt-auto border-top">
            &copy; {{ date('Y') }} Balai Bahasa Provinsi Sulawesi Tenggara.<br>Aplikasi Kamus Bahasa Daerah Digital.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('themeToggle');
        const icon = document.getElementById('themeIcon');
        const html = document.documentElement;

        function updateThemeIcon() {
            if (html.getAttribute('data-bs-theme') === 'dark') {
                icon.classList.remove('bi-moon-stars-fill');
                icon.classList.add('bi-sun-fill'); // Ikon Matahari (Putih, bukan Kuning)
            } else {
                icon.classList.remove('bi-sun-fill');
                icon.classList.add('bi-moon-stars-fill'); // Ikon Bulan
            }
        }

        updateThemeIcon();

        toggleBtn.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon();
        });
    </script>
</body>
</html>