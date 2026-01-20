@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Detail Pengaduan</h1>
                    <p class="text-center text-muted">Informasi lengkap pengaduan Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengaduan Detail -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-file-alt me-2"></i>
                                {{ $pengaduan->judul }}
                                <span class="badge bg-light text-dark float-end">Kode:
                                    {{ $pengaduan->kode_tracking }}</span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Status Information -->
                            <div class="row mb-4">
                                <div class="col-md-8">
                                    <div class="alert alert-{{ $pengaduan->getStatusColor() }}">
                                        <h5 class="alert-heading mb-3">
                                            {{ $pengaduan->getStatusIcon() }} Status Pengaduan:
                                            <span class="text-uppercase">{{ $pengaduan->status }}</span>
                                        </h5>

                                        @if ($pengaduan->status == 'menunggu')
                                            <p class="mb-2">Pengaduan Anda telah diterima dan sedang dalam antrian.</p>
                                            <p class="mb-0">Estimasi proses: 1-3 hari kerja</p>
                                        @elseif($pengaduan->status == 'diproses')
                                            <p class="mb-2">Pengaduan Anda sedang ditangani oleh petugas kami.</p>
                                            <p class="mb-0">Tim kami mungkin akan menghubungi Anda untuk informasi
                                                tambahan</p>
                                        @else
                                            <p class="mb-2">Pengaduan Anda telah selesai ditangani.</p>
                                            <p class="mb-0">Selesai pada:
                                                {{ $pengaduan->tindak_lanjut->format('d M Y H:i') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6>Kode Tracking</h6>
                                            <code class="fs-5">{{ $pengaduan->kode_tracking }}</code>
                                            <button class="btn btn-sm btn-outline-primary mt-2 w-100"
                                                onclick="copyToClipboard('{{ $pengaduan->kode_tracking }}')">
                                                <i class="fas fa-copy me-1"></i>Salin Kode
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Timeline -->
                            <div class="mb-5">
                                <h5 class="mb-4">Timeline Proses Pengaduan</h5>
                                <div class="progress-container">
                                    <!-- Step 1: Diterima -->
                                    <div
                                        class="progress-step {{ $pengaduan->status == 'menunggu' || $pengaduan->status == 'diproses' || $pengaduan->status == 'selesai' ? 'completed' : '' }} {{ $pengaduan->status == 'menunggu' ? 'current' : '' }}">
                                        <div class="step-number">1</div>
                                        <div class="step-content">
                                            <h6>Pengaduan Diterima</h6>
                                            <p class="mb-1">Pengaduan Anda telah masuk ke sistem</p>
                                            <small
                                                class="text-muted">{{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }}</small>
                                        </div>
                                    </div>

                                    <!-- Step 2: Diproses -->
                                    <div
                                        class="progress-step {{ $pengaduan->status == 'diproses' || $pengaduan->status == 'selesai' ? 'completed' : '' }} {{ $pengaduan->status == 'diproses' ? 'current' : '' }}">
                                        <div class="step-number">2</div>
                                        <div class="step-content">
                                            <h6>Sedang Diproses</h6>
                                            <p class="mb-1">Tim kami sedang menangani pengaduan Anda</p>
                                            <small class="text-muted">
                                                @if ($pengaduan->status == 'diproses' || $pengaduan->status == 'selesai')
                                                    Dalam penanganan aktif
                                                @else
                                                    Menunggu proses
                                                @endif
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Step 3: Selesai -->
                                    <div
                                        class="progress-step {{ $pengaduan->status == 'selesai' ? 'completed' : '' }} {{ $pengaduan->status == 'selesai' ? 'current' : '' }}">
                                        <div class="step-number">3</div>
                                        <div class="step-content">
                                            <h6>Selesai</h6>
                                            <p class="mb-1">Pengaduan telah selesai ditangani</p>
                                            <small class="text-muted">
                                                @if ($pengaduan->status == 'selesai')
                                                    {{ $pengaduan->tindak_lanjut->format('d M Y H:i') }}
                                                @else
                                                    Menunggu penyelesaian
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pengaduan Details -->
                            <div class="row mb-4">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0"><i class="fas fa-align-left me-2"></i>Isi Pengaduan</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="p-3 bg-light rounded">
                                                {!! nl2br(e($pengaduan->isi)) !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header bg-secondary text-white">
                                            <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-2">
                                                <strong><i class="fas fa-user me-2"></i>Pengadu:</strong><br>
                                                {{ $pengaduan->user->nama }}
                                            </p>
                                            <p class="mb-2">
                                                <strong><i class="fas fa-envelope me-2"></i>Email:</strong><br>
                                                {{ $pengaduan->user->email }}
                                            </p>
                                            <p class="mb-2">
                                                <strong><i class="fas fa-calendar me-2"></i>Tanggal:</strong><br>
                                                {{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }}
                                            </p>
                                            @if ($pengaduan->lampiran)
                                                <p class="mb-0">
                                                    <strong><i class="fas fa-paperclip me-2"></i>Lampiran:</strong><br>
                                                    <a href="{{ Storage::url($pengaduan->lampiran) }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary mt-1">
                                                        <i class="fas fa-download me-1"></i>Download
                                                    </a>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan Tindak Lanjut -->
                            @if ($pengaduan->catatan_tindak_lanjut)
                                <div class="mb-4">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Catatan Tindak
                                                Lanjut</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="p-3 bg-light rounded">
                                                {!! nl2br(e($pengaduan->catatan_tindak_lanjut)) !!}
                                            </div>
                                            @if ($pengaduan->tindak_lanjut)
                                                <small class="text-muted mt-2 d-block">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Ditindaklanjuti pada:
                                                    {{ $pengaduan->tindak_lanjut->format('d M Y H:i') }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Informasi Kontak -->
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-phone me-2"></i>Butuh Bantuan?</h6>
                                <p class="mb-2">Jika Anda memiliki pertanyaan lebih lanjut tentang pengaduan ini, hubungi:
                                </p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><i class="fas fa-phone me-2"></i><strong>Telepon:</strong> (021)
                                            123-4567</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><i class="fas fa-envelope me-2"></i><strong>Email:</strong>
                                            pengaduan@websitesosial.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <a href="{{ route('pengaduan.lacak') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-search me-2"></i>Lacak Pengaduan Lain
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
        .progress-container {
            position: relative;
            padding-left: 50px;
        }

        .progress-step {
            position: relative;
            margin-bottom: 30px;
            padding: 15px;
            border-radius: 8px;
            background: #f8f9fa;
            border-left: 4px solid #6c757d;
        }

        .progress-step.completed {
            border-left-color: #28a745;
            background: #f8fff9;
        }

        .progress-step.current {
            border-left-color: #00bfff;
            background: #f0f8ff;
            box-shadow: 0 2px 5px rgba(0, 123, 255, 0.1);
        }

        .step-number {
            position: absolute;
            left: -50px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #6c757d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .progress-step.completed .step-number {
            background: #28a745;
        }

        .progress-step.current .step-number {
            background: #007bff;
        }

        .step-content h6 {
            margin-bottom: 5px;
            color: #333;
        }
    </style>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Kode tracking berhasil disalin: ' + text);
            }, function(err) {
                console.error('Gagal menyalin: ', err);
            });
        }
    </script>
@endsection
