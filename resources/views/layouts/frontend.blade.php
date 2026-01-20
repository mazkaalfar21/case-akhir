<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Sosial - Melayani Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Bagian hero: latar belakang gradien dengan warna ungu dan cyan */
        .hero-section {
            background: linear-gradient(135deg, #06d1ff 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }

        /* Styling brand navbar: font tebal dan ukuran besar */
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }

        /* Styling card: animasi hover dengan transformasi dan shadow */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Efek hover card: naik ke atas dan shadow lebih besar */
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        /* Icon feature: ukuran besar dengan margin bawah */
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        /* Styling footer: background gelap dengan padding */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 40px 0;
        }

        /* Styling metadata artikel: ukuran kecil dan warna abu */
        .article-meta {
            font-size: 0.9rem;
            color: #6c757d;
        }

        /* Custom badge: ukuran kecil */
        .badge-custom {
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <!-- ===== NAVIGASI UTAMA ===== -->
    <!-- Navbar sticky yang menempel di atas saat scroll -->
    <!-- Warna biru (bg-primary) dengan navigasi responsive -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top bg-primary">
        <div class="container">
            <!-- Logo dan brand website -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-hands-helping me-2"></i>Website Sosial
            </a>

            <!-- Tombol hamburger untuk mobile view -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu navigasi yang bisa dikecilkan -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Menu utama sebelah kiri -->
                <ul class="navbar-nav me-auto">
                    <!-- Tombol Beranda: link ke halaman home -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i>Beranda
                        </a>
                    </li>

                    <!-- Tombol Artikel: link ke daftar semua artikel -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('artikel') }}">
                            <i class="fas fa-newspaper me-1"></i>Artikel
                        </a>
                    </li>

                    <!-- Tombol Agenda: link ke daftar agenda -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('agenda') }}">
                            <i class="fas fa-calendar-alt me-1"></i>Agenda
                        </a>
                    </li>

                    <!-- Tombol Pengaduan: link ke form pengaduan -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pengaduan') }}">
                            <i class="fas fa-comments me-1"></i>Pengaduan
                        </a>
                    </li>

                </ul>

                <!-- ===== MENU SEBELAH KANAN (Kondisional) ===== -->
                <!-- Cek apakah user sudah login atau belum -->
                @auth
                    <!-- Jika user sudah login, tampilkan: nama user, dashboard (jika admin/petugas), logout -->
                    <div class="navbar-nav">
                        <!-- Tampilkan nama user yang login -->
                        <span class="nav-link">
                            <i class="fas fa-user me-1"></i>{{ Auth::user()->nama }}
                        </span>

                        <!-- Tombol Dashboard: hanya tampil jika user adalah admin atau petugas -->
                        @if (Auth::user()->role === 'admin' || Auth::user()->role === 'petugas')
                            <a class="nav-link" href="/{{ Auth::user()->role }}/dashboard">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        @endif

                        <!-- Tombol Logout: form POST yang menghapus session user -->
                        <form action="/logout" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link" style="border: none; background: none;">
                                <i class="fas fa-sign-out-alt me-1"></i>Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Jika user belum login, tampilkan: tombol Login dan Daftar -->
                    <div class="navbar-nav">
                        <!-- Tombol Login: link ke halaman login -->
                        <a class="nav-link" href="/login">
                            <i class="fas fa-sign-in-alt me-1"></i>Masuk
                        </a>
                    </div>
                    <div class="navbar-nav">
                        <!-- Tombol Daftar: link ke halaman signup/registrasi -->
                        <a class="nav-link" href="{{ route('signup') }}">
                            <i class="fas fa-sign-up-alt me-1"></i>Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- ===== KONTEN UTAMA ===== -->
    <!-- Area yield @content diisi oleh view child yang extends layout ini -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <!-- Bagian bawah halaman dengan informasi website, menu cepat, dan kontak -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Kolom 1: Info Website Sosial -->
                <div class="col-md-4">
                    <h5><i class="fas fa-hands-helping me-2"></i>Website Sosial</h5>
                    <p>Platform untuk melayani masyarakat dengan berbagai informasi dan layanan sosial.</p>
                </div>

                <!-- Kolom 2: Menu Cepat dengan link ke halaman penting -->
                <div class="col-md-4">
                    <h5>Menu Cepat</h5>
                    <ul class="list-unstyled">
                        <!-- Link ke artikel terbaru -->
                        <li><a href="{{ route('artikel') }}" class="text-light">Artikel Terbaru</a></li>
                        <!-- Link ke agenda mendatang -->
                        <li><a href="{{ route('agenda') }}" class="text-light">Agenda Mendatang</a></li>
                        <!-- Link ke form pengaduan -->
                        <li><a href="{{ route('pengaduan') }}" class="text-light">Buat Pengaduan</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Informasi Kontak -->
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <!-- Alamat kantor -->
                        <li><i class="fas fa-map-marker-alt me-2"></i> Bogor, Indonesia</li>
                        <!-- Nomor telepon -->
                        <li><i class="fas fa-phone me-2"></i> (021) 123-4567</li>
                        <!-- Email -->
                        <li><i class="fas fa-envelope me-2"></i> info@websitesosial.com</li>
                    </ul>
                </div>
            </div>

            <!-- Garis pemisah -->
            <hr class="my-4 bg-light">

            <!-- Teks copyright -->
            <div class="text-center">
                <p>&copy; 2025 Website Sosial. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPT BOOTSTRAP ===== -->
    <!-- Library JavaScript Bootstrap untuk interaktifitas navbar, dropdown, dll -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
