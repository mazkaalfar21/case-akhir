@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Pengaduan</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('petugas.pengaduan.create') }}" class="btn btn-primary me-2">
                <i class="fas fa-plus me-2"></i>Buat Pengaduan
            </a>
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">Dashboard</a>
        </div>
    </div>

    @if (session('success'))
    @endif

    <!-- Quick Status Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <a href="?status=menunggu" class="text-decoration-none">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body py-2">
                                        <h5>{{ $pengaduan->where('status', 'menunggu')->count() }}</h5>
                                        <small>Menunggu</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="?status=diproses" class="text-decoration-none">
                                <div class="card bg-warning text-white">
                                    <div class="card-body py-2">
                                        <h5>{{ $pengaduan->where('status', 'diproses')->count() }}</h5>
                                        <small>Diproses</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="?status=selesai" class="text-decoration-none">
                                <div class="card bg-success text-white">
                                    <div class="card-body py-2">
                                        <h5>{{ $pengaduan->where('status', 'selesai')->count() }}</h5>
                                        <small>Selesai</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('petugas.pengaduan.index') }}" class="text-decoration-none">
                                <div class="card bg-primary text-white">
                                    <div class="card-body py-2">
                                        <h5>{{ $pengaduan->count() }}</h5>
                                        <small>Total</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengaduan Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul Pengaduan</th>
                            <th>Pengguna</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ Str::limit($item->judul, 50) }}</td>
                                <td>{{ $item->user?->nama ?? 'User tidak ditemukan' }}</td>
                                <td>{{ $item->tanggal_pengaduan?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $item->status == 'selesai' ? 'success' : ($item->status == 'diproses' ? 'warning' : 'secondary') }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('petugas.pengaduan.show', $item->pengaduan_id) }}"
                                            class="btn btn-sm btn-info me-2" title="Detail">
                                            <i class="fas fa-eye"></i>Detail
                                        </a>
                                        <form action="{{ route('petugas.pengaduan.destroy', $item->pengaduan_id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger me-2" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>Hapus
                                            </button>
                                        </form>

                                        <!-- Quick Status Update -->
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                data-bs-toggle="dropdown" title="Ubah Status">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @foreach (['menunggu', 'diproses', 'selesai'] as $status)
                                                    <li>
                                                        <form
                                                            action="{{ route('petugas.pengaduan.update', $item->pengaduan_id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="judul"
                                                                value="{{ $item->judul }}">
                                                            <input type="hidden" name="isi"
                                                                value="{{ $item->isi }}">
                                                            <input type="hidden" name="status"
                                                                value="{{ $status }}">
                                                            <button type="submit"
                                                                class="dropdown-item">{{ ucfirst($status) }}</button>
                                                        </form>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                    Belum ada pengaduan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                @if (method_exists($pengaduan, 'links'))
                    <div class="mt-3">
                        {{ $pengaduan->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
