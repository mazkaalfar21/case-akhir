@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detail Agenda</h1>
        <div>
            <a href="{{ route('admin.agenda.edit', $agenda->agenda_id) }}" class="btn btn-warning">
                Edit
            </a>
            <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h3>{{ $agenda->judul }}</h3>

                    <div class="mb-4">
                        <p class="text-muted">
                            Dibuat: {{ $agenda->created_at->format('d M Y H:i') }} |
                            Oleh: {{ $agenda->user->nama }}
                        </p>
                    </div>

                    <div class="content mb-4">
                        <h5>Deskripsi:</h5>
                        {!! nl2br(e($agenda->deskripsi)) !!}
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Waktu Pelaksanaan</h6>
                                    <p class="mb-1"><strong>Mulai:</strong>
                                        {{ $agenda->tanggal_mulai->format('d M Y H:i') }}</p>
                                    <p class="mb-0"><strong>Selesai:</strong>
                                        {{ $agenda->tanggal_selesai->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Lokasi</h6>
                                    <p class="mb-0">{{ $agenda->lokasi }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6>Informasi Agenda</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>ID Agenda:</strong> {{ $agenda->agenda_id }}</p>
                            <p><strong>Judul:</strong> {{ $agenda->judul }}</p>
                            <p><strong>Lokasi:</strong> {{ $agenda->lokasi }}</p>
                            <p><strong>Tanggal Mulai:</strong> {{ $agenda->tanggal_mulai->format('d M Y H:i') }}</p>
                            <p><strong>Tanggal Selesai:</strong> {{ $agenda->tanggal_selesai->format('d M Y H:i') }}</p>
                            <p><strong>Pembuat:</strong> {{ $agenda->user->nama }}</p>
                            <p><strong>Dibuat:</strong> {{ $agenda->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Diupdate:</strong> {{ $agenda->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
