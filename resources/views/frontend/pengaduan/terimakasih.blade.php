@extends('layouts.main')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Terima Kasih</h1>
                    <p class="text-center text-muted">Pengaduan Anda telah berhasil dikirim</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Message -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white text-center">
                            <i class="fas fa-check-circle fa-3x mb-3"></i>
                            <h3 class="mb-0">Pengaduan Berhasil Dikirim!</h3>
                        </div>
                        <div class="card-body text-center">
                            @if (session('success'))
                                <div class="alert alert-success mb-4">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>{{ session('success') }}</strong>
                                </div>
                            @endif


                            @if (session('kode_tracking'))
                                <div class="alert alert-info mt-4">
                                    <h6><i class="fas fa-key me-2"></i>Kode Tracking Pengaduan</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <code class="fs-4">{{ session('kode_tracking') }}</code>
                                        <button class="btn btn-sm btn-outline-primary"
                                            onclick="copyToClipboard('{{ session('kode_tracking') }}')">
                                            <i class="fas fa-copy me-1"></i>Salin
                                        </button>
                                    </div>
                                    <small class="text-muted mt-2 d-block">
                                        Simpan kode ini untuk melacak status pengaduan Anda
                                    </small>
                                </div>
                                <a href="{{ route('pengaduan.detail', session('kode_tracking')) }}"
                                    class="btn btn-primary me-3">
                                    <i class="fas fa-eye me-2"></i>Lihat Detail Pengaduan
                                </a>

                                <div class="text-center mt-4">
                                    <a href="{{ route('pengaduan.lacak') }}" class="btn btn-success">
                                        <i class="fas fa-search me-2"></i>Lacak Pengaduan Saya
                                    </a>
                                </div>
                            @endif


                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="display-4 text-primary">1</div>
                                        <p class="mb-0">Pengaduan Dikirim</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="display-4 text-warning">2</div>
                                        <p class="mb-0">Dalam Proses Review</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="display-4 text-success">3</div>
                                        <p class="mb-0">Akan Ditindaklanjuti</p>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info text-start">
                                <h6><i class="fas fa-info-circle me-2"></i>Proses Selanjutnya</h6>
                                <ul class="mb-0">
                                    <li>Pengaduan Anda sedang dalam proses review oleh tim kami</li>
                                    <li>Anda akan mendapatkan notifikasi via email tentang perkembangan pengaduan</li>
                                    <li>Proses penanganan biasanya memakan waktu 1-3 hari kerja</li>
                                    <li>Tim kami akan menghubungi Anda jika membutuhkan informasi tambahan</li>
                                </ul>
                            </div>

                            <div class="mt-4">
                                <h5>Butuh Bantuan Cepat?</h5>
                                <p class="text-muted">
                                    Hubungi kami di <strong>(021) 123-4567</strong> atau
                                    email <strong>pengaduan@websitesosial.com</strong>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="{{ route('home') }}" class="btn btn-primary">
                                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                                </a>
                                <a href="{{ route('pengaduan') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Buat Pengaduan Baru
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="fas fa-newspaper fa-2x text-primary mb-3"></i>
                                    <h6>Baca Artikel</h6>
                                    <a href="{{ route('artikel') }}" class="btn btn-outline-primary btn-sm">
                                        Lihat Artikel
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="fas fa-calendar-alt fa-2x text-success mb-3"></i>
                                    <h6>Lihat Agenda</h6>
                                    <a href="{{ route('agenda') }}" class="btn btn-outline-success btn-sm">
                                        Cek Agenda
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="fas fa-phone fa-2x text-info mb-3"></i>
                                    <h6>Hubungi Kami</h6>
                                    <a href="tel:0211234567" class="btn btn-outline-info btn-sm">
                                        Telepon Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
