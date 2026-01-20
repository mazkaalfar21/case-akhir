@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Agenda Kegiatan</h1>
                    <p class="text-center text-muted">Jadwal kegiatan sosial dan masyarakat yang akan datang</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5">
        <div class="container">
            <!-- Agenda Mendatang -->
            <div class="row mb-5">
                <div class="col">
                    <h3 class="mb-4">Agenda Mendatang</h3>
                    @if ($agenda->count() > 0)
                        <div class="row">
                            @foreach ($agenda as $item)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 border-success">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="mb-0">
                                                <i class="fas fa-calendar-check me-2"></i>{{ $item->judul }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text">{{ Str::limit($item->deskripsi, 150) }}</p>
                                            <div class="agenda-meta">
                                                <p class="mb-1">
                                                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                                    <strong>Lokasi:</strong> {{ $item->lokasi }}
                                                </p>
                                                <p class="mb-1">
                                                    <i class="fas fa-clock me-2 text-primary"></i>
                                                    <strong>Mulai:</strong> {{ $item->tanggal_mulai->format('d M Y H:i') }}
                                                </p>
                                                <p class="mb-0">
                                                    <i class="fas fa-hourglass-end me-2 text-primary"></i>
                                                    <strong>Selesai:</strong>
                                                    {{ $item->tanggal_selesai->format('d M Y H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <a href="{{ route('agenda.show', $item->agenda_id) }}"
                                                class="btn btn-success btn-sm">
                                                <i class="fas fa-info-circle me-1"></i>Detail Agenda
                                            </a>
                                            <small class="text-muted ms-2">
                                                <i class="fas fa-user me-1"></i>{{ $item->user->nama }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>Tidak ada agenda mendatang.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Agenda Berlalu -->
            <div class="row">
                <div class="col">
                    <h3 class="mb-4">Agenda Berlalu</h3>
                    @if ($agenda_berlalu->count() > 0)
                        <div class="row">
                            @foreach ($agenda_berlalu as $item)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 border-secondary">
                                        <div class="card-header bg-secondary text-white">
                                            <h5 class="mb-0">
                                                <i class="fas fa-calendar-times me-2"></i>{{ $item->judul }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text">{{ Str::limit($item->deskripsi, 150) }}</p>
                                            <div class="agenda-meta">
                                                <p class="mb-1">
                                                    <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                                    <strong>Lokasi:</strong> {{ $item->lokasi }}
                                                </p>
                                                <p class="mb-1">
                                                    <i class="fas fa-clock me-2 text-muted"></i>
                                                    <strong>Waktu:</strong> {{ $item->tanggal_mulai->format('d M Y H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <a href="{{ route('agenda.show', $item->agenda_id) }}"
                                                class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-info-circle me-1"></i>Lihat Detail
                                            </a>
                                            <small class="text-muted ms-2">
                                                <i {{ optional($item->user)->nama ?? 'Anonim' }}>

                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination Agenda Berlalu -->
                        @if ($agenda_berlalu->hasPages())
                            <div class="row mt-4">
                                <div class="col">
                                    <nav>
                                        <ul class="pagination justify-content-center">
                                            {{ $agenda_berlalu->links() }}
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>Tidak ada agenda yang telah berlalu.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <div class="display-4 fw-bold">{{ $agenda->count() }}</div>
                    <p class="mb-0">Agenda Mendatang</p>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="display-4 fw-bold">{{ $agenda_berlalu->count() }}</div>
                    <p class="mb-0">Agenda Berlalu</p>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="display-4 fw-bold">{{ $agenda->count() + $agenda_berlalu->count() }}</div>
                    <p class="mb-0">Total Agenda</p>
                </div>
            </div>
        </div>
    </section>
@endsection
