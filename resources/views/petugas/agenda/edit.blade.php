@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Agenda</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('petugas.agenda.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('petugas.agenda.update', $agenda->agenda_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="judul" class="form-label">Judul Agenda</label>
        <input type="text" name="judul" id="judul" class="form-control" 
            value="{{ old('judul', $agenda->judul) }}" required>
    </div>

    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
    </div>

    <div class="mb-3">
        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
        <input type="datetime-local" name="tanggal_mulai" id="tanggal_mulai" class="form-control" 
            value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('Y-m-d\TH:i')) }}" required>
    </div>

    <div class="mb-3">
        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
        <input type="datetime-local" name="tanggal_selesai" id="tanggal_selesai" class="form-control" 
            value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($agenda->tanggal_selesai)->format('Y-m-d\TH:i')) }}" required>
    </div>

    <div class="mb-3">
        <label for="lokasi" class="form-label">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi" class="form-control" 
            value="{{ old('lokasi', $agenda->lokasi) }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ route('petugas.agenda.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
