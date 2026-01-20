@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola User</h1>
        <div class="btn-toolbar mb-2 mb-md-0">


            {{-- Tambah User --}}
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary me-2">
                <i class="fas fa-plus me-2"></i>Tambah User
            </a>
            <a href="{{ route('admin.users.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
             <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->nama }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{!! $user->getRoleBadge() !!}</td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    @if ($user->user_id === auth()->id())
                                        <span class="badge bg-info">Anda</span>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.users.show', $user->user_id) }}"
                                            class="btn btn-sm btn-info me-1" title="Lihat">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->user_id) }}"
                                            class="btn btn-sm btn-warning me-1" title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        @if ($user->user_id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin hapus user {{ $user->nama }}?')"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="fas fa-users fa-2x mb-3 d-block"></i>
                                    Belum ada user
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h4>{{ $users->where('role', 'admin')->count() }}</h4>
                    <p>Admin</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h4>{{ $users->where('role', 'petugas')->count() }}</h4>
                    <p>Petugas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h4>{{ $users->where('role', 'user')->count() }}</h4>
                    <p>User Biasa</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h4>{{ $users->count() }}</h4>
                    <p>Total User</p>
                </div>
            </div>
        </div>
    </div>
@endsection
