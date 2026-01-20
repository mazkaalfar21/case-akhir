<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\Petugas\PengaduanController as PetugasPengaduanController;
use App\Http\Controllers\Petugas\AgendaController as PetugasAgendaController;

/*
|--------------------------------------------------------------------------
| Public Routes (bisa diakses tanpa login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/signup', fn() => view('auth.signup'))->name('signup');
Route::post('/signup', [UserController::class, 'register'])->name('signup.register');
Route::post('/auth', [UserController::class, 'authentication'])->name('auth');

// Artikel publik
Route::get('/artikel', [HomeController::class, 'artikel'])->name('artikel');
Route::get('/artikel/{id}', [HomeController::class, 'showArtikel'])->name('artikel.show');
Route::get('/kategori/{slug}', [HomeController::class, 'artikelByKategori'])->name('artikel.kategori');

// Agenda publik
Route::get('/agenda', [HomeController::class, 'agenda'])->name('agenda');
Route::get('/agenda/{id}', [HomeController::class, 'showAgenda'])->name('agenda.show');

// Lacak pengaduan publik
Route::get('/lacak-pengaduan', [HomeController::class, 'lacakPengaduan'])->name('pengaduan.lacak');
Route::post('/lacak-pengaduan', [HomeController::class, 'prosesLacakPengaduan'])->name('pengaduan.proses-lacak');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Pengaduan user (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/pengaduan', [HomeController::class, 'pengaduan'])->name('pengaduan');
    Route::post('/pengaduan', [HomeController::class, 'storePengaduan'])->name('pengaduan.store');

    // Halaman terima kasih setelah submit
    Route::get('/pengaduan/sukses/{kode_tracking}', [HomeController::class, 'terimakasihPengaduan'])
        ->name('pengaduan.sukses');

    // // Form lacak (untuk user login)
    // Route::get('/pengaduan/lacak', [HomeController::class, 'lacakPengaduan'])
    //     ->name('pengaduan.lacak');

    // Route::post('/pengaduan/lacak', [HomeController::class, 'prosesLacakPengaduan'])
    //     ->name('pengaduan.prosesLacak');

    // // Detail tracking
    // Route::get('/pengaduan/{kode_tracking}', [HomeController::class, 'detailPengaduan'])
    //     ->where('kode_tracking', '[A-Za-z0-9\-]+')
    //     ->name('pengaduan.detail');
});


/*
|--------------------------------------------------------------------------
| Detail pengaduan publik (tidak perlu login)
|--------------------------------------------------------------------------
*/
// Route::get('/pengaduan/sukses/{kode_tracking}', [HomeController::class, 'terimakasihPengaduan'])
//     ->name('pengaduan.sukses');

// Route::get('/pengaduan/{kode_tracking}', [HomeController::class, 'detailPengaduan'])
//     ->where('kode_tracking', '[A-Za-z0-9\-]+')
//     ->name('pengaduan.detail');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    // Artikel
    Route::prefix('artikel')->name('artikel.')->group(function () {
        Route::get('/', [ArtikelController::class, 'index'])->name('index');
        Route::get('/export', [ArtikelController::class, 'export'])->name('export');
        Route::get('/export-pdf', [ArtikelController::class, 'exportPdf'])->name('export_pdf');
        Route::get('/trash', [ArtikelController::class, 'trash'])->name('trash');
        Route::get('/create', [ArtikelController::class, 'create'])->name('create');
        Route::get('/{artikel}/edit', [ArtikelController::class, 'edit'])->name('edit');
        Route::get('/{artikel}', [ArtikelController::class, 'show'])->name('show');
        Route::put('/{artikel}', [ArtikelController::class, 'update'])->name('update');
        Route::delete('/{artikel}', [ArtikelController::class, 'destroy'])->name('destroy');
        Route::post('/store', [ArtikelController::class, 'store'])->name('store');
        Route::patch('/restore/{id}', [ArtikelController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ArtikelController::class, 'deletePermanent'])->name('delete_permanent');

    });


    // Agenda
    Route::prefix('agenda')->name('agenda.')->group(function () {
        Route::get('/export', [AgendaController::class, 'export'])->name('export');
        Route::get('/trash', [AgendaController::class, 'trash'])->name('trash');
        Route::get('/', [AgendaController::class, 'index'])->name('index');
        Route::get('/create', [AgendaController::class, 'create'])->name('create');
        Route::get('/{agenda}/edit', [AgendaController::class, 'edit'])->name('edit');
        Route::get('/{agenda}', [AgendaController::class, 'show'])->name('show');
        Route::put('/{agenda}', [AgendaController::class, 'update'])->name('update');
        Route::delete('/{agenda}', [AgendaController::class, 'destroy'])->name('destroy');
        Route::post('/store', [AgendaController::class, 'store'])->name('store');
        Route::patch('/restore/{id}', [AgendaController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [AgendaController::class, 'deletePermanent'])->name('delete_permanent');
    });

    // Pengaduan admin
    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/export', [PengaduanController::class, 'export'])->name('export');
        Route::get('/trash', [pengaduanController::class, 'trash'])->name('trash');
        Route::get('/', [PengaduanController::class, 'index'])->name('index');
        Route::get('/create', [PengaduanController::class, 'create'])->name('create');
        Route::get('/{pengaduan}/edit', [PengaduanController::class, 'edit'])->name('edit');
        Route::get('/{pengaduan}', [PengaduanController::class, 'show'])->name('show');
        Route::put('/{pengaduan}', [PengaduanController::class, 'update'])->name('update');
        Route::delete('/{pengaduan}', [PengaduanController::class, 'destroy'])->name('destroy');
        Route::post('/store', [PengaduanController::class, 'store'])->name('store');
        Route::patch('/restore/{id}', [pengaduanController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PengaduanController::class, 'deletePermanent'])->name('delete_permanent');
    });

    // Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });
});


/*
|--------------------------------------------------------------------------
| Petugas Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengaduan petugas
    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/', [PetugasPengaduanController::class, 'index'])->name('index');
        Route::get('/create', [PetugasPengaduanController::class, 'create'])->name('create');
        Route::post('/store', [PetugasPengaduanController::class, 'store'])->name('store');
        Route::get('/{pengaduan}', [PetugasPengaduanController::class, 'show'])->name('show');
        Route::get('/{pengaduan}/edit', [PetugasPengaduanController::class, 'edit'])->name('edit');
        Route::put('/{pengaduan}', [PetugasPengaduanController::class, 'update'])->name('update');
        Route::delete('/{pengaduan}', [PetugasPengaduanController::class, 'destroy'])->name('destroy');
    });

    // Agenda petugas
    Route::prefix('agenda')->name('agenda.')->group(function () {
        Route::get('/', [PetugasAgendaController::class, 'index'])->name('index');
        Route::get('/create', [PetugasAgendaController::class, 'create'])->name('create');
        Route::post('/store', [PetugasAgendaController::class, 'store'])->name('store');
        Route::get('/{agenda}', [PetugasAgendaController::class, 'show'])->name('show');
        Route::get('/{agenda}/edit', [PetugasAgendaController::class, 'edit'])->name('edit');
        Route::put('/{agenda}', [PetugasAgendaController::class, 'update'])->name('update');
        Route::delete('/{agenda}', [PetugasAgendaController::class, 'destroy'])->name('destroy');
    });
});
