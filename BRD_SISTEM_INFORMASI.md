# DOKUMEN KEBUTUHAN BISNIS (BRD)
## SISTEM MANAJEMEN INFORMASI & PENGADUAN

---

## Daftar Isi

1. Definisi Kebutuhan Bisnis
2. Pendahuluan
3. Ruang Lingkup
4. Perspektif Sistem
5. Kebutuhan Bisnis
6. Dokumen Terkait
7. Persetujuan

---

## 1. Definisi Kebutuhan Bisnis

### Catatan Perubahan & Amandemen

| Aspek | Detail |
|-------|--------|
| ID Proyek | Akhir |
| Nama Proyek | Sistem Manajemen Informasi & Pengaduan |
| Nama Pemohon | PT. Kode Inkorporasi (KODINK) |
| Sistem/Aplikasi | Aplikasi Portal Informasi & Manajemen Pengaduan |
| Status Dokumen | Versi 1 |

### Riwayat Versi

| Versi | Tanggal | Penulis | Pereview | Penyetuju | Ringkasan |
|-------|---------|---------|----------|-----------|-----------|
| 1.0 | 19-01-2026 | Business Analyst | Product Owner | Project Manager | Versi awal berdasarkan analisis kode |

---

## 2. Pendahuluan

### 2.1. Latar Belakang

Pada era digital ini, kebutuhan akan sistem manajemen informasi yang terintegrasi menjadi semakin penting bagi organisasi modern. Organisasi memerlukan cara yang efisien untuk mengelola konten, agenda, serta menerima dan memproses pengaduan dari publik.

Sistem ini dikembangkan untuk mengatasi kebutuhan:
- **Manajemen Konten Informasi**: Pengelolaan artikel dan berita yang dapat diakses publik
- **Manajemen Jadwal Kegiatan**: Pengelolaan agenda dan event organisasi
- **Sistem Pengaduan**: Platform untuk masyarakat menyampaikan keluhan, saran, dan masukan
- **Manajemen Pengguna**: Pengelolaan akses pengguna dengan sistem role berbasis

Dengan aplikasi ini, organisasi dapat meningkatkan transparansi, keterlibatan masyarakat, dan efisiensi operasional dalam penyebarluasan informasi dan penanganan pengaduan.

### 2.2. Tujuan & Peningkatan yang Diharapkan

**Tujuan Umum:**
Mengembangkan sistem manajemen informasi terpadu yang memungkinkan organisasi untuk:
1. Menyebarkan informasi dan konten secara efisien kepada masyarakat
2. Mengelola agenda dan jadwal kegiatan organisasi
3. Menerima, memproses, dan melacak pengaduan masyarakat dengan transparan
4. Mengelola akses pengguna dengan kontrol berbasis peran (role-based)

**Peningkatan yang Diharapkan:**
- Peningkatan efisiensi dalam pengelolaan konten hingga 60%
- Peningkatan transparansi komunikasi dengan publik
- Pengurangan waktu respons penanganan pengaduan
- Peningkatan kepuasan pelanggan melalui tracking pengaduan real-time
- Efisiensi operasional dalam pengelolaan pengguna sistem

### 2.3. Gambaran Proses Bisnis

#### 2.3.1. Proses Bisnis Saat Ini

Proses bisnis yang ada saat ini mencakup:

1. **Manajemen Artikel/Konten**
   - Pembuatan dan pengelolaan artikel oleh admin
   - Publikasi artikel berdasarkan kategori
   - Pengkategorisasian konten
   - Tracking jumlah views artikel

2. **Manajemen Agenda**
   - Pembuatan dan pengelolaan agenda/event
   - Publikasi agenda untuk publik
   - Pembaruan status agenda

3. **Sistem Pengaduan**
   - Penerimaan pengaduan dari publik/user
   - Pemrosesan dan follow-up pengaduan
   - Tracking pengaduan dengan kode tracking unik
   - Pelaporan status pengaduan

4. **Manajemen Pengguna**
   - Registrasi pengguna baru
   - Pengelolaan role dan hak akses
   - Pembaruan profil pengguna
   - Penghapusan akun pengguna

---

## 3. Ruang Lingkup

Sistem ini mencakup pengelolaan antara **Admin** dan **User** dengan fokus pada interaksi dan data yang dikelola masing-masing role.

### 3.1. Yang Termasuk dalam Ruang Lingkup (In Scope)

| No | Fitur | Deskripsi | Aktor |
|----|-------|-----------|-------|
| 1 | Kelola Artikel | Admin dapat membuat, mengubah, menghapus, dan melihat artikel | Admin |
| 2 | Ekspor Artikel | Admin dapat mengekspor data artikel ke format Excel atau PDF | Admin |
| 3 | Kelola Kategori | Admin dapat membuat dan mengelola kategori artikel | Admin |
| 4 | Kelola Agenda | Admin dapat membuat, mengubah, menghapus, dan melihat agenda | Admin |
| 5 | Kelola Pengaduan | Admin dapat melihat, memproses, dan merespons pengaduan | Admin |
| 6 | Kelola User | Admin dapat menambah, mengubah, dan menghapus pengguna | Admin |
| 7 | Lihat Artikel | User dapat melihat daftar artikel yang dipublikasikan | User/Publik |
| 8 | Filter Artikel | User dapat memfilter artikel berdasarkan kategori | User/Publik |
| 9 | Cari Artikel | User dapat mencari artikel berdasarkan judul/konten | User/Publik |
| 10 | Lihat Agenda | User dapat melihat daftar agenda yang dipublikasikan | User/Publik |
| 11 | Ajukan Pengaduan | User dapat mengajukan pengaduan/keluhan | User |
| 12 | Lacak Pengaduan | User dapat melacak status pengaduan dengan kode tracking | User/Publik |
| 13 | Login | User dapat masuk ke sistem dengan kredensial | User/Admin |
| 14 | Logout | User dapat keluar dari sistem | User/Admin |
| 15 | Registrasi | User baru dapat mendaftar akun | User |
| 16 | Lupa Password | User dapat mereset password melalui email | User |

### 3.2. Yang Tidak Termasuk dalam Ruang Lingkup (Out of Scope)

- Integrasi dengan sistem keuangan atau akuntansi
- Manajemen inventory atau stok barang
- Modul pelaporan lanjutan atau business intelligence
- Integrasi dengan sistem payment gateway
- Mobile app (saat ini hanya web)
- Fitur social media integration
- Analisis data prediktif

---

## 4. Perspektif Sistem

### 4.1. Asumsi

- Pengguna memiliki koneksi internet yang stabil
- Pengguna memiliki pemahaman dasar penggunaan aplikasi web
- Tim IT memiliki sumber daya untuk maintenance dan support
- Server hosting memiliki kapasitas yang memadai
- Database backup dilakukan secara berkala

### 4.2. Pengecualian

Fitur-fitur yang dikecualikan dari proyek ini:
- Fitur pembayaran online
- Integrasi sistem pihak ketiga
- Notifikasi real-time via push notification
- Dukungan multi-bahasa (saat ini hanya Bahasa Indonesia)

### 4.3. Kendala

- **Kendala Teknis**: Ketergantungan pada infrastruktur server dan database
- **Kendala Sumber Daya**: Tim pengembang dan anggaran yang terbatas
- **Kendala Keamanan**: Implementasi keamanan sesuai standar industri
- **Kendala Waktu**: Jadwal pengembangan yang telah ditetapkan

---

## 5. Kebutuhan Bisnis

### 5.1. Kebutuhan Fungsional

#### A. Modul Autentikasi & Manajemen User

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 1.1 | Login | User dapat login dengan email dan password | Tinggi |
| 1.2 | Logout | User dapat logout dari sistem | Tinggi |
| 1.3 | Registrasi | User baru dapat mendaftar akun baru | Tinggi |
| 1.4 | Lupa Password | User dapat melakukan reset password | Tinggi |
| 1.5 | Manajemen Profil | User dapat melihat dan mengubah profil | Sedang |

#### B. Modul Manajemen Artikel (Admin)

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 2.1 | Lihat Daftar Artikel | Admin dapat melihat semua artikel dalam bentuk tabel | Tinggi |
| 2.2 | Buat Artikel | Admin dapat membuat artikel baru | Tinggi |
| 2.3 | Edit Artikel | Admin dapat mengubah data artikel | Tinggi |
| 2.4 | Hapus Artikel | Admin dapat menghapus artikel (soft delete) | Tinggi |
| 2.5 | Publikasi Artikel | Admin dapat mengatur status publikasi artikel | Tinggi |
| 2.6 | Kategori Artikel | Admin dapat mengelola kategori artikel | Sedang |
| 2.7 | Ekspor Artikel | Admin dapat mengekspor artikel ke Excel/PDF | Sedang |
| 2.8 | Restore Artikel | Admin dapat mengembalikan artikel yang dihapus | Rendah |

#### C. Modul Artikel (User/Publik)

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 3.1 | Lihat Daftar Artikel | User dapat melihat semua artikel yang dipublikasikan | Tinggi |
| 3.2 | Lihat Detail Artikel | User dapat melihat isi lengkap artikel | Tinggi |
| 3.3 | Filter Artikel | User dapat memfilter artikel berdasarkan kategori | Sedang |
| 3.4 | Cari Artikel | User dapat mencari artikel dengan keyword | Sedang |
| 3.5 | Tracking Views | Sistem mencatat jumlah views artikel | Rendah |

#### D. Modul Manajemen Agenda (Admin)

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 4.1 | Lihat Daftar Agenda | Admin dapat melihat semua agenda | Tinggi |
| 4.2 | Buat Agenda | Admin dapat membuat agenda baru | Tinggi |
| 4.3 | Edit Agenda | Admin dapat mengubah data agenda | Tinggi |
| 4.4 | Hapus Agenda | Admin dapat menghapus agenda (soft delete) | Tinggi |
| 4.5 | Publikasi Agenda | Admin dapat mengatur status publikasi agenda | Tinggi |
| 4.6 | Restore Agenda | Admin dapat mengembalikan agenda yang dihapus | Rendah |

#### E. Modul Agenda (User/Publik)

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 5.1 | Lihat Daftar Agenda | User dapat melihat semua agenda yang dipublikasikan | Tinggi |
| 5.2 | Lihat Detail Agenda | User dapat melihat detail lengkap agenda | Tinggi |
| 5.3 | Cari Agenda | User dapat mencari agenda dengan keyword | Sedang |

#### F. Modul Pengaduan

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 6.1 | Ajukan Pengaduan | User dapat mengajukan pengaduan baru | Tinggi |
| 6.2 | Kelola Pengaduan | Admin dapat melihat dan memproses pengaduan | Tinggi |
| 6.3 | Update Status | Admin dapat mengubah status pengaduan (menunggu/diproses/selesai) | Tinggi |
| 6.4 | Lacak Pengaduan | User dapat melacak status pengaduan dengan kode tracking | Tinggi |
| 6.5 | Catatan Tindak Lanjut | Admin dapat menambahkan catatan untuk follow-up | Sedang |
| 6.6 | Ekspor Pengaduan | Admin dapat mengekspor data pengaduan | Sedang |
| 6.7 | Generate Kode Tracking | Sistem otomatis generate kode unik untuk setiap pengaduan | Tinggi |

#### G. Modul Manajemen User (Admin)

| No | Fitur | Deskripsi | Prioritas |
|----|-------|-----------|-----------|
| 7.1 | Lihat Daftar User | Admin dapat melihat semua user dalam tabel | Tinggi |
| 7.2 | Tambah User | Admin dapat membuat user baru | Tinggi |
| 7.3 | Edit User | Admin dapat mengubah data user | Tinggi |
| 7.4 | Hapus User | Admin dapat menghapus user (soft delete) | Tinggi |
| 7.5 | Kelola Role | Admin dapat mengatur role user (admin/user) | Tinggi |
| 7.6 | Reset Password | Admin dapat mereset password user | Sedang |
| 7.7 | Restore User | Admin dapat mengembalikan user yang dihapus | Rendah |

### 5.2. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan | Detail |
|----------|-----------|--------|
| **Performa** | Response Time | Halaman harus load dalam waktu < 2 detik |
| | Concurrent Users | Sistem harus mendukung minimal 100 pengguna bersamaan |
| **Keamanan** | Enkripsi Password | Password harus dienkripsi menggunakan bcrypt atau sejenisnya |
| | SQL Injection | Implementasi parameterized queries untuk mencegah SQL injection |
| | CSRF Protection | Implementasi CSRF token untuk form submission |
| | Soft Delete | Data yang dihapus disimpan (tidak benar-benar dihapus) |
| **Skalabilitas** | Database | Struktur database harus scalable untuk pertumbuhan data |
| | Code Structure | Menggunakan MVC pattern untuk maintainability |
| **Ketersediaan** | Uptime | Sistem harus tersedia 99% sepanjang tahun |
| | Backup | Data backup dilakukan minimal 1x sehari |
| **Usability** | UI/UX | Interface yang user-friendly dan responsif |
| | Mobile Responsive | Layout harus responsive di berbagai ukuran layar |
| **Maintainability** | Code Quality | Kode harus mudah dipahami dan di-maintain |
| | Documentation | Dokumentasi teknis dan user manual tersedia |
| **Compliance** | Data Privacy | Mematuhi standar privasi data |
| | Audit Trail | Logging untuk aktivitas penting (create, update, delete) |

---

## 6. Dokumen Terkait

- Dokumentasi Technical Specification (TS)
- User Manual & Training Materials
- Database Design Document
- API Documentation
- Testing Plan & Test Cases
- Deployment Guide
- Maintenance Runbook

---

## 7. Persetujuan & Pengesahan

### 7.1. Persetujuan (Acknowledgement)

| No | Nama | Jabatan | Tanda Tangan | Tanggal |
|----|------|---------|-------------|---------|
| 1 | | Business Analyst | | |
| 2 | | Product Owner | | |
| 3 | | Stakeholder | | |

### 7.2. Pengesahan (Approval)

| No | Nama | Jabatan | Tanda Tangan | Tanggal |
|----|------|---------|-------------|---------|
| 1 | | Project Manager | | |
| 2 | | Director/Manager | | |
| 3 | | CTO/Technical Lead | | |

---

## Catatan

Dokumen ini merupakan hasil analisis terhadap kebutuhan bisnis PT. Kode Inkorporasi untuk pengembangan Sistem Manajemen Informasi & Pengaduan. Setiap fitur dirancang untuk meningkatkan efisiensi operasional, transparansi, dan keterlibatan masyarakat.

**Status**: Versi 1 - Dalam Proses Review  
**Last Updated**: 19 Januari 2026
