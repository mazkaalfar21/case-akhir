@extends('layouts.frontend')

@section('content')
@if (Session::get('success'))
    <div class="alert alert-success shadow-sm border-0 mt-3 mx-4 animate__animated animate__fadeInDown">
        <b>{{ Session::get('success') }}
    </div>
@endif
<!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di Website Sosial</h1>
            <p class="lead mb-4">Platform untuk mendapatkan informasi terbaru tentang kegiatan sosial, program bantuan, dan
                layanan masyarakat.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('artikel') }}" class="btn btn-light btn-lg w-100">
                                <i class="fas fa-newspaper me-2"></i>Baca Artikel
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('agenda') }}" class="btn btn-outline-light btn-lg w-100">
                                <i class="fas fa-calendar-alt me-2"></i>Lihat Agenda
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('pengaduan') }}" class="btn btn-outline-light btn-lg w-100">
                                <i class="fas fa-comments me-2"></i>Buat Pengaduan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon text-primary">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h4>Informasi Terkini</h4>
                    <p>Dapatkan informasi terbaru tentang program sosial dan kegiatan masyarakat.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon text-success">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h4>Layanan Sosial</h4>
                    <p>Akses berbagai layanan sosial yang disediakan untuk kesejahteraan masyarakat.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon text-warning">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Pengaduan Online</h4>
                    <p>Sampaikan pengaduan dan keluhan Anda secara online dengan mudah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Artikel Terbaru Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="text-center mb-3">Artikel Terbaru</h2>
                    <p class="text-center text-muted">Informasi dan berita terkini seputar kegiatan sosial</p>
                </div>
            </div>
            <div class="row">
                @foreach ($artikel as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <span class="badge bg-primary badge-custom mb-2">{{ $item->kategori->nama_kategori }}</span>
                                <h5 class="card-title">{{ Str::limit($item->judul, 60) }}</h5>
                                <p class="card-text">{{ Str::limit(strip_tags($item->konten), 120) }}</p>
                                <div class="article-meta">
                                    <small>
                                        <i class="fas fa-user me-1"></i>{{ $item->user->nama }} |
                                        <i class="fas fa-calendar me-1"></i>{{ $item->tanggal_posting->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('artikel.show', $item->artikel_id) }}" class="btn btn-primary btn-sm">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('artikel') }}" class="btn btn-outline-primary">
                    Lihat Semua Artikel <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Agenda Mendatang Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="text-center mb-3">Agenda Mendatang</h2>
                    <p class="text-center text-muted">Jadwal kegiatan sosial yang akan datang</p>
                </div>
            </div>
            <div class="row">
                @foreach ($agenda as $item)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->judul }}</h5>
                                <p class="card-text">{{ Str::limit($item->deskripsi, 150) }}</p>
                                <div class="article-meta">
                                    <small>
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $item->lokasi }} |
                                        <i class="fas fa-calendar me-1"></i>{{ $item->tanggal_mulai->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('agenda.show', $item->agenda_id) }}" class="btn btn-success btn-sm">
                                    Detail Agenda
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('agenda') }}" class="btn btn-outline-success">
                    Lihat Semua Agenda <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Kategori Artikel Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="text-center mb-3">Kategori Artikel</h2>
                    <p class="text-center text-muted">Jelajahi artikel berdasarkan kategori</p>
                </div>
            </div>
            <div class="row">
                @foreach ($kategori as $kat)
                    <div class="col-md-3 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">{{ $kat->nama_kategori }}</h5>
                                <p class="card-text">{{ $kat->deskripsi }}</p>
                                <span class="badge bg-primary">{{ $kat->artikel_count }} Artikel</span>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('artikel.kategori', $kat->slug) }}"
                                    class="btn btn-outline-primary btn-sm">
                                    Lihat Artikel
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="mb-4">Ada Pertanyaan atau Keluhan?</h2>
            <p class="lead mb-4">Sampaikan pengaduan Anda melalui sistem pengaduan online kami</p>
            <a href="{{ route('pengaduan') }}" class="btn btn-light btn-lg">
                <i class="fas fa-paper-plane me-2"></i>Buat Pengaduan Sekarang
            </a>
        </div>
    </section>
@endsection
