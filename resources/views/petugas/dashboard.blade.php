@extends('layouts.main')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success shadow-sm border-0 mt-3 mx-4 animate__animated animate__fadeInDown">
            <b>Selamat datang, {{ Auth::user()->name }}</b> — {{ Session::get('success') }}
        </div>
    @endif
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard Petugas</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <span class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-user me-1"></i>Halo, {{ Auth::user()->nama }}!
            </span>
        </div>
    </div>


    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Pengaduan Menunggu
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pengaduan_menunggu'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pengaduan Diproses
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pengaduan_diproses'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sync-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pengaduan Selesai
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pengaduan_selesai'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Agenda Aktif
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['agenda_aktif'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('petugas.pengaduan.index') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-list me-2"></i>Kelola Pengaduan
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('petugas.agenda.index') }}" class="btn btn-outline-warning w-100">
                                <i class="fas fa-calendar me-2"></i>Kelola Agenda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pengaduan Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i>Pengaduan Terbaru</h6>
                </div>
                <div class="card-body">
                    @if ($pengaduan_terbaru->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach ($pengaduan_terbaru as $pengaduan)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ Str::limit($pengaduan->judul, 40) }}</h6>
                                        <small class="text-muted">
                                            <i
                                                class="fas fa-user me-1"></i>{{ $pengaduan->user?->nama ?? 'User tidak ditemukan' }}
                                            |

                                            <i
                                                class="fas fa-clock me-1"></i>{{ $pengaduan->tanggal_pengaduan?->format('d M Y') ?? '-' }}

                                        </small>
                                    </div>
                                    <span
                                        class="badge bg-{{ $pengaduan->status == 'selesai' ? 'success' : ($pengaduan->status == 'diproses' ? 'warning' : 'secondary') }}">
                                        {{ $pengaduan->status }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('petugas.pengaduan.index') }}" class="btn btn-sm btn-outline-warning">
                                Lihat Semua Pengaduan
                            </a>
                        </div>
                    @else
                        <p class="text-muted text-center mb-0">Belum ada pengaduan</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Agenda Mendatang -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Agenda Mendatang</h6>
                </div>
                <div class="card-body">
                    @if ($agenda_terbaru->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach ($agenda_terbaru as $agenda)
                                <div class="list-group-item">
                                    <h6 class="mb-1">{{ Str::limit($agenda->judul, 40) }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $agenda->lokasi }} |
                                        <i class="fas fa-clock me-1"></i>{{ $agenda->tanggal_mulai->format('d M Y H:i') }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('petugas.agenda.index') }}" class="btn btn-sm btn-outline-success">
                                Lihat Semua Agenda
                            </a>
                        </div>
                    @else
                        <p class="text-muted text-center mb-0">Tidak ada agenda mendatang</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
