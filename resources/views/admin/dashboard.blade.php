@extends('layouts.main')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success shadow-sm border-0 mt-3 mx-4 animate__animated animate__fadeInDown">
            <b>Selamat datang, {{ Auth::user()->name }}</b> — {{ Session::get('success') }}
        </div>
    @endif
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard Admin</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <span class="btn btn-sm btn-outline-secondary">Halo, {{ Auth::user()->nama }}!</span>
            </div>
        </div>
    </div>


    <!-- Statistik -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ \App\Models\User::count() }}</h4>
                            <p>Total User</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ \App\Models\Artikel::count() }}</h4>
                            <p>Total Artikel</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-newspaper fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ \App\Models\Agenda::count() }}</h4>
                            <p>Total Agenda</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ \App\Models\Pengaduan::count() }}</h4>
                            <p>Total Pengaduan</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-comments fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="/admin/artikel" class="btn btn-outline-primary w-100">
                                Kelola Artikel
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/admin/agenda" class="btn btn-outline-success w-100">
                                Kelola Agenda
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/admin/pengaduan" class="btn btn-outline-warning w-100">
                                Kelola Pengaduan
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/admin/users" class="btn btn-outline-info w-100">
                                Kelola User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Artikel Terbaru</h5>
                </div>
                <div class="card-body">
                    @php $artikel = \App\Models\Artikel::with('user')->latest()->take(5)->get(); @endphp
                    @if ($artikel->count() > 0)
                        @foreach ($artikel as $item)
                            <div class="border-bottom pb-2 mb-2">
                                <h6>{{ $item->judul }}</h6>
                                <small class="text-muted">
                                    Oleh: {{ $item->user->nama }} |
                                    {{ $item->tanggal_posting->format('d M Y') }}
                                </small>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Belum ada artikel.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Pengaduan Terbaru</h5>
                </div>
                <div class="card-body">
                    @php $pengaduan = \App\Models\Pengaduan::with('user')->latest()->take(5)->get(); @endphp
                    @if ($pengaduan->count() > 0)
                        @foreach ($pengaduan as $item)
                            <div class="border-bottom pb-2 mb-2">
                                <h6>{{ $item->judul }}</h6>
                                <small class="text-muted">
                                    Oleh: {{ auth()->user()->nama }} |
                                    Status: <span
                                        class="badge bg-{{ $item->status == 'selesai' ? 'success' : ($item->status == 'diproses' ? 'warning' : 'secondary') }}">{{ $item->status }}</span>
                                </small>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Belum ada pengaduan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
