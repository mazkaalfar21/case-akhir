@extends('layouts.main')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <h5 class="mt-3">User yang Dihapus</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($user as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->role ?? '-' }}</td>
                        <td class="d-flex">
                            <form action="{{ route('admin.users.restore', $item->user_id) }}" method="POST" class="me-2">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.users.delete_permanent', $item->user_id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada user di trash.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
