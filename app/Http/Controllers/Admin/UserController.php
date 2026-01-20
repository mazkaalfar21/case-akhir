<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * UserController
 * 
 * Controller untuk mengelola CRUD (Create, Read, Update, Delete) user
 * Juga menangani proses registrasi dan autentikasi (login)
 * Admin dapat membuat, mengedit, dan menghapus user
 */
class UserController extends Controller
{
    /**
     * index()
     * 
     * Menampilkan daftar semua user yang terdaftar
     * 
     * Alur:
     * 1. Ambil semua data user dari database
     * 2. Urutkan berdasarkan tanggal dibuat terbaru
     * 3. Kirim data ke view admin.users.index untuk ditampilkan dalam tabel
     * 
     * @return \Illuminate\View\View view dengan daftar semua user
     */
    public function index()
    {
        // Ambil semua user, urutkan berdasarkan tanggal dibuat terbaru
        $users = User::orderBy('created_at', 'desc')->get();

        // Kirim data user ke view untuk ditampilkan
        return view('admin.users.index', compact('users'));
    }

    /**
     * register()
     * 
     * Proses registrasi user baru dari halaman publik (frontend)
     * 
     * Alur:
     * 1. Validasi input dari form (nama, email, password)
     * 2. Password harus dikonfirmasi (password_confirmation)
     * 3. Email harus unik (belum terdaftar di database)
     * 4. Buat record user baru dengan role default = 'user'
     * 5. Redirect ke halaman login dengan pesan sukses
     * 
     * Fungsi: Digunakan untuk pendaftaran user publik (bukan admin)
     * 
     * @param Request $request data dari form signup (nama, email, password, password_confirmation)
     * @return \Illuminate\Http\RedirectResponse redirect ke login dengan pesan sukses
     */
    public function register(Request $request)
    {
        // Validasi input dari form signup
        $request->validate([
            'nama' => 'required|max:255',                                   // Nama harus diisi, maksimal 255 karakter
            'email' => 'required|email|unique:users,email',               // Email harus diisi, format email, dan belum terdaftar
            'password' => 'required|min:6|confirmed',                     // Password harus diisi, minimal 6 karakter, harus sama dengan password_confirmation
        ]);

        // Buat record user baru di database
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),                 // Hash password untuk keamanan
            'role' => 'user',                                             // Role default = user
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * create()
     * 
     * Menampilkan form untuk membuat user baru (oleh admin)
     * 
     * Alur:
     * 1. Load view form kosong (admin.users.create)
     * 2. Admin mengisi form dan submit
     * 
     * @return \Illuminate\View\View view form buat user
     */
    public function create()
    {
        // Tampilkan form kosong untuk input user baru
        return view('admin.users.create');
    }

    /**
     * store()
     * 
     * Menyimpan data user baru ke database (oleh admin)
     * 
     * Alur:
     * 1. Validasi input dari form (nama, email, password, role)
     * 2. Password harus dikonfirmasi (password_confirmation)
     * 3. Email harus unik (belum terdaftar)
     * 4. Role harus salah satu dari: admin, petugas, user
     * 5. Buat record user baru di database
     * 6. Redirect ke halaman daftar user dengan pesan sukses
     * 
     * Fungsi: Digunakan admin untuk membuat user baru dengan role yang bisa dipilih
     * 
     * @param Request $request data dari form (nama, email, password, password_confirmation, role)
     * @return \Illuminate\Http\RedirectResponse redirect ke index dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'nama' => 'required|max:255',                                   // Nama harus diisi, maksimal 255 karakter
            'email' => 'required|email|unique:users,email',               // Email harus diisi, format email, dan belum terdaftar
            'password' => 'required|min:6|confirmed',                     // Password harus diisi, minimal 6 karakter, harus sama dengan password_confirmation
            'role' => 'required|in:admin,petugas,user'                    // Role harus dipilih dan harus salah satu dari 3 pilihan
        ]);

        // Buat record user baru di database
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),                 // Hash password untuk keamanan
            'role' => $request->role,                                     // Role sesuai pilihan admin
        ]);

        // Redirect ke daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dibuat!');
    }

    /**
     * show()
     * 
     * Menampilkan detail user yang dipilih beserta statistik
     * 
     * Alur:
     * 1. Ambil 1 user berdasarkan ID (auto inject oleh Laravel)
     * 2. Hitung jumlah artikel, agenda, dan pengaduan yang dibuat user
     * 3. Kirim data user dan statistik ke view untuk ditampilkan
     * 
     * @param User $user object user yang dipilih (parameter binding)
     * @return \Illuminate\View\View view detail user dengan statistik
     */
    public function show($id)
    {
        // cari berdasarkan primaryKey yang benar
        $user = User::where('user_id', $id)->first();

        if (!$user) {
            abort(404, 'User tidak ditemukan');
        }

        return view('admin.users.show', compact('user'));
    }


    /**
     * edit()
     * 
     * Menampilkan form untuk mengedit user yang dipilih
     * 
     * Alur:
     * 1. Ambil 1 user berdasarkan ID (auto inject oleh Laravel)
     * 2. Load form edit dengan data user yang sudah terisi
     * 3. Admin ubah data dan submit
     * 
     * @param User $user object user yang akan diedit (parameter binding)
     * @return \Illuminate\View\View view form edit user
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $user->user_id . ',user_id',
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required|in:admin,petugas,user'
        ]);

        $updateData = [
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui!');
    }


    /**
     * destroy()
     * 
     * Menghapus user dari database
     * 
     * Alur:
     * 1. Ambil 1 user berdasarkan ID (auto inject oleh Laravel)
     * 2. Cek apakah user yang akan dihapus adalah user yang sedang login
     * 3. Jika ya, tolak penghapusan (jangan sampai user menghapus dirinya sendiri)
     * 4. Jika tidak, hapus record user dari database
     * 5. Redirect ke halaman daftar user dengan pesan sukses atau error
     * 
     * @param User $user object user yang akan dihapus (parameter binding)
     * @return \Illuminate\Http\RedirectResponse redirect ke index dengan pesan sukses atau error
     */
    public function destroy(User $user)
    {
        // Cek apakah user yang akan dihapus adalah user yang sedang login
        if ($user->user_id === Auth::id()) {
            // Jika iya, tolak penghapusan dengan pesan error
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        // Hapus record user dari database
        $user->delete();

        // Redirect ke daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus!');
    }

    /**
     * authentication()
     * 
     * Proses login user (autentikasi)
     * 
     * Alur:
     * 1. Validasi input dari form login (email dan password)
     * 2. Coba autentikasi dengan Laravel Auth::attempt()
     * 3. Jika sukses: regenerate session untuk keamanan, redirect ke dashboard
     * 4. Jika gagal: kembali ke form login dengan pesan error
     * 
     * Fungsi: Digunakan untuk proses login dari halaman login
     * 
     * @param Request $request data login dari form (email, password)
     * @return \Illuminate\Http\RedirectResponse redirect ke dashboard jika sukses, atau kembali ke login jika gagal
     */
    public function authentication(Request $request)
    {
        // Validasi input dari form login
        $credentials = $request->validate([
            'email' => 'required|email',        // Email harus diisi dan format email
            'password' => 'required',           // Password harus diisi
        ]);

        // Coba autentikasi dengan credentials yang dikirim
        if (Auth::attempt($credentials)) {
            // Jika berhasil login:
            // 1. Regenerate session untuk keamanan (cegah session fixation attack)
            $request->session()->regenerate();

            // 2. Redirect ke dashboard dengan pesan sukses
            return redirect()->intended('/admin/dashboard')
                ->with('success', 'Login berhasil!');
        }

        // Jika login gagal:
        // 1. Kembali ke form login dengan pesan error
        // 2. Retain email yang diinput (withInput) untuk kemudahan user
        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }


    public function trash()
    {
        $user = user::onlyTrashed()->get();
        return view('admin.users.trash', compact('user'));
    }

    // Restore user dari trash
    public function restore($id)
    {
        $user = user::onlyTrashed()->find($id);
        if ($user) {
            $user->restore();
            return redirect()->route('admin.users.index')->with('success', 'Data user berhasil dikembalikan!');
        }

        return redirect()->route('admin.users.index')->with('error', 'user tidak ditemukan.');
    }

    // Hapus user secara permanen
    public function deletePermanent($id)
    {
        $user = user::onlyTrashed()->find($id);
        if ($user) {
            $user->forceDelete();
            return redirect()->back()->with('success', 'Data user berhasil dihapus permanen!');
        }

        return redirect()->back()->with('error', 'user tidak ditemukan.');
    }
}
