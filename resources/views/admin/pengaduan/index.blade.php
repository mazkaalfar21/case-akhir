@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Pengaduan</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.pengaduan.export') }}" class="btn btn-success me-2">Export Excel</a>
            <a href="{{ route('admin.pengaduan.create') }}" class="btn btn-primary me-2">Buat Pengaduan</a>
            <a href="{{ route('admin.pengaduan.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>

        </div>
    </div>

    @if (session('success'))
    @endif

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
                            <th>Tindak Lanjut</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ Str::limit($item->judul, 50) }}</td>
                                <td>{{ optional($item->user)->nama ?? '-' }}</td>
                                <td>{{ $item->tanggal_pengaduan->format('d M Y') }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $item->status == 'selesai' ? 'success' : ($item->status == 'diproses' ? 'warning' : 'secondary') }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->tindak_lanjut)
                                        {{ $item->tindak_lanjut->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.pengaduan.show', $item->pengaduan_id) }}"
                                            class="btn btn-sm btn-info me-1" title="Lihat">
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.pengaduan.edit', $item->pengaduan_id) }}"
                                            class="btn btn-sm btn-warning me-1" title="Edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.pengaduan.destroy', $item) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus pengaduan?')">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada pengaduan.
                                    <a href="{{ route('admin.pengaduan.create') }}">Buat pengaduan pertama</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Statistik Pengaduan</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body">
                                    <h4>{{ $pengaduan->where('status', 'menunggu')->count() }}</h4>
                                    <p>Menunggu</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h4>{{ $pengaduan->where('status', 'diproses')->count() }}</h4>
                                    <p>Diproses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h4>{{ $pengaduan->where('status', 'selesai')->count() }}</h4>
                                    <p>Selesai</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h4>{{ $pengaduan->count() }}</h4>
                                    <p>Total</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
