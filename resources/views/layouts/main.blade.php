<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Sosial</title>
    <!-- Link CSS Bootstrap untuk styling responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        <!-- Styling brand navbar: font tebal agar menonjol -->
        .navbar-brand {
            font-weight: bold;
        }

        <!-- Styling card: animasi smooth saat hover -->
        .card {
            transition: transform 0.2s;
        }

        <!-- Efek hover card: naik ke atas 5px -->
        .card:hover {
            transform: translateY(-5px);
        }

    </style>
</head>

<body>
    <!-- ===== NAVIGASI UTAMA ===== -->
    <!-- Navbar dengan warna biru primary yang tidak sticky (tidak menempel) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <!-- Logo/Brand Website Sosial -->
            <a class="navbar-brand" href="/">Website Sosial</a>

            <!-- Tombol hamburger untuk mode mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu navigasi yang bisa dikecilkan di mobile -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Menu utama sebelah kiri -->
                <ul class="navbar-nav me-auto">
                    <!-- Link Beranda ke halaman utama -->
                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>

                    <!-- Link Artikel ke daftar semua artikel -->
                    <li class="nav-item">
                        <a class="nav-link" href="/artikel">Artikel</a>
                    </li>

                    <!-- Link Agenda ke daftar agenda -->
                    <li class="nav-item">
                        <a class="nav-link" href="/agenda">Agenda</a>
                    </li>

                    <!-- Link Pengaduan ke form pengaduan -->
                    <li class="nav-item">
                        <a class="nav-link" href="/pengaduan">Pengaduan</a>
                    </li>
                </ul>

                <!-- ===== MENU SEBELAH KANAN (Kondisional) ===== -->
                <!-- Cek apakah user sudah login atau belum -->
                @auth
                    <!-- Jika user sudah login: tampilkan nama dan role user, tombol logout -->
                    <!-- Salam dengan nama user yang login -->
                    <span class="navbar-text me-3">
                        Halo, {{ Auth::user()->nama }}
                        <!-- Badge menampilkan role user (admin/petugas/user) -->
                        <small class="badge bg-light text-dark">{{ Auth::user()->role }}</small>
                    </span>

                    <!-- Tombol Logout: form POST yang menghapus session user -->
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <!-- Jika user belum login: tampilkan tombol Login -->
                    <a href="/login" class="btn btn-outline-light btn-sm">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- ===== KONTEN UTAMA ===== -->
    <!-- Container dengan margin top 4 untuk jarak dari navbar -->
    <div class="container mt-4">
        <!-- Alert Success: tampil jika ada pesan sukses dari session -->
        @if (session('success'))
            <!-- Alert berwarna hijau dengan tombol close -->
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <!-- Tombol X untuk menutup alert -->
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Alert Error: tampil jika ada pesan error dari session -->
        @if (session('error'))
            <!-- Alert berwarna merah dengan tombol close -->
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <!-- Tombol X untuk menutup alert -->
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Yield @content: area yang diisi oleh view child yang extends layout ini -->
        <!-- Setiap halaman akan inject kontennya di sini -->
        @yield('content')
    </div>

    <!-- ===== FOOTER ===== -->
    <!-- Bagian bawah halaman dengan background putih -->
    <footer class="bg-white text-dark mt-5 py-4">
        <div class="container text-center">
            <!-- Teks copyright dengan tahun -->
            <p>&copy; 2024 Website Sosial. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- ===== SCRIPT BOOTSTRAP ===== -->
    <!-- Library JavaScript Bootstrap untuk interaktifitas komponen (navbar toggle, alerts, dll) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
