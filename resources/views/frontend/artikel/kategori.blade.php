@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('artikel') }}">Artikel</a></li>
                            <li class="breadcrumb-item active">{{ $kategori->nama_kategori }}</li>
                        </ol>
                    </nav>
                    <h1 class="text-center mb-3">Artikel: {{ $kategori->nama_kategori }}</h1>
                    <p class="text-center text-muted">{{ $kategori->deskripsi }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    @if ($artikel->count() > 0)
                        <div class="row g-4">
                            @foreach ($artikel as $item)
                                <div class="col-md-6">
                                    <div class="card h-100 d-flex flex-column">
                                        <div class="card-body flex-grow-1 d-flex flex-column">
                                            <span class="badge bg-primary badge-custom mb-2">{{ $item->kategori->nama_kategori }}</span>
                                            <h5 class="card-title">{{ Str::limit($item->judul, 70) }}</h5>
                                            <p class="card-text">{{ Str::limit(strip_tags($item->konten), 120) }}</p>
                                            <div class="article-meta mt-auto">
                                                <small>
                                                    <i class="fas fa-user me-1"></i>{{ $item->user->nama }} |
                                                    <i class="fas fa-calendar me-1"></i>{{ $item->tanggal_posting->format('d M Y') }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-transparent mt-auto">
                                            <a href="{{ route('artikel.show', $item->artikel_id) }}" class="btn btn-primary btn-sm">
                                                Baca Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="row mt-4">
                            <div class="col">
                                <nav>
                                    {{ $artikel->links() }}
                                </nav>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>Belum ada artikel dalam kategori ini.
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Kategori Lainnya -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-folder me-2"></i>Kategori Lainnya</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach ($allKategori as $kat)
                                    <a href="{{ route('artikel.kategori', $kat->slug) }}"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center
                                        {{ $kat->kategori_id == $kategori->kategori_id ? 'active' : '' }}">
                                        {{ $kat->nama_kategori }}
                                        <span class="badge bg-primary rounded-pill">{{ $kat->artikel_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
