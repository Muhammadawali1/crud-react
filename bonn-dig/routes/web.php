<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BonBarangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotifikasiController;

/*
|--------------------------------------------------------------------------
| Default Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTH (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user.active'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MAIN DASHBOARD REDIRECT
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'atasan') {
            return redirect()->route('atasan.dashboard');
        } elseif ($user->role === 'pegawai') {
            return redirect()->route('pegawai.dashboard');
        } elseif ($user->role === 'gudang') {
            return redirect()->route('gudang.dashboard');
        }

        return redirect()->route('pegawai.dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PEGAWAI AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:pegawai'])->prefix('pegawai')->name('pegawai.')->group(function () {

        Route::get('/dashboard', function () {
            return view('pegawai.dashboard');
        })->name('dashboard');

        // BARANG
        Route::get('/barang', [BarangController::class, 'pegawaiIndex'])
            ->name('barang.index');

          // placeholder
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

        // BON BARANG
        Route::get('/bon', [BonBarangController::class, 'pegawaiIndex'])
            ->name('bon.index');
        Route::get('/bon/create', [BonBarangController::class, 'create'])
            ->name('bon.create');
        Route::post('/bon', [BonBarangController::class, 'store'])
            ->name('bon.store');
        Route::get('/bon/{id}', [BonBarangController::class, 'pegawaiShow'])
            ->middleware('divisi')
            ->name('bon.show');
    });

    /*
    |--------------------------------------------------------------------------
    | ATASAN AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:atasan'])->prefix('atasan')->name('atasan.')->group(function () {

        Route::get('/dashboard', function () {
            return view('atasan.dashboard');
        })->name('dashboard');

        // BARANG
        Route::get('/barang', [BarangController::class, 'atasanIndex'])
            ->name('barang.index');

  // placeholder
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

        // BON BARANG ATASAN
        Route::get('/bon-saya', [BonBarangController::class, 'atasanMyBonIndex'])
            ->name('bon.my');
        Route::get('/bon-saya/create', [BonBarangController::class, 'atasanMyBonCreate'])
            ->name('bon.my.create');
        Route::post('/bon-saya', [BonBarangController::class, 'atasanMyBonStore'])
            ->name('bon.my.store');
        Route::get('/bon-saya/{id}', [BonBarangController::class, 'atasanMyBonShow'])
            ->middleware('divisi')
            ->name('bon.my.show');
        Route::get('/bon-saya/{id}/edit', [BonBarangController::class, 'atasanMyBonEdit'])
            ->middleware('divisi')
            ->name('bon.my.edit');

        // BON BARANG APPROVAL
        Route::get('/bon', [BonBarangController::class, 'atasanIndex'])
            ->name('bon.index');
        Route::get('/bon/{id}', [BonBarangController::class, 'atasanShow'])
            ->middleware('divisi')
            ->name('bon.show');
        Route::post('/bon/{id}/add-item', [BonBarangController::class, 'atasanAddItem'])
            ->middleware('divisi')
            ->name('bon.add-item');
        Route::post('/bon-item/{detailId}/delete', [BonBarangController::class, 'atasanRemoveItem'])
            ->middleware('divisi')
            ->name('bon.remove-item');
        Route::post('/bon/{id}/approve', [BonBarangController::class, 'atasanApprove'])
            ->middleware('divisi')
            ->name('bon.approve');
        Route::post('/bon/{id}/reject', [BonBarangController::class, 'atasanReject'])
            ->middleware('divisi')
            ->name('bon.reject');
    });

    /*
    |--------------------------------------------------------------------------
    | GUDANG AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:gudang'])->prefix('gudang')->name('gudang.')->group(function () {

        Route::get('/dashboard', function () {
            return view('gudang.dashboard');
        })->name('dashboard');

        // BARANG
        Route::get('/barang', [BarangController::class, 'gudangIndex'])
            ->name('barang.index');
        Route::get('/barang/create', [BarangController::class, 'create'])
            ->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])
            ->name('barang.store');
        Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])
            ->name('barang.edit');
        Route::put('/barang/{id}', [BarangController::class, 'update'])
            ->name('barang.update');
        Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
            ->name('barang.destroy');

        // PROFIL USER
        Route::get('/components/profile', [ProfileController::class, 'index'])->name('profile');

        // BON BARANG
        Route::get('/bon', [BonBarangController::class, 'gudangIndex'])
            ->name('bon.index');
        Route::get('/bon/{id}', [BonBarangController::class, 'gudangShow'])
            ->name('bon.show');
        Route::get('/bon-history', [BonBarangController::class, 'gudangHistory'])
            ->name('bon.history');
        Route::post('/bon/{id}/approve', [BonBarangController::class, 'gudangApprove'])
            ->name('bon.approve');
        Route::post('/bon/{id}/reject', [BonBarangController::class, 'gudangReject'])
            ->name('bon.reject');
    });

    /*
    |--------------------------------------------------------------------------
    | LEGACY DASHBOARD ROUTES
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard/pegawai', fn () => redirect()->route('pegawai.dashboard'))
        ->name('dashboard.pegawai');

    Route::get('/dashboard/atasan', fn () => redirect()->route('atasan.dashboard'))
        ->name('dashboard.atasan');

    Route::get('/dashboard/gudang', fn () => redirect()->route('gudang.dashboard'))
        ->name('dashboard.gudang');

    /*
    |--------------------------------------------------------------------------
    | GENERAL
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/settings', fn () => 'Settings page - coming soon')->name('settings');
    
    // NOTIFIKASI
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/unread-count', [NotifikasiController::class, 'unreadCount'])->name('notifikasi.unread-count');
    Route::get('/notifikasi/recent', [NotifikasiController::class, 'recent'])->name('notifikasi.recent');
    Route::post('/notifikasi/{id}/mark-read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.mark-read');
    Route::post('/notifikasi/mark-all-read', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.mark-all-read');
});
