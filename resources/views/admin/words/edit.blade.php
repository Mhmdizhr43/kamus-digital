@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1 text-dark-emphasis custom-heading">Edit Data</h2>
                    <p class="text-muted mb-0 custom-text-muted">Perbarui informasi kosakata yang sudah ada.</p>
                </div>
                <a href="{{ route('admin.words.index') }}" class="btn btn-light border shadow-sm btn-sm px-3 rounded-pill d-flex align-items-center gap-2 custom-btn-back transition-transform hover-scale">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden custom-card">
                <div class="card-header bg-warning bg-opacity-10 py-3 px-4 border-bottom border-warning border-opacity-10 d-flex align-items-center gap-2 custom-card-header">
                    <div class="bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-pencil-square small"></i>
                    </div>
                    <h6 class="mb-0 fw-bold text-warning-emphasis custom-text-warning">Edit Kosakata: {{ $word->word }}</h6>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('admin.words.update', $word->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary custom-label">
                                <i class="bi bi-translate me-1 text-warning custom-icon"></i> Bahasa Asal <span class="text-danger">*</span>
                            </label>
                            <select name="language_id" class="form-select form-select-lg custom-input" required>
                                <option value="">-- Pilih Bahasa Daerah --</option>
                                @foreach($languages as $lang)
                                    <option value="{{ $lang->id }}" {{ $word->language_id == $lang->id ? 'selected' : '' }}>
                                        {{ $lang->name }} {{ $lang->region ? '('.$lang->region.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary custom-label">
                                <i class="bi bi-fonts me-1 text-warning custom-icon"></i> Kata (Daerah) <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="word" class="form-control form-control-lg custom-input" value="{{ old('word', $word->word) }}" required autocomplete="off">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary custom-label">
                                <i class="bi bi-journal-text me-1 text-warning custom-icon"></i> Arti (Indonesia) <span class="text-danger">*</span>
                            </label>
                            <textarea name="meaning" class="form-control custom-input" rows="3" required>{{ old('meaning', $word->meaning) }}</textarea>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-bold small text-uppercase text-secondary custom-label">
                                <i class="bi bi-chat-quote-fill me-1 text-warning custom-icon"></i> Contoh Kalimat <span class="text-muted fw-normal text-lowercase">(Opsional)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text custom-input-group-text border-end-0 bg-light">
                                    <i class="bi bi-quote text-muted"></i>
                                </span>
                                <textarea name="example_sentence" class="form-control border-start-0 ps-0 custom-input-joined" rows="2">{{ old('example_sentence', $word->example_sentence) }}</textarea>
                            </div>
                            <div class="form-text small mt-2 custom-form-text">
                                <i class="bi bi-info-circle me-1"></i> Contoh format: <i>Iko tooli (Kamu pulang)</i>
                            </div>
                        </div>

                        <div class="d-flex gap-3 pt-3 border-top custom-border-top">
                            <button type="submit" class="btn btn-warning text-dark px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2 hover-scale w-100 justify-content-center fw-bold custom-btn-save">
                                <i class="bi bi-check-circle-fill"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.words.index') }}" class="btn btn-light border px-4 py-2 rounded-3 d-flex align-items-center gap-2 custom-btn-light w-100 justify-content-center">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* === GENERAL UTILS === */
    a { text-decoration: none; }
    .hover-scale:hover { transform: translateY(-2px); transition: transform 0.2s ease; }
    .transition-transform { transition: transform 0.2s ease; }

    /* === FORM STYLING === */
    .form-control:focus, .form-select:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
    }
    .custom-input {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        font-size: 0.95rem;
    }
    .custom-input:focus { background-color: #fff; }

    /* Joined Input (Icon + Textarea) */
    .custom-input-group-text { background-color: #f8f9fa; border: 1px solid #dee2e6; }
    .custom-input-joined { background-color: #f8f9fa; border: 1px solid #dee2e6; }
    .custom-input-joined:focus { background-color: #fff; border-color: #dee2e6; border-left-color: transparent; box-shadow: none; }
    .input-group:focus-within .custom-input-group-text { border-color: #ffc107; background-color: #fff; }
    .input-group:focus-within .custom-input-joined { border-color: #ffc107; background-color: #fff; }

    /* === DARK MODE CONFIGURATION === */
    
    /* Backgrounds & Cards */
    .dark .custom-card {
        background-color: #1e293b !important; /* Dark Navy */
        border: 1px solid #334155 !important;
    }
    
    .dark .custom-card-header {
        background-color: rgba(255, 193, 7, 0.15) !important; /* Warning opacity */
        border-bottom-color: rgba(255, 193, 7, 0.1) !important;
    }

    /* Text Colors */
    .dark .custom-heading,
    .dark .text-dark-emphasis { color: #f1f5f9 !important; }
    
    .dark .custom-text-muted,
    .dark .text-muted,
    .dark .custom-form-text,
    .dark .text-secondary { color: #94a3b8 !important; }
    
    .dark .custom-text-warning,
    .dark .text-warning-emphasis, 
    .dark .custom-icon,
    .dark .text-warning { color: #fbbf24 !important; }

    /* Inputs */
    .dark .custom-input,
    .dark .custom-input-group-text,
    .dark .custom-input-joined {
        background-color: #0f172a !important; 
        border-color: #334155 !important;
        color: #fff !important;
    }
    .dark .custom-input:focus,
    .dark .input-group:focus-within .custom-input-joined,
    .dark .input-group:focus-within .custom-input-group-text {
        border-color: #fbbf24 !important;
    }

    /* Buttons */
    .dark .custom-btn-back,
    .dark .custom-btn-light {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    .dark .custom-btn-back:hover,
    .dark .custom-btn-light:hover {
        background-color: #1e293b !important;
    }
    
    .dark .custom-btn-save {
        background-color: #fbbf24 !important;
        border-color: #fbbf24 !important;
        color: #000 !important;
    }
    .dark .custom-btn-save:hover {
        background-color: #f59e0b !important;
    }

    /* Borders */
    .dark .custom-border-top { border-top-color: #334155 !important; }

    /* Select Option Fix in Dark Mode */
    .dark select option { background-color: #0f172a; color: white; }
</style>
@endsection