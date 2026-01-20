@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Agenda</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('petugas.agenda.create') }}" class="btn btn-primary me-2">
            <i class="fas fa-plus me-2"></i>Tambah Agenda
        </a>
        <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>
</div>

@if (session('success'))
@endif

<!-- Filter Status Agenda -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row text-center">
                    @php
                        $now = now();
                        $akanDatang = $agendas->filter(fn($item) => $now < $item->tanggal_mulai)->count();
                        $berlangsung = $agendas->filter(fn($item) => $now >= $item->tanggal_mulai && $now <= $item->tanggal_selesai)->count();
                        $selesai = $agendas->filter(fn($item) => $now > $item->tanggal_selesai)->count();
                        $total = $agendas->count();
                    @endphp
                    <div class="col-md-3">
                        <a href="?status=akan_datang" class="text-decoration-none">
                            <div class="card bg-info text-white">
                                <div class="card-body py-2">
                                    <h5>{{ $akanDatang }}</h5>
                                    <small>Akan Datang</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="?status=berlangsung" class="text-decoration-none">
                            <div class="card bg-warning text-white">
                                <div class="card-body py-2">
                                    <h5>{{ $berlangsung }}</h5>
                                    <small>Berlangsung</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="?status=selesai" class="text-decoration-none">
                            <div class="card bg-success text-white">
                                <div class="card-body py-2">
                                    <h5>{{ $selesai }}</h5>
                                    <small>Selesai</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('petugas.agenda.index') }}" class="text-decoration-none">
                            <div class="card bg-primary text-white">
                                <div class="card-body py-2">
                                    <h5>{{ $total }}</h5>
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

<!-- Agenda Table -->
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
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendas as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($agendas->currentPage() - 1) * $agendas->perPage() }}</td>
                            <td>{{ Str::limit($item->judul, 40) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y H:i') }}</td>
                            <td>{{ Str::limit($item->lokasi, 30) }}</td>
                            <td>
                                @php
                                    if ($now < $item->tanggal_mulai) {
                                        $status = 'akan_datang';
                                        $color = 'info';
                                    } elseif ($now >= $item->tanggal_mulai && $now <= $item->tanggal_selesai) {
                                        $status = 'berlangsung';
                                        $color = 'warning';
                                    } else {
                                        $status = 'selesai';
                                        $color = 'success';
                                    }
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    @if($status == 'akan_datang') Akan Datang
                                    @elseif($status == 'berlangsung') Berlangsung
                                    @else Selesai
                                    @endif
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('petugas.agenda.show', $item->agenda_id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('petugas.agenda.edit', $item->agenda_id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('petugas.agenda.destroy', $item->agenda_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus agenda ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fas fa-calendar fa-2x mb-3 d-block"></i>
                                Belum ada agenda
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($agendas->hasPages())
            <div class="mt-3">
                {{ $agendas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
