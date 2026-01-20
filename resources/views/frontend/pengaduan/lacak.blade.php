@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Lacak Status Pengaduan</h1>
                    <p class="text-center text-muted">Pantau perkembangan pengaduan Anda dengan kode tracking</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tracking Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fas fa-search me-2"></i>Masukkan Kode Tracking</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('pengaduan.proses-lacak') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="kode_tracking" class="form-label">Kode Tracking Pengaduan</label>
                                    <input type="text" class="form-control @error('kode_tracking') is-invalid @enderror"
                                        id="kode_tracking" name="kode_tracking" value="{{ old('kode_tracking') }}"
                                        placeholder="Contoh: PGD-20241201-ABC123" required>
                                    @error('kode_tracking')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Masukkan kode tracking yang Anda terima saat membuat pengaduan
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Lacak Pengaduan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-body text-center">
                            <h5><i class="fas fa-info-circle me-2 text-primary"></i>Fitur Detail Pengaduan</h5>
                            <p class="mb-3">Setelah melacak, Anda dapat melihat detail lengkap pengaduan termasuk:</p>
                            <div class="row text-start">
                                <div class="col-md-6">
                                    <ul>
                                        <li>Timeline progress pengaduan</li>
                                        <li>Catatan dari petugas</li>
                                        <li>Waktu proses</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
                                        <li>Isi pengaduan lengkap</li>
                                        <li>Lampiran (jika ada)</li>
                                        <li>Informasi kontak bantuan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h5><i class="fas fa-question-circle me-2 text-info"></i>Tidak Punya Kode Tracking?</h5>
                            <p class="mb-2">Kode tracking biasanya dikirimkan melalui:</p>
                            <ul class="mb-3">
                                <li>Halaman konfirmasi setelah membuat pengaduan</li>
                                <li>Email konfirmasi (jika Anda mendaftarkan email)</li>
                            </ul>
                            <div class="d-grid gap-2">
                                <a href="{{ route('pengaduan') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Buat Pengaduan Baru
                                </a>
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
