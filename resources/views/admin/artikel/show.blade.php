@extends('layouts.main')

@section('content')

<div class="container mt-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Detail Artikel</h2>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                Dashboard
            </a>

            <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-warning text-white">
                Edit
            </a>

            <form action="{{ route('admin.artikel.destroy', $artikel) }}" 
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h3 class="fw-bold mb-3">{{ $artikel->judul }}</h3>

            <table class="table table-borderless mb-4" style="max-width: 500px;">
                <tr>
                    <th width="150">Tanggal</th>
                    <td>{{ \Carbon\Carbon::parse($artikel->tanggal_posting)->format('d M Y') }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-{{ $artikel->status == 'published' ? 'success' : 'secondary' }}">
                            {{ ucfirst($artikel->status) }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Kategori</th>
                    <td>{{ $artikel->kategori->nama_kategori ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Penulis</th>
                    <td>{{ $artikel->user->nama ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Foto / Lampiran</th>
                    <td>
                        @if($artikel->lampiran)
                            @php
                                $ext = pathinfo($artikel->lampiran, PATHINFO_EXTENSION);
                            @endphp

                            @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                <img src="{{ asset('storage/' . $artikel->lampiran) }}" 
                                     alt="Lampiran" 
                                     style="max-width: 300px; height: auto; border-radius: 8px;">
                            @elseif(strtolower($ext) === 'pdf')
                                <a href="{{ asset('storage/' . $artikel->lampiran) }}" target="_blank" class="btn btn-primary">
                                    Lihat PDF
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $artikel->lampiran) }}" target="_blank" class="btn btn-secondary">
                                    Download Lampiran
                                </a>
                            @endif
                        @else
                            <span class="text-muted">Tidak ada lampiran</span>
                        @endif
                    </td>
                </tr>
            </table>

            <hr>

            {{-- Konten --}}
            <div style="line-height: 1.7; font-size: 1rem;">
                {!! nl2br(e($artikel->konten)) !!}
            </div>

            <hr>

        </div>
    </div>

</div>

@endsection
    