@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Artikel</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.artikel.export') }}" class="btn btn-success me-2">Export Excel</a>
        <a href="{{ route('admin.artikel.export_pdf') }}" class="btn btn-danger me-2">Export PDF</a>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary me-2">Tambah Artikel</a>
        <a href="{{ route('admin.artikel.trash') }}" class="btn btn-danger me-2">Data Sampah</a>  
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
        
    </div>
</div>

@if(session('success'))
   <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Penulis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($artikel as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ Str::limit($item->judul, 50) }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $item->status == 'published' ? 'success' : 'secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>{{ $item->tanggal_posting ? $item->tanggal_posting->format('d M Y') : '-' }}</td>
                            <td>{{ $item->user->nama ?? '-' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.artikel.show', $item->artikel_id) }}"
                                       class="btn btn-sm btn-info me-1">Detail</a>
                                    <a href="{{ route('admin.artikel.edit', $item->artikel_id) }}"
                                       class="btn btn-sm btn-warning me-1">Edit</a>
                                    <form action="{{ route('admin.artikel.destroy', $item->artikel_id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus artikel?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada artikel. <a href="{{ route('admin.artikel.create') }}">Buat artikel pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
