@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container py-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold mb-1 text-dark-emphasis custom-heading">Dashboard Admin</h2>
            <p class="text-muted mb-0">
                Selamat datang kembali, <span class="text-primary fw-semibold">{{ Auth::user()->name }}</span>
            </p>
        </div>
        
        <div>
            <a href="{{ route('admin.words.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm d-flex align-items-center gap-2 transition-transform hover-scale text-decoration-none">
                <i class="bi bi-plus-circle-fill fs-5"></i> 
                <span class="fw-bold">Tambah Kosakata</span>
            </a>
        </div>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative stat-card primary-gradient">
                <div class="card-body p-4 position-relative z-1">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-white-50 text-uppercase fw-bold ls-1 mb-2">Total Kosakata</h6>
                            <h2 class="display-4 fw-bold text-white mb-0">{{ $totalWords ?? 0 }}</h2>
                        </div>
                        <div class="icon-box bg-white bg-opacity-25 rounded-circle p-3 text-white">
                            <i class="bi bi-book-half fs-2"></i>
                        </div>
                    </div>
                </div>
                <i class="bi bi-book-half position-absolute bottom-0 end-0 text-white opacity-10" style="font-size: 8rem; transform: translate(20%, 20%);"></i>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative stat-card success-gradient">
                <div class="card-body p-4 position-relative z-1">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-white-50 text-uppercase fw-bold ls-1 mb-2">Bahasa Terdaftar</h6>
                            <h2 class="display-4 fw-bold text-white mb-0">{{ $totalLanguages ?? 0 }}</h2>
                        </div>
                        <div class="icon-box bg-white bg-opacity-25 rounded-circle p-3 text-white">
                            <i class="bi bi-translate fs-2"></i>
                        </div>
                    </div>
                </div>
                <i class="bi bi-globe position-absolute bottom-0 end-0 text-white opacity-10" style="font-size: 8rem; transform: translate(20%, 20%);"></i>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden custom-card">
                <div class="card-header bg-transparent py-4 px-4 d-flex justify-content-between align-items-center border-bottom border-light-subtle">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 p-2 rounded text-primary">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h5 class="mb-0 fw-bold text-dark-emphasis custom-heading">Entri Terbaru</h5>
                    </div>
                    
                    <a href="{{ route('admin.words.index') }}" class="btn btn-sm btn-light border-0 text-secondary fw-semibold d-flex align-items-center gap-1 hover-primary text-decoration-none custom-btn-light">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="bg-light border-light custom-thead">
                                <tr>
                                    <th class="ps-4 py-3 text-secondary text-uppercase x-small fw-bold">Kata Daerah</th>
                                    <th class="py-3 text-secondary text-uppercase x-small fw-bold">Bahasa</th>
                                    <th class="py-3 text-secondary text-uppercase x-small fw-bold">Arti Indonesia</th>
                                    <th class="pe-4 py-3 text-end text-secondary text-uppercase x-small fw-bold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentWords ?? [] as $word)
                                <tr class="custom-tr">
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark-emphasis custom-text-dark">{{ $word->word }}</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-1 custom-badge">
                                            {{ $word->language->name }}
                                        </span>
                                    </td>
                                    <td class="text-secondary text-truncate custom-text-muted" style="max-width: 250px;">
                                        {{ Str::limit($word->meaning, 50) }}
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('admin.words.edit', $word->id) }}" class="btn btn-icon btn-soft-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('admin.words.destroy', $word->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-icon btn-soft-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="d-flex flex-col align-items-center justify-content-center text-muted opacity-50 custom-text-muted">
                                            <i class="bi bi-inbox fs-1 mb-2"></i>
                                            <p class="mb-0">Belum ada data terbaru.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* === 1. STYLE UMUM & GRADIENT === */
    a { text-decoration: none; }
    .primary-gradient { background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%); }
    .success-gradient { background: linear-gradient(135deg, #198754 0%, #0f5132 100%); }
    .ls-1 { letter-spacing: 1px; }
    .x-small { font-size: 0.75rem; }
    .hover-scale:hover { transform: translateY(-2px); transition: transform 0.2s; }
    .transition-transform { transition: transform 0.2s ease; }

    /* === 2. TOMBOL SOFT UI (Dengan Ikon) === */
    .btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        border: none;
    }

    .btn-soft-warning {
        background-color: rgba(255, 193, 7, 0.15);
        color: #997404;
    }
    .btn-soft-warning:hover {
        background-color: #ffc107;
        color: #000;
    }

    .btn-soft-danger {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }
    .btn-soft-danger:hover {
        background-color: #dc3545;
        color: #fff;
    }

    /* === 3. DARK MODE (INTEGRASI DENGAN TAILWIND .dark CLASS) === */
    
    /* Card & Background */
    .dark .custom-card, 
    .dark .card {
        background-color: #1e293b !important; /* Dark Navy */
        border: 1px solid #334155 !important;
    }

    /* Teks Judul & Utama */
    .dark .text-dark-emphasis,
    .dark .custom-heading,
    .dark .custom-text-dark {
        color: #f1f5f9 !important; /* Putih Terang */
    }

    /* Teks Muted/Secondary */
    .dark .text-muted,
    .dark .text-secondary,
    .dark .custom-text-muted {
        color: #94a3b8 !important; /* Abu-abu terang */
    }

    /* Tabel Header */
    .dark .bg-light,
    .dark .custom-thead {
        background-color: #0f172a !important; /* Darker Navy */
        border-color: #334155 !important;
    }

    /* Tabel Row Hover */
    .dark .table-hover tbody tr:hover {
        background-color: rgba(255,255,255, 0.05) !important;
    }

    /* Border */
    .dark .border-light-subtle,
    .dark .border-light {
        border-color: #334155 !important;
    }

    /* Tombol Aksi di Dark Mode */
    .dark .btn-soft-warning {
        background-color: rgba(255, 193, 7, 0.2);
        color: #fbbf24;
    }
    .dark .btn-soft-danger {
        background-color: rgba(220, 53, 69, 0.2);
        color: #f87171;
    }

    /* Tombol Lihat Semua di Dark Mode */
    .dark .custom-btn-light,
    .dark .btn-light {
        background-color: #334155 !important;
        color: #f8fafc !important;
    }
    .dark .custom-btn-light:hover {
        background-color: #475569 !important;
    }

    /* Badge Bahasa di Dark Mode */
    .dark .custom-badge,
    .dark .bg-info-subtle {
        background-color: rgba(14, 165, 233, 0.2) !important;
        color: #38bdf8 !important;
        border-color: rgba(14, 165, 233, 0.3) !important;
    }
</style>
@endsection