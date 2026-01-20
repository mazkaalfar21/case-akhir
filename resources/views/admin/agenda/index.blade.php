@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Agenda</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.agenda.export') }}" class="btn btn-success me-2">Export Excel</a>
        <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary me-2">Tambah Agenda</a>
        <a href="{{ route('admin.agenda.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>
</div>

@if(session('success'))
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Agenda</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Lokasi</th>
                        <th>Penulis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agenda as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ Str::limit($item->judul, 50) }}</td>
                            <td>{{ $item->tanggal_mulai->format('d M Y H:i') }}</td>
                            <td>{{ $item->tanggal_selesai->format('d M Y H:i') }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->user?->nama ?? '-' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.agenda.show', $item) }}" class="btn btn-sm btn-info me-1" title="Lihat">Detail</a>
                                    <a href="{{ route('admin.agenda.edit', $item) }}" class="btn btn-sm btn-warning me-1" title="Edit">Edit</a>
                                    <form action="{{ route('admin.agenda.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus agenda?')" title="Hapus">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                📅 Belum ada agenda. <a href="{{ route('admin.agenda.create') }}">Buat agenda pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
