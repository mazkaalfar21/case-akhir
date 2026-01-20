{{-- @extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Hasil Lacak Pengaduan</h1>
                    <p class="text-center text-muted">Status terkini pengaduan Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tracking Result -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-clipboard-check me-2"></i>
                                Informasi Pengaduan
                                <span class="badge bg-light text-dark float-end">Kode:
                                    {{ $pengaduan->kode_tracking }}</span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Status Timeline -->
                            <div class="mb-4">
                                <h5>Status Pengaduan</h5>
                                <div class="timeline">
                                    <div
                                        class="timeline-item {{ $pengaduan->status == 'menunggu' || $pengaduan->status == 'diproses' || $pengaduan->status == 'selesai' ? 'active' : '' }}">
                                        <div class="timeline-marker bg-success"></div>
                                        <div class="timeline-content">
                                            <h6>Pengaduan Diterima</h6>
                                            <small
                                                class="text-muted">{{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }}</small>
                                        </div>
                                    </div>
                                    <div
                                        class="timeline-item {{ $pengaduan->status == 'diproses' || $pengaduan->status == 'selesai' ? 'active' : '' }}">
                                        <div
                                            class="timeline-marker {{ $pengaduan->status == 'diproses' || $pengaduan->status == 'selesai' ? 'bg-warning' : 'bg-secondary' }}">
                                        </div>
                                        <div class="timeline-content">
                                            <h6>Sedang Diproses</h6>
                                            <small class="text-muted">
                                                @if ($pengaduan->status == 'diproses' || $pengaduan->status == 'selesai')
                                                    Dalam penanganan tim
                                                @else
                                                    Menunggu proses
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                    <div class="timeline-item {{ $pengaduan->status == 'selesai' ? 'active' : '' }}">
                                        <div
                                            class="timeline-marker {{ $pengaduan->status == 'selesai' ? 'bg-success' : 'bg-secondary' }}">
                                        </div>
                                        <div class="timeline-content">
                                            <h6>Selesai</h6>
                                            <small class="text-muted">
                                                @if ($pengaduan->status == 'selesai')
                                                    Selesai pada {{ $pengaduan->tindak_lanjut->format('d M Y H:i') }}
                                                @else
                                                    Menunggu penyelesaian
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Current Status -->
                            <div class="alert alert-{{ $pengaduan->getStatusColor() }}">
                                <h5 class="alert-heading">
                                    {{ $pengaduan->getStatusIcon() }} Status Saat Ini:
                                    <span class="text-uppercase">{{ $pengaduan->status }}</span>
                                </h5>
                                @if ($pengaduan->status == 'menunggu')
                                    <p class="mb-0">Pengaduan Anda sedang dalam antrian dan akan segera diproses.</p>
                                @elseif($pengaduan->status == 'diproses')
                                    <p class="mb-0">Pengaduan Anda sedang dalam proses penanganan oleh tim kami.</p>
                                @else
                                    <p class="mb-0">Pengaduan Anda telah selesai ditangani. Terima kasih atas
                                        kontribusinya.</p>
                                @endif
                            </div>

                            <!-- Detail Pengaduan -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6>Detail Pengaduan</h6>
                                            <p class="mb-1"><strong>Judul:</strong> {{ $pengaduan->judul }}</p>
                                            <p class="mb-1"><strong>Kode:</strong> {{ $pengaduan->kode_tracking }}</p>
                                            <p class="mb-1"><strong>Tanggal:</strong>
                                                {{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }}</p>
                                            <p class="mb-0"><strong>Pengadu:</strong> {{ $pengaduan->user->nama }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6>Informasi Kontak</h6>
                                            <p class="mb-1">Butuh bantuan lebih lanjut?</p>
                                            <p class="mb-1"><i class="fas fa-phone me-2"></i>(021) 123-4567</p>
                                            <p class="mb-0"><i
                                                    class="fas fa-envelope me-2"></i>pengaduan@websitesosial.com</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan Tindak Lanjut -->
                            @if ($pengaduan->catatan_tindak_lanjut)
                                <div class="mt-4">
                                    <h6>Catatan Tindak Lanjut</h6>
                                    <div class="card border-info">
                                        <div class="card-body">
                                            {!! nl2br(e($pengaduan->catatan_tindak_lanjut)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <a href="{{ route('pengaduan.lacak') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-search me-2"></i>Lacak Pengaduan Lain
                                </a>

                                <a href="{{ route('pengaduan.detail', $pengaduan->kode_tracking) }}"
                                    class="btn btn-primary">
                                    <i class="fas fa-eye me-2"></i>Lihat Detail Lengkap
                                </a>

                                <a href="{{ route('pengaduan') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Buat Pengaduan Baru
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -30px;
            top: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #6c757d;
        }

        .timeline-item.active .timeline-marker {
            background: #28a745 !important;
        }

        .timeline-content {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
    </style>
@endsection --}}
