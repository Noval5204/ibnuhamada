<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    AuthController,
    BeritaController,
    FotoVideoController,
    PengumumanController,
    LayananController,
    ArsipanLKSController,
    AdministrasiController,
    PembayaranSPPController,
    AbsensiController,
    PengaturanController,
    AIIslamicController,
    PesertaDidikController,
    ProfileController
};

/*
|--------------------------------------------------------------------------
| AUTH & LANDING
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| SOCIAL LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/auth/{provider}', [AuthController::class, 'redirectToProvider'])
    ->whereIn('provider', ['google', 'apple']);

Route::get('/auth/{provider}/callback', [AuthController::class, 'handleProviderCallback'])
    ->whereIn('provider', ['google', 'apple']);

/*
|--------------------------------------------------------------------------
| PUBLIC & AUTH MIXED MODULES
|--------------------------------------------------------------------------
*/

// BERITA
Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [BeritaController::class, 'index'])->name('index');
    Route::get('/show/{id}', [BeritaController::class, 'show'])->name('show');
    Route::middleware('auth')->group(function () {
        Route::get('/create', [BeritaController::class, 'create'])->name('create');
        Route::post('/store', [BeritaController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BeritaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [BeritaController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [BeritaController::class, 'destroy'])->name('destroy');
    });
});

// ARSIPAN
Route::prefix('arsipan')->name('arsipan.')->group(function () {
    Route::get('/', [ArsipanLKSController::class, 'index'])->name('index');
    Route::get('/kelas-a', [ArsipanLKSController::class, 'kelasA'])->name('kelasA');
    Route::get('/kelas-b', [ArsipanLKSController::class, 'kelasB'])->name('kelasB');
    Route::middleware('auth')->group(function () {
        Route::get('/create', [ArsipanLKSController::class, 'create'])->name('create');
        Route::post('/store', [ArsipanLKSController::class, 'store'])->name('store');
        Route::delete('/{id}', [ArsipanLKSController::class, 'destroy'])->name('destroy');
    });
});

// FOTO VIDEO, PENGUMUMAN, LAYANAN, AI ISLAMIC
Route::prefix('foto-video')->name('foto-video.')->group(function () {
    Route::get('/', [FotoVideoController::class, 'index'])->name('index');
    Route::middleware('auth')->group(function () {
        Route::get('/create', [FotoVideoController::class, 'create'])->name('create');
        Route::post('/', [FotoVideoController::class, 'store'])->name('store');
        Route::delete('/{id}', [FotoVideoController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('pengumuman')->name('pengumuman.')->group(function () {
    Route::get('/', [PengumumanController::class, 'index'])->name('index');
    Route::middleware('auth')->group(function () {
        Route::get('/create', [PengumumanController::class, 'create'])->name('create');
        Route::post('/store', [PengumumanController::class, 'store'])->name('store');
        Route::delete('/{id}', [PengumumanController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('layanan')->name('layanan.')->group(function () {

    Route::get('/', [LayananController::class, 'index'])->name('index');

    Route::middleware('auth')->group(function () {

        Route::get('/create', [LayananController::class, 'create'])->name('create');
        Route::post('/store', [LayananController::class, 'store'])->name('store');
        Route::delete('/{id}', [LayananController::class, 'destroy'])->name('destroy');
    });
});

Route::get('/ai-islamic', [AIIslamicController::class, 'index'])->name('ai.index');
Route::post('/ai-islamic/chat', [AIIslamicController::class, 'chat'])->name('ai.chat');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::prefix('administrasi')->name('administrasi.')->group(function () {
        Route::get('/', [AdministrasiController::class, 'index'])->name('index');
        Route::get('/create', [AdministrasiController::class, 'create'])->name('create');
        Route::post('/store', [AdministrasiController::class, 'store'])->name('store');
        Route::get('/pendaftaran', [AdministrasiController::class, 'pendaftaran'])->name('pendaftaran');
        Route::post('/pendaftaran', [AdministrasiController::class, 'storePendaftaran'])->name('pendaftaran.store');
        Route::delete('/pendaftaran/{id}', [AdministrasiController::class, 'destroyPendaftaran'])->name('pendaftaran.destroy');
        Route::get('/peserta-didik', [AdministrasiController::class, 'pesertaDidik'])->name('peserta-didik');

        // Sub-route SPP
        Route::prefix('spp')->name('spp.')->group(function () {
            Route::get('/', [PembayaranSPPController::class, 'index'])->name('index');
            Route::get('/create', [PembayaranSPPController::class, 'create'])->name('create');
            Route::post('/store', [PembayaranSPPController::class, 'store'])->name('store');
        });
    });

    Route::prefix('peserta-didik')->name('peserta-didik.')->group(function () {
        Route::get('/', [PesertaDidikController::class, 'index'])->name('index');
        Route::get('/create', [PesertaDidikController::class, 'create'])->name('create');
        Route::post('/store', [PesertaDidikController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PesertaDidikController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PesertaDidikController::class, 'update'])->name('update');
        Route::delete('/{id}', [PesertaDidikController::class, 'destroy'])->name('destroy');
    });

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi/export/{kelas}', [AbsensiController::class, 'export'])->name('absensi.export');

    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');
        Route::get('/password', [PengaturanController::class, 'password'])->name('password');
        Route::get('/tema', [PengaturanController::class, 'tema'])->name('tema');
    });

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
