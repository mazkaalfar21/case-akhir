@extends('layouts.frontend')

@section('content')
    <!-- Header Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="text-center mb-3">Buat Pengaduan</h1>
                    <p class="text-center text-muted">Sampaikan pengaduan, keluhan, atau saran Anda untuk perbaikan pelayanan
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengaduan Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Form Pengaduan</h4>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Informasi Pengadu -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2">Informasi Pengadu</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nama_pengadu" class="form-label">Nama Lengkap <span
                                                        class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('nama_pengadu') is-invalid @enderror"
                                                    id="nama_pengadu" name="nama_pengadu" value="{{ old('nama_pengadu') }}"
                                                    placeholder="Masukkan nama lengkap Anda" required>
                                                @error('nama_pengadu')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="email_pengadu" class="form-label">Email <span
                                                        class="text-danger">*</span></label>
                                                <input type="email"
                                                    class="form-control @error('email_pengadu') is-invalid @enderror"
                                                    id="email_pengadu" name="email_pengadu"
                                                    value="{{ old('email_pengadu') }}" placeholder="contoh@email.com"
                                                    required>
                                                @error('email_pengadu')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Pengaduan -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2">Detail Pengaduan</h5>
                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Judul Pengaduan <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                            id="judul" name="judul" value="{{ old('judul') }}"
                                            placeholder="Masukkan judul pengaduan yang jelas dan singkat" required>
                                        @error('judul')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="isi" class="form-label">Isi Pengaduan <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="8"
                                            placeholder="Jelaskan secara detail pengaduan, keluhan, atau saran Anda. Sertakan informasi yang jelas seperti waktu, lokasi, dan pihak yang terlibat."
                                            required>{{ old('isi') }}</textarea>
                                        @error('isi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            <i class="fas fa-lightbulb me-1"></i>
                                            Jelaskan dengan jelas dan lengkap untuk memudahkan proses penanganan.
                                        </div>
                                    </div>
                                </div>

                                <!-- Lampiran -->
                                {{-- <div class="mb-4">
                                    <h5 class="border-bottom pb-2">Lampiran (Opsional)</h5>
                                    <div class="mb-3">
                                        <label for="lampiran" class="form-label">Unggah Dokumen Pendukung</label>
                                        <input type="file" class="form-control @error('lampiran') is-invalid @enderror"
                                            id="lampiran" name="lampiran" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                        @error('lampiran')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Format yang didukung: JPG, PNG, PDF, DOC, DOCX (Maksimal: 2MB)
                                        </div>
                                    </div>
                                </div> --}}

                                <!-- Informasi Proses -->
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i>Informasi Proses Pengaduan</h6>
                                    <ul class="mb-0">
                                        <li>Pengaduan Anda akan diproses dalam waktu 1-3 hari kerja</li>
                                        <li>Status pengaduan dapat dipantau melalui email yang Anda daftarkan</li>
                                        <li>Pastikan data yang diisi adalah benar dan dapat dipertanggungjawabkan</li>
                                        <li>Pengaduan yang tidak memenuhi syarat akan ditolak</li>
                                    </ul>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-secondary">
                                        <i class="fas fa-undo me-2"></i>Reset Form
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pengaduan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-clock me-2 text-primary"></i>Waktu Respon</h6>
                                    <p class="mb-0">Pengaduan akan ditanggapi maksimal 3 hari kerja</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-shield-alt me-2 text-primary"></i>Privasi Terjaga</h6>
                                    <p class="mb-0">Data pribadi Anda akan kami jaga kerahasiaannya</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
