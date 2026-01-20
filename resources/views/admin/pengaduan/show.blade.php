@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detail Pengaduan</h1>
        <div>
            <a href="{{ route('admin.pengaduan.edit', $pengaduan->pengaduan_id) }}" class="btn btn-warning">
                Edit
            </a>
            <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <!-- Kolom kiri -->
                <div class="col-md-8">
                    <h3>{{ $pengaduan->judul }}</h3>

                    <div class="mb-3">
                        <span
                            class="badge bg-{{ $pengaduan->status == 'selesai' ? 'success' : ($pengaduan->status == 'diproses' ? 'warning' : 'secondary') }} fs-6">
                            {{ $pengaduan->status }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <p class="text-muted">
                            Dibuat: {{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }} |
                            Oleh: {{ $pengaduan->user->nama }}
                        </p>
                    </div>

                    <div class="content mb-4">
                        <h5>Isi Pengaduan:</h5>
                        <div class="border p-3 bg-light rounded">
                            {!! nl2br(e($pengaduan->isi)) !!}
                        </div>
                    </div>

                    {{-- Lampiran --}}
                    {{-- @if ($pengaduan->lampiran)
                        <div class="mb-4">
                            <h5>Lampiran</h5>

                            <div class="border rounded p-3 bg-light">
                                {{-- Coba tampilkan gambar jika formatnya adalah image --}}
                                {{-- @php
                                    $ext = strtolower(pathinfo($pengaduan->lampiran, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                @endphp

                                @if ($isImage)
                                    <img src="{{ Storage::url($pengaduan->lampiran) }}"
                                        alt="Lampiran Pengaduan"
                                        class="img-fluid rounded shadow-sm mb-3">
                                @endif
                                
                            </div>
                        </div>
                    @endif --}} 
                </div>

                <!-- Kolom kanan -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6>Informasi Pengaduan</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>ID Pengaduan:</strong> {{ $pengaduan->pengaduan_id }}</p>

                            <p><strong>Status:</strong>
                                <span
                                    class="badge bg-{{ $pengaduan->status == 'selesai' ? 'success' : ($pengaduan->status == 'diproses' ? 'warning' : 'secondary') }}">
                                    {{ $pengaduan->status }}
                                </span>
                            </p>

                            <p><strong>Tanggal Pengaduan:</strong> {{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }}</p>
                            <p><strong>Pengguna:</strong> {{ $pengaduan->user->nama }}</p>
                            <p><strong>Email:</strong> {{ $pengaduan->user->email }}</p>

                            @if ($pengaduan->tindak_lanjut)
                                <p><strong>Tanggal Tindak Lanjut:</strong>
                                    {{ $pengaduan->tindak_lanjut->format('d M Y H:i') }}</p>
                            @endif

                            <p><strong>Dibuat:</strong> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Diupdate:</strong> {{ $pengaduan->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Quick Status Update -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6>Ubah Status</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.pengaduan.update', $pengaduan->pengaduan_id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="judul" value="{{ $pengaduan->judul }}">
                                <input type="hidden" name="isi" value="{{ $pengaduan->isi }}">

                                <div class="mb-3">
                                    <select class="form-select" name="status">
                                        <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>
                                        <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>
                                            Diproses
                                        </option>
                                        <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Update Status</button>
                            </form>
                        </div>
                    </div>

                </div> <!-- End col-md-4 -->
            </div> <!-- End row -->
        </div>
    </div>
@endsection
