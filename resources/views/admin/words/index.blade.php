@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold mb-1 text-dark-emphasis custom-heading">Manajemen Kosakata</h2>
            <p class="text-muted mb-0 custom-text-muted">
                Database Kamus Digital <span class="text-primary fw-semibold">Provinsi Sulawesi Tenggara</span>
            </p>
        </div>
        
        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('admin.words.destroyAll') }}" method="POST" class="d-inline" onsubmit="return confirm('PERINGATAN KERAS!\n\nApakah Anda yakin ingin MENGHAPUS SEMUA data kosakata?\n\nData yang dihapus tidak dapat dikembalikan. Lakukan ini hanya jika Anda ingin mengupload ulang database baru.');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-light text-danger border shadow-sm btn-sm px-3 py-2 d-flex align-items-center gap-2 hover-danger-solid transition-all">
                    <i class="bi bi-trash3-fill"></i> <span class="fw-semibold">Reset Database</span>
                </button>
            </form>

            <button type="button" class="btn btn-success shadow-sm btn-sm px-3 py-2 d-flex align-items-center gap-2 rounded-pill transition-transform hover-scale" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i> <span class="fw-semibold">Import Excel</span>
            </button>
            
            <a href="{{ route('admin.words.create') }}" class="btn btn-primary shadow-sm btn-sm px-4 py-2 d-flex align-items-center gap-2 rounded-pill transition-transform hover-scale">
                <i class="bi bi-plus-circle-fill"></i> <span class="fw-bold">Tambah Baru</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center gap-3 rounded-4 mb-4 bg-success-subtle text-success-emphasis">
            <i class="bi bi-check-circle-fill fs-4"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center gap-3 rounded-4 mb-4 bg-danger-subtle text-danger-emphasis">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden custom-card">
        <div class="card-header bg-transparent py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 border-bottom border-light-subtle">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary bg-opacity-10 p-2 rounded text-primary">
                    <i class="bi bi-table"></i>
                </div>
                <h5 class="mb-0 fw-bold text-dark-emphasis custom-heading">Data Entri</h5>
            </div>

            <form action="{{ route('admin.words.index') }}" method="GET" class="d-flex gap-2 w-100 w-md-auto">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 custom-input-group"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 custom-form-control bg-light" placeholder="Cari kata..." value="{{ request('search') }}">
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead class="bg-light border-light custom-thead">
                        <tr>
                            <th class="ps-4 py-3 text-secondary text-uppercase x-small fw-bold">Kata (Daerah)</th>
                            <th class="py-3 text-secondary text-uppercase x-small fw-bold">Arti (Indonesia)</th>
                            <th class="py-3 text-secondary text-uppercase x-small fw-bold">Asal Bahasa</th>
                            <th class="pe-4 py-3 text-end text-secondary text-uppercase x-small fw-bold" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($words as $word)
                        <tr class="custom-tr">
                            <td class="ps-4">
                                <span class="fw-bold text-dark-emphasis custom-text-dark fs-6">{{ $word->word }}</span>
                            </td>
                            <td class="text-secondary custom-text-muted">
                                {{ Str::limit($word->meaning, 60) }}
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-1 custom-badge">
                                    {{ $word->language->name }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.words.edit', $word->id) }}" class="btn btn-icon btn-soft-warning" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.words.destroy', $word->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?');" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-soft-danger" data-bs-toggle="tooltip" title="Hapus">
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
                                    <i class="bi bi-folder-x fs-1 mb-2"></i>
                                    <p class="mb-0">Data tidak ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-transparent border-top border-light-subtle py-4 custom-footer">
            <div class="d-flex justify-content-center">
                {{ $words->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 custom-modal-content">
            <div class="modal-header border-bottom-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-success bg-opacity-10 p-2 rounded text-success">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </div>
                    <h5 class="modal-title fw-bold custom-heading mb-0">Import Data Excel</h5>
                </div>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.words.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body pt-4">
                    <div class="alert alert-light border-start border-4 border-success shadow-sm rounded-3 mb-4 custom-alert-light">
                        <div class="d-flex gap-2">
                            <i class="bi bi-info-circle-fill text-success mt-1"></i>
                            <div class="small text-muted custom-text-muted">
                                Format header kolom Excel (wajib huruf kecil):<br>
                                <code class="fw-bold text-success mt-1 d-block">bahasa, kata_daerah, arti_indonesia, contoh_kalimat</code>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="file" class="form-label fw-semibold small text-secondary custom-text-muted">Upload File (.xlsx / .csv)</label>
                        <input type="file" name="file" class="form-control form-control-lg custom-form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light text-secondary fw-medium custom-btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success text-white fw-medium shadow-sm d-flex align-items-center gap-2 hover-scale">
                        <i class="bi bi-cloud-arrow-up-fill"></i> Upload Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* === 1. UTILS & ANIMATIONS === */
    a { text-decoration: none; }
    .x-small { font-size: 0.75rem; }
    .hover-scale:hover { transform: translateY(-2px); transition: transform 0.2s; }
    .hover-danger-solid:hover { background-color: #dc3545; color: white !important; border-color: #dc3545 !important; }
    .transition-all { transition: all 0.2s ease; }
    
    /* === 2. TOMBOL SOFT UI (SAMA DENGAN DASHBOARD) === */
    .btn-icon {
        width: 32px; height: 32px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px; transition: all 0.2s; border: none;
    }
    .btn-soft-warning { background-color: rgba(255, 193, 7, 0.15); color: #d97706; }
    .btn-soft-warning:hover { background-color: #ffc107; color: #000; }
    .btn-soft-danger { background-color: rgba(220, 53, 69, 0.15); color: #dc3545; }
    .btn-soft-danger:hover { background-color: #dc3545; color: #fff; }

    /* === 3. DARK MODE CONFIGURATION (VIA TAILWIND .dark CLASS) === */
    
    /* Global Card & Modal */
    .dark .custom-card, 
    .dark .modal-content {
        background-color: #1e293b !important; /* Dark Navy */
        border: 1px solid #334155 !important;
    }

    /* Tipografi */
    .dark .custom-heading,
    .dark .text-dark-emphasis,
    .dark .custom-text-dark { color: #f1f5f9 !important; }
    
    .dark .custom-text-muted,
    .dark .text-muted,
    .dark .text-secondary { color: #94a3b8 !important; }
    
    /* Tabel */
    .dark .custom-thead, 
    .dark .bg-light {
        background-color: #0f172a !important; 
        border-color: #334155 !important;
    }
    .dark .table-hover tbody tr:hover {
        background-color: rgba(255,255,255, 0.05) !important;
    }
    .dark .border-light-subtle { border-color: #334155 !important; }

    /* Inputs (Search & File) */
    .dark .custom-form-control,
    .dark .custom-input-group {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #fff !important;
    }
    
    /* Badges */
    .dark .custom-badge {
        background-color: rgba(14, 165, 233, 0.2) !important;
        color: #38bdf8 !important;
        border-color: rgba(14, 165, 233, 0.3) !important;
    }

    /* Buttons in Dark Mode */
    .dark .btn-soft-warning { background-color: rgba(255, 193, 7, 0.2); color: #fbbf24; }
    .dark .btn-soft-danger { background-color: rgba(220, 53, 69, 0.2); color: #f87171; }
    
    .dark .custom-btn-light,
    .dark .btn-light {
        background-color: #334155 !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
    }
    .dark .custom-btn-light:hover { background-color: #475569 !important; }
    .dark .hover-danger-solid:hover { background-color: #dc3545 !important; color: white !important; }

    /* Modal Extras */
    .dark .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    .dark .custom-alert-light { background-color: #0f172a !important; border-color: #0f172a !important; border-left-color: #198754 !important; }

    /* Pagination */
    .dark .page-link { background-color: #1e293b; border-color: #334155; color: #94a3b8; }
    .dark .page-item.active .page-link { background-color: #0ea5e9; border-color: #0ea5e9; color: #fff; }
    .dark .page-item.disabled .page-link { background-color: #0f172a; border-color: #334155; }
</style>
@endsection