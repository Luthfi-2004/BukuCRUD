@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-book-fill display-4"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['total_books']) }}</h2>
                    <p class="mb-0">Total Buku</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-file-earmark-text display-4"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['total_pages']) }}</h2>
                    <p class="mb-0">Total Halaman</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-currency-dollar display-4"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ $stats['average_price'] ? 'Rp ' . number_format($stats['average_price'], 0, ',', '.') : '0' }}</h2>
                    <p class="mb-0">Rata-rata Harga</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-plus-circle display-4"></i>
                </div>
                <div>
                    <a href="{{ route('books.create') }}" class="text-white text-decoration-none">
                        <h5 class="fw-bold mb-0">Tambah Buku</h5>
                        <p class="mb-0">Klik untuk menambah</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Books & Quick Info -->
<div class="row">
    <!-- Latest Books -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    5 Buku Terbaru
                </h5>
                <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @if($stats['latest_books']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Tahun</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['latest_books'] as $book)
                                <tr>
                                    <td>
                                        <strong>{{ Str::limit($book->title, 30) }}</strong>
                                    </td>
                                    <td>{{ Str::limit($book->author, 20) }}</td>
                                    <td>{{ $book->published_year }}</td>
                                    <td class="text-success fw-bold">
                                        Rp {{ number_format($book->price, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('books.show', $book) }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-book display-1 text-muted"></i>
                        <p class="mt-3 text-muted">Belum ada buku tersimpan</p>
                        <a href="{{ route('books.create') }}" class="btn btn-primary">
                            Tambah Buku Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Info Cepat
                </h5>
            </div>
            <div class="card-body">
                @if($stats['most_expensive'])
                <div class="mb-3 p-3 bg-light rounded">
                    <h6 class="fw-bold text-success">💰 Buku Termahal</h6>
                    <p class="mb-1"><strong>{{ Str::limit($stats['most_expensive']->title, 25) }}</strong></p>
                    <p class="mb-0 text-muted small">Rp {{ number_format($stats['most_expensive']->price, 0, ',', '.') }}</p>
                </div>
                @endif
                
                @if($stats['oldest_book'])
                <div class="mb-3 p-3 bg-light rounded">
                    <h6 class="fw-bold text-info">📚 Buku Tertua</h6>
                    <p class="mb-1"><strong>{{ Str::limit($stats['oldest_book']->title, 25) }}</strong></p>
                    <p class="mb-0 text-muted small">Tahun {{ $stats['oldest_book']->published_year }}</p>
                </div>
                @endif
                
                @if($stats['newest_book'])
                <div class="mb-3 p-3 bg-light rounded">
                    <h6 class="fw-bold text-warning">🆕 Buku Terbaru</h6>
                    <p class="mb-1"><strong>{{ Str::limit($stats['newest_book']->title, 25) }}</strong></p>
                    <p class="mb-0 text-muted small">Tahun {{ $stats['newest_book']->published_year }}</p>
                </div>
                @endif
                
                <div class="mt-4">
                    <div class="d-grid gap-2">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-list-ul me-1"></i>
                            Kelola Semua Buku
                        </a>
                        <a href="{{ route('books.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Buku Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Message -->
@if($stats['total_books'] == 0)
<div class="row">
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-body text-center py-5">
                <i class="bi bi-emoji-smile display-1 text-primary"></i>
                <h3 class="mt-3">Selamat Datang di Laravel CRUD!</h3>
                <p class="text-muted mb-4">Mulai kelola koleksi buku Anda dengan mudah dan terorganisir.</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Buku Pertama Anda
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection