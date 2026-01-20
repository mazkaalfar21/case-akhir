@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detail User</h1>
        <div>
            <a href="{{ route('admin.users.edit', $user->user_id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">

        {{-- ================= LEFT CONTENT ================= --}}
        <div class="col-md-8">

            {{-- Informasi User --}}
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi User</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Lengkap:</strong> {{ $user->nama }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Role:</strong>
                                <span
                                    class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'petugas' ? 'warning' : 'secondary') }}">
                                    {{ $user->role }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>ID User:</strong> {{ $user->user_id }}</p>
                            <p><strong>Terdaftar:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Terakhir Update:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik Aktivitas --}}
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Statistik Aktivitas</h5>
                </div>
                <div class="card-body">
                    @php
                        $artikelCount = $user->getArtikelCount();
                        $agendaCount = $user->getAgendaCount();
                        $pengaduanCount = $user->getPengaduanCount();
                    @endphp

                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="display-4 text-primary">{{ $user->artikel_count }}</div>
                            <p>Artikel</p>
                        </div>
                        <div class="col-md-4">
                            <div class="display-4 text-success">{{ $user->agenda_count }}</div>
                            <p>Agenda</p>
                        </div>
                        <div class="col-md-4">
                            <div class="display-4 text-warning">{{ $user->pengaduan_count }}</div>
                            <p>Pengaduan</p>
                        </div>
                    </div>

                    @if ($artikelCount > 0 || $agendaCount > 0 || $pengaduanCount > 0)
                        <hr>
                        <h6>Detail Aktivitas:</h6>
                        <div class="row">
                            @if ($artikelCount > 0)
                                <div class="col-md-4">
                                    <small class="text-muted">
                                        <i class="fas fa-newspaper me-1"></i>
                                        {{ $artikelCount }} artikel dibuat
                                    </small>
                                </div>
                            @endif
                            @if ($agendaCount > 0)
                                <div class="col-md-4">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $agendaCount }} agenda dibuat
                                    </small>
                                </div>
                            @endif
                            @if ($pengaduanCount > 0)
                                <div class="col-md-4">
                                    <small class="text-muted">
                                        <i class="fas fa-comments me-1"></i>
                                        {{ $pengaduanCount }} pengaduan dibuat
                                    </small>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center text-muted mt-3">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Belum ada aktivitas</p>
                        </div>
                    @endif
                </div>
            </div>

        </div> {{-- END LEFT --}}

        {{-- ================= RIGHT SIDEBAR ================= --}}
        <div class="col-md-4">

            {{-- Quick Actions --}}
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">⚡ Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">

                        @if ($user->user_id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Yakin hapus user {{ $user->nama }}?')">
                                    <i class="fas fa-trash me-2"></i>Hapus User
                                </button>
                            </form>
                        @else
                            <button class="btn btn-danger w-100" disabled>
                                <i class="fas fa-ban me-2"></i>Tidak bisa hapus akun sendiri
                            </button>
                        @endif

                        <a href="mailto:{{ $user->email }}" class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i>Kirim Email
                        </a>
                    </div>
                </div>
            </div>

            {{-- Role Information --}}
            <div class="card mt-4">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">Informasi Role</h5>
                </div>
                <div class="card-body">
                    @if ($user->role == 'admin')
                        <p><strong>Akses Admin:</strong> Penuh</p>
                        <ul class="small">
                            <li>Kelola semua user</li>
                            <li>Kelola artikel, agenda, pengaduan</li>
                            <li>Akses ke semua dashboard</li>
                        </ul>
                    @elseif($user->role == 'petugas')
                        <p><strong>Akses Petugas:</strong> Terbatas</p>
                        <ul class="small">
                            <li>Hanya kelola pengaduan & agenda</li>
                            <li>Tidak bisa hapus data</li>
                            <li>Tidak bisa kelola user</li>
                        </ul>
                    @else
                        <p><strong>Akses User Biasa:</strong> Minimal</p>
                        <ul class="small">
                            <li>Hanya akses frontend</li>
                            <li>Bisa buat pengaduan</li>
                            <li>Tidak ada akses admin</li>
                        </ul>
                    @endif
                </div>
            </div>

        </div> {{-- END RIGHT --}}

    </div> {{-- END ROW --}}
@endsection
