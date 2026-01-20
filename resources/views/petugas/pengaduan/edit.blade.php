@extends('layouts.main')

@section('content')
<div class="container">
    <h1>Edit Pengaduan</h1>

    <form action="{{ route('petugas.pengaduan.update', $pengaduan->pengaduan_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $pengaduan->judul) }}">
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi</label>
            <textarea name="isi" id="isi" class="form-control" rows="5">{{ old('isi', $pengaduan->isi) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                @foreach(['menunggu','diproses','selesai'] as $status)
                    <option value="{{ $status }}" {{ $pengaduan->status == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('petugas.pengaduan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
