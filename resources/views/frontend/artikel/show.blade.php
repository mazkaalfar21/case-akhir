@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-4 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="text-decoration: none; color:black;">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('artikel') }}" style="text-decoration: none; color:black;">Artikel</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($artikel->judul, 50) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Article Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <article>
                        <!-- Article Header -->
                        <header class="mb-4">
                            <span class="badge bg-primary mb-2">{{ $artikel->kategori->nama_kategori }}</span>
                            <h1 class="fw-bold mb-3">{{ $artikel->judul }}</h1>
                            <div class="article-meta d-flex align-items-center mb-3">
                                <div class="d-flex align-items-center me-4">
                                    <i class="fas fa-user me-2 text-primary"></i>
                                    <span>{{ $artikel->user->nama }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar me-2 text-primary"></i>
                                    <span>{{ $artikel->tanggal_posting->format('d M Y H:i') }}</span>
                                </div>
                            </div>

                            <!-- Gambar Utama Artikel -->
                            @if ($artikel->gambar)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}"
                                        class="img-fluid rounded">
                                </div>
                            @endif
                        </header>

                        <!-- Article Content -->
                        <div class="article-content mb-4">
                            {!! str_replace('src="', 'src="' . asset('storage/'), $artikel->konten) !!}
                        </div>

                        <!-- Foto Lampiran (tampil sebagai gambar) -->
                        @php
                            $photos = [];
                            if ($artikel->lampiran) {
                                // jika beberapa file dipisah koma
                                $photos = explode(',', $artikel->lampiran);
                            }
                        @endphp

                        @if (count($photos) > 0)
                            <div class="mb-5">
                                <h5>Foto:</h5>
                                <div class="row g-3">
                                    @foreach ($photos as $photo)
                                        <div class="col-md-4 col-sm-6">
                                            <img src="{{ asset('storage/' . trim($photo)) }}" alt="Foto Artikel"
                                                class="img-fluid rounded">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif


                        <!-- Article Footer -->
                        <footer class="border-top pt-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-eye me-1"></i>Dibaca: {{ $artikel->views ?? 0 }} kali
                                    </small>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">
                                        Terakhir update: {{ $artikel->updated_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </footer>
                    </article>

                    <!-- Related Articles -->
                    @if ($related->count() > 0)
                        <section class="mt-5">
                            <h4 class="mb-4">Artikel Terkait</h4>
                            <div class="row">
                                @foreach ($related as $item)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body d-flex flex-column justify-content-between">
                                                <h6 class="card-title mb-2">
                                                    <a href="{{ route('artikel.show', $item->artikel_id) }}"
                                                        class="text-decoration-none">
                                                        {{ Str::limit($item->judul, 60) }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $item->tanggal_posting->format('d M Y') }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
