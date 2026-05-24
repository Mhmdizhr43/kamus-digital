@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <h2 class="mb-3 text-primary fw-bold">Kamus Digital Bahasa Daerah</h2>
            <p class="text-muted mb-4">Balai Bahasa Provinsi Sulawesi Tenggara</p>
            
            <form action="{{ route('home') }}" method="GET">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" name="search" class="form-control" placeholder="Cari kata (Indonesia atau Daerah)..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($words as $word)
        <div class="col-md-6 mb-3">
            <div class="card h-100 hover-shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h4 class="card-title text-primary fw-bold">{{ $word->word }}</h4>
                        <span class="badge bg-info text-dark">{{ $word->language->name }}</span>
                    </div>
                    <p class="card-text fs-5 text-secondary">{{ Str::limit($word->meaning, 100) }}</p>
                    <a href="{{ route('dictionary.show', $word->id) }}" class="btn btn-sm btn-outline-primary stretched-link">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <h5 class="fw-normal">Belum ada data kosakata ditemukan.</h5>
                <p>Coba kata kunci lain.</p>
            </div>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $words->links() }}
    </div>
</div>
@endsection