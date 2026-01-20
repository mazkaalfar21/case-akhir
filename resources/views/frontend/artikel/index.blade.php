@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Semua Artikel</h1>
                    <p class="text-center text-muted">Informasi dan berita terkini seputar kegiatan sosial masyarakat</p>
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
                    <div class="row g-4">
                        @forelse($artikel as $item)
                            <div class="col-md-6 d-flex">
                                <div class="card h-100 d-flex flex-column w-100">
                                    <div class="card-body d-flex flex-column">
                                        <span class="badge bg-primary mb-2">{{ $item->kategori->nama_kategori }}</span>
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
                                        <a href="{{ route('artikel.show', $item->artikel_id) }}"
                                           class="btn btn-primary btn-sm w-100">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>Belum ada artikel yang tersedia.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if ($artikel->hasPages())
                        <div class="row mt-4">
                            <div class="col">
                                <nav>
                                    {{ $artikel->links() }}
                                </nav>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Kategori -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-folder me-2"></i>Kategori</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach ($kategori as $kat)
                                    <a href="{{ route('artikel.kategori', $kat->slug) }}"
                                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        {{ $kat->nama_kategori }}
                                        <span class="badge bg-primary rounded-pill">{{ $kat->artikel_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Artikel Terbaru -->
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-fire me-2"></i>Artikel Terbaru</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $recentArticles = \App\Models\Artikel::where('status', 'published')
                                    ->with('kategori')
                                    ->orderBy('tanggal_posting', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp

                            @foreach ($recentArticles as $recent)
                                <div class="mb-3 pb-3 border-bottom">
                                    <h6 class="mb-1">
                                        <a href="{{ route('artikel.show', $recent->artikel_id) }}"
                                           class="text-decoration-none">
                                            {{ Str::limit($recent->judul, 50) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>{{ $recent->tanggal_posting->format('d M Y') }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
