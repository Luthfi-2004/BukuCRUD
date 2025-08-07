@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)
@section('page-title', 'Detail Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-book me-2"></i>
                        {{ $book->title }}
                    </h5>
                    <div>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil me-1"></i>
                            Edit
                        </a>
                        <form action="{{ route('books.destroy', $book) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted">Judul:</td>
                                <td>{{ $book->title }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Penulis:</td>
                                <td>{{ $book->author }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Penerbit:</td>
                                <td>{{ $book->publisher }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Tahun Terbit:</td>
                                <td>{{ $book->published_year }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted">Jumlah Halaman:</td>
                                <td>{{ number_format($book->pages) }} halaman</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Harga:</td>
                                <td class="fw-bold text-success">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Ditambahkan:</td>
                                <td>{{ $book->created_at->format('d F Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Diupdate:</td>
                                <td>{{ $book->updated_at->format('d F Y, H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($book->description)
                <div class="mt-4">
                    <h6 class="fw-bold text-muted">Deskripsi:</h6>
                    <div class="bg-light p-3 rounded">
                        <p class="mb-0">{{ $book->description }}</p>
                    </div>
                </div>
                @endif

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Daftar
                    </a>
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>
                        Edit Buku Ini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection