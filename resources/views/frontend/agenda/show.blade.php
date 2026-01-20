@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-4 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="text-decoration: none; color:black">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agenda') }}" style="text-decoration: none; color:black;">Agenda</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($agenda->judul, 50) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Agenda Detail -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h2 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>{{ $agenda->judul }}</h2>
                        </div>
                        <div class="card-body">
                            <!-- Status Badge -->
                            @php
                                $isUpcoming = $agenda->tanggal_mulai > now();
                                $isOngoing = $agenda->tanggal_mulai <= now() && $agenda->tanggal_selesai >= now();
                                $isPast = $agenda->tanggal_selesai < now();
                            @endphp

                            <div class="mb-4">
                                @if ($isUpcoming)
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-clock me-1"></i>Akan Datang
                                    </span>
                                @elseif($isOngoing)
                                    <span class="badge bg-warning fs-6">
                                        <i class="fas fa-play-circle me-1"></i>Sedang Berlangsung
                                    </span>
                                @else
                                    <span class="badge bg-secondary fs-6">
                                        <i class="fas fa-check-circle me-1"></i>Sudah Berlalu
                                    </span>
                                @endif
                            </div>

                            <!-- Agenda Description -->
                            <div class="mb-4">
                                <h5>Deskripsi Agenda</h5>
                                <div class="border p-3 bg-light rounded">
                                    {!! nl2br(e($agenda->deskripsi)) !!}
                                </div>
                            </div>

                            <!-- Agenda Details -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6><i class="fas fa-map-marker-alt me-2 text-primary"></i>Lokasi</h6>
                                            <p class="mb-0 fs-5">{{ $agenda->lokasi }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6><i class="fas fa-user me-2 text-primary"></i>Penanggung Jawab</h6>
                                            <p {{ $agenda->user?->nama ?? 'Anonim' }}></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Time Information -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0"><i class="fas fa-play-circle me-2"></i>Waktu Mulai</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0 fs-5">
                                                {{ $agenda->tanggal_mulai->format('l, d F Y') }}
                                            </p>
                                            <p class="mb-0 text-muted">
                                                Pukul {{ $agenda->tanggal_mulai->format('H:i') }} WIB
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0"><i class="fas fa-stop-circle me-2"></i>Waktu Selesai</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0 fs-5">
                                                {{ $agenda->tanggal_selesai->format('l, d F Y') }}
                                            </p>
                                            <p class="mb-0 text-muted">
                                                Pukul {{ $agenda->tanggal_selesai->format('H:i') }} WIB
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Duration -->
                            <div class="alert alert-info">
                                <h6><i class="fas fa-hourglass-half me-2"></i>Durasi Kegiatan</h6>
                                @php
                                    $duration = $agenda->tanggal_mulai->diff($agenda->tanggal_selesai);
                                @endphp
                                <p class="mb-0">
                                    Kegiatan berlangsung selama
                                    <strong>
                                        @if ($duration->d > 0)
                                            {{ $duration->d }} hari
                                        @endif
                                        @if ($duration->h > 0)
                                            {{ $duration->h }} jam
                                        @endif
                                        @if ($duration->i > 0)
                                            {{ $duration->i }} menit
                                        @endif
                                    </strong>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        Dibuat: {{ $agenda->created_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">
                                        <i class="fas fa-sync-alt me-1"></i>
                                        Diupdate: {{ $agenda->updated_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('agenda') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Agenda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
