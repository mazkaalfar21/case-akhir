@extends('layouts.main')

@section('content')
<div class="container py-4">

    <h2 class="mb-3">Detail Agenda</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Judul:</strong> {{ $agenda->judul }}</p>
            <p><strong>Deskripsi:</strong> {{ $agenda->deskripsi }}</p>
            <p><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d M Y H:i') }}</p>
            <p><strong>Tanggal Selesai:</strong> {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->format('d M Y H:i') }}</p>
            <p><strong>Lokasi:</strong> {{ $agenda->lokasi }}</p>

            <a href="{{ route('petugas.agenda.index') }}" class="btn btn-secondary mt-3">
                Kembali
            </a>
        </div>
    </div>

</div>
@endsection
