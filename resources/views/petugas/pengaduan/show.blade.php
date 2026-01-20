@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Detail Pengaduan</h1>
        <a href="{{ route('petugas.pengaduan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $pengaduan->judul }}</h5>

            <p><strong>Pengguna:</strong> {{ $pengaduan->user?->nama ?? 'User tidak ditemukan' }}</p>

            <p><strong>Tanggal Pengaduan:</strong>
                {{ $pengaduan->tanggal_pengaduan ? $pengaduan->tanggal_pengaduan->format('d M Y') : '-' }}
            </p>

            <p><strong>Status:</strong>
                <span class="badge bg-{{ 
                        $pengaduan->status == 'selesai' 
                            ? 'success' 
                            : ($pengaduan->status == 'diproses' ? 'warning' : 'secondary') 
                    }}">
                    {{ ucfirst($pengaduan->status) }}
                </span>
            </p>

            <p><strong>Isi Pengaduan:</strong></p>
            <p>{{ $pengaduan->isi }}</p>

            {{-- ===================== LAMPIRAN =====================
            @if ($pengaduan->lampiran)
                <p><strong>Lampiran:</strong></p>

                <div class="mb-3">
                    <img src="{{ asset('storage/' . $pengaduan->lampiran) }}" 
                         alt="Lampiran Pengaduan" 
                         class="img-fluid"
                         style="max-width: 400px;">
                </div>
            @else
                <p class="text-muted">Tidak ada lampiran</p>
            @endif --}}
            {{-- ===================================================== --}}

            @if ($pengaduan->tindak_lanjut)
                <p><strong>Tindak Lanjut:</strong> {{ $pengaduan->tindak_lanjut }}</p>
            @endif

            @if ($pengaduan->catatan_tindak_lanjut)
                <p><strong>Catatan:</strong> {{ $pengaduan->catatan_tindak_lanjut }}</p>
            @endif
        </div>
    </div>
@endsection
