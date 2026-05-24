@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h2 class="fw-bold mb-1 text-dark-emphasis custom-heading">Input Data</h2>
                    <p class="text-muted mb-0 custom-text-muted">Tambah entri kosakata baru.</p>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success border shadow-sm btn-lg-mobile px-3 rounded-pill d-flex align-items-center justify-content-center gap-2 hover-scale transition-transform" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i> <span class="d-none d-sm-inline font-semibold">Import Excel</span> <span class="d-inline d-sm-none">Excel</span>
                    </button>

                    <a href="{{ route('admin.words.index') }}" class="btn btn-light border shadow-sm btn-lg-mobile px-3 rounded-pill d-flex align-items-center justify-content-center gap-2 custom-btn-back hover-scale transition-transform">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden custom-card">
                <div class="card-header bg-primary bg-opacity-10 py-3 px-4 border-bottom border-primary border-opacity-10 d-flex align-items-center gap-3 custom-card-header">
                    <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                        <i class="bi bi-pencil-fill"></i>
                    </div>
                    <h6 class="mb-0 fw-bold text-primary custom-text-primary lh-base">Formulir Kosakata Baru</h6>
                </div>

                <div class="card-body p-3 p-md-5">
                    <form action="{{ route('admin.words.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-uppercase text-secondary custom-label small ls-1">
                                Bahasa Asal <span class="text-danger">*</span>
                            </label>
                            <select name="language_id" class="form-select custom-input touch-target" required>
                                <option value="">-- Ketuk untuk memilih --</option>
                                @foreach($languages as $lang)
                                    <option value="{{ $lang->id }}">{{ $lang->name }} {{ $lang->region ? '('.$lang->region.')' : '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-uppercase text-secondary custom-label small ls-1">
                                Kata (Daerah) <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="word" class="form-control custom-input touch-target" required placeholder="Contoh: Kabali" autocomplete="off">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-uppercase text-secondary custom-label small ls-1">
                                Arti (Indonesia) <span class="text-danger">*</span>
                            </label>
                            <textarea name="meaning" class="form-control custom-input" rows="3" required placeholder="Contoh: Parang" style="min-height: 100px;"></textarea>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-bold text-uppercase text-secondary custom-label small ls-1">
                                Contoh Kalimat <span class="text-muted fw-normal text-lowercase">(Opsional)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text custom-input-group-text border-end-0 bg-light">
                                    <i class="bi bi-quote text-muted fs-4"></i>
                                </span>
                                <textarea name="example_sentence" class="form-control border-start-0 ps-0 custom-input-joined" rows="2" placeholder="Tulis contoh penggunaan..." style="min-height: 80px;"></textarea>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-3 pt-3 border-top custom-border-top">
                            <button type="submit" class="btn btn-primary btn-lg-mobile px-5 py-3 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2 hover-scale fw-bold order-1 order-md-2 flex-grow-1">
                                <i class="bi bi-save2-fill"></i> SIMPAN DATA
                            </button>
                            <a href="{{ route('admin.words.index') }}" class="btn btn-light border btn-lg-mobile px-4 py-3 rounded-3 d-flex align-items-center justify-content-center gap-2 custom-btn-light order-2 order-md-1">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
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
    /* === MOBILE ERGONOMICS === */
    .touch-target { height: 55px; font-size: 1rem; } 
    .ls-1 { letter-spacing: 1px; }
    
    @media (max-width: 768px) {
        .btn-lg-mobile { width: 100%; padding: 14px; font-size: 1.1rem; }
        .order-1 { order: 1; }
        .order-2 { order: 2; margin-top: 10px; }
    }

    /* === UTILS === */
    a { text-decoration: none; }
    .hover-scale:hover { transform: translateY(-2px); }
    .transition-transform { transition: transform 0.2s ease; }

    /* === FORM STYLES === */
    .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15); }
    .custom-input, .custom-input-group-text, .custom-input-joined { background-color: #f8f9fa; border: 1px solid #dee2e6; font-size: 1rem; }
    .custom-input:focus { background-color: #fff; }
    .custom-input-joined:focus { border-color: #0d6efd; border-left-color: transparent; box-shadow: none; }
    .input-group:focus-within .custom-input-group-text { border-color: #0d6efd; background-color: #fff; }
    .input-group:focus-within .custom-input-joined { border-color: #0d6efd; background-color: #fff; }

    /* === DARK MODE === */
    .dark .custom-card, .dark .modal-content { background-color: #1e293b !important; border: 1px solid #334155 !important; }
    .dark .custom-card-header { background-color: rgba(14, 165, 233, 0.15) !important; border-bottom-color: rgba(14, 165, 233, 0.1) !important; }
    .dark .custom-heading, .dark .text-dark-emphasis { color: #f1f5f9 !important; }
    .dark .custom-text-muted, .dark .text-secondary { color: #94a3b8 !important; }
    .dark .custom-text-primary, .dark .text-primary { color: #38bdf8 !important; }
    
    .dark .custom-input, .dark .custom-input-group-text, .dark .custom-input-joined, .dark .custom-form-control {
        background-color: #0f172a !important; border-color: #334155 !important; color: #fff !important;
    }
    .dark .custom-input:focus { border-color: #38bdf8 !important; }
    
    .dark .custom-btn-back, .dark .custom-btn-light {
        background-color: #0f172a !important; border-color: #334155 !important; color: #e2e8f0 !important;
    }
    .dark .custom-border-top { border-top-color: #334155 !important; }
    .dark select option { background-color: #0f172a; color: white; }
    .dark .btn-close { filter: invert(1); }
    .dark .custom-alert-light { background-color: #0f172a !important; border-color: #0f172a !important; border-left-color: #198754 !important; }
</style>
@endsection