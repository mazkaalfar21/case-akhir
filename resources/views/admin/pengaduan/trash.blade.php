@extends('layouts.main')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <h5 class="mt-3">Artikel yang Dihapus</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduan as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->kategori->nama ?? '-' }}</td>
                        <td class="d-flex">
                            <form action="{{ route('admin.pengaduan.restore', $item->pengaduan_id) }}" method="POST" class="me-2">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.pengaduan.delete_permanent', $item->pengaduan_id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada pengaduan di trash.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
