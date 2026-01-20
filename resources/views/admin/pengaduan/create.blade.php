@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Buat Pengaduan Baru</h1>
        <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Pengaduan</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul"
                        name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul pengaduan" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Pengaduan</label>
                    <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="8"
                        placeholder="Jelaskan detail pengaduan Anda..." required>{{ old('isi') }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- <div class="mb-3">
                    <label for="lampiran" class="form-label">Lampiran (Opsional)</label>
                    <input type="file" class="form-control @error('lampiran') is-invalid @enderror" id="lampiran"
                        name="lampiran" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Format: JPG, PNG, PDF (Max: 2MB)</small>
                    @error('lampiran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <div class="alert alert-info">
                    <strong>ℹInformasi:</strong>
                    Pengaduan yang Anda buat akan langsung masuk ke sistem dan dapat dipantau perkembangannya.
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
                    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
