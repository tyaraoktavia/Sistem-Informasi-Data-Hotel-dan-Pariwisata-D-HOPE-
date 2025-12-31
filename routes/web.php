<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\PariwisataController as AdminPariwisataController;
use App\Http\Controllers\Frontend\HotelFrontendController;
use App\Http\Controllers\Frontend\WisataFrontendController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\BeritaFrontendController;
use App\Models\BeritaStatistik;
use App\Http\Controllers\Admin\DataIndikatorController;
use Illuminate\Support\Facades\Route;

// ================= FRONTEND ROUTES =================

// Halaman Berita Detail (Arsip Lengkap)
Route::get('/berita-detail', [BeritaFrontendController::class, 'index'])
    ->name('frontend.berita.index');

// Halaman Hotel
Route::get('/hotel', [HotelFrontendController::class, 'index'])
    ->name('frontend.hotel.index');

Route::get('/hotel/{slug}', [HotelFrontendController::class, 'show'])
    ->name('frontend.hotel.show');

Route::post('/hotel/{slug}/review', [ReviewController::class, 'storeHotel'])
    ->name('frontend.hotel.review.store');


// Daftar wisata
Route::get('/wisata', [WisataFrontendController::class, 'index'])
    ->name('frontend.wisata.index');

// Detail wisata
Route::get('/wisata/{slug}', [WisataFrontendController::class, 'show'])
    ->name('frontend.wisata.show');

Route::post('/wisata/{slug}/review', [ReviewController::class, 'storeWisata'])
    ->name('frontend.wisata.review.store');


// Halaman Hubungi Kami
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

// Route untuk AJAX Filter Berita di Homepage
Route::get('/berita/filter', [BeritaFrontendController::class, 'filter'])
    ->name('frontend.berita.filter');

// Route untuk AJAX Chart Data Indikator
Route::get('/indikator/chart-data', [\App\Http\Controllers\Frontend\DataIndikatorFrontendController::class, 'getChartData'])
    ->name('frontend.indikator.chart-data');

// Route untuk Export Excel Data Indikator
Route::get('/indikator/export-excel', [\App\Http\Controllers\Frontend\DataIndikatorFrontendController::class, 'exportExcel'])
    ->name('frontend.indikator.export-excel');

use App\Models\DataIndikator;

// Redirect root to login or dashboard, or show Home with Berita
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }

    // Ambil 3 berita terbaru untuk ditampilkan di Homepage
    $latestBeritas = BeritaStatistik::latest()->take(3)->get();

    // Helper untuk cari data terbaru per jenis
    $getLatest = function ($jenis) {
        return DataIndikator::where('jenis', $jenis)
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->first();
    };

    $indikatorData = [
        'tpk' => $getLatest('TPK'),
        'rlm' => $getLatest('RLM'),
        'wisnus_asal' => $getLatest('Wisnus Asal'),
        'wisnus_tujuan' => $getLatest('Wisnus Tujuan'),
    ];

    return view('frontend.home', compact('latestBeritas', 'indikatorData'));
})->name('home');


// ================= ADMIN ROUTES (Protected) =================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard - Semua role bisa akses
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management & Berita Statistik - HANYA SUPER ADMIN
    Route::middleware(['super_admin'])->group(function () {
        Route::resource('users', UserController::class);

        // Route Berita Statistik dipindahkan ke sini
        Route::resource('berita', \App\Http\Controllers\Admin\BeritaStatistikController::class);

        // Data Indikator Statistik
        Route::resource('data-indikator', DataIndikatorController::class)->except(['show']);
    });

    // Profile Management - Semua role
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [UserController::class, 'updatePassword'])->name('password.update');

    // Hotel Management
    Route::middleware(['hotel_admin'])->group(function () {
        Route::resource('hotels', AdminHotelController::class);
        Route::post('hotels/{hotel}/images', [AdminHotelController::class, 'uploadImages'])->name('hotels.images.upload');
        Route::delete('hotels/{hotel}/images/{image}', [AdminHotelController::class, 'deleteImage'])->name('hotels.images.delete');
        Route::post('hotels/{hotel}/primary-image', [AdminHotelController::class, 'setPrimaryImage'])->name('hotels.images.set-primary');
        Route::post('hotels/{hotel}/general-facilities/store', [AdminHotelController::class, 'storeGeneralFacility'])
            ->name('hotels.general-facilities.store');
        Route::post('hotels/{hotel}/room-facilities/store', [AdminHotelController::class, 'storeRoomFacility'])
            ->name('hotels.room-facilities.store');
        // Delete routes for hotel sub-resources
        Route::delete('hotels/{hotel}/room-types/{roomType}', [AdminHotelController::class, 'deleteRoomType'])->name('hotels.room-types.delete');
        Route::delete('hotels/{hotel}/general-facilities/{facility}', [AdminHotelController::class, 'deleteGeneralFacility'])->name('hotels.general-facilities.delete');
        Route::delete('hotels/{hotel}/room-facilities/{facility}', [AdminHotelController::class, 'deleteRoomFacility'])->name('hotels.room-facilities.delete');
        Route::post('hotels/{hotel}/room-types/store', [AdminHotelController::class, 'storeRoomType'])
            ->name('hotels.room-types.store');
    });

    // Pariwisata Management
    Route::middleware(['pariwisata_admin'])->group(function () {
        Route::resource('pariwisata', AdminPariwisataController::class)
            ->parameters(['pariwisata' => 'pariwisata']);

        Route::post('pariwisata/{pariwisata}/images', [AdminPariwisataController::class, 'uploadImages'])->name('pariwisata.images.upload');
        Route::delete('pariwisata/{pariwisata}/images/{image}', [AdminPariwisataController::class, 'deleteImage'])->name('pariwisata.images.delete');
        Route::post('pariwisata/{pariwisata}/primary-image', [AdminPariwisataController::class, 'setPrimaryImage'])->name('pariwisata.images.set-primary');
        Route::post('pariwisata/{pariwisata}/facilities', [AdminPariwisataController::class, 'storeFacility'])->name('pariwisata.facilities.store');
        Route::delete('pariwisata/{pariwisata}/facilities/{facility}', [AdminPariwisataController::class, 'deleteFacility'])->name('pariwisata.facilities.delete');
    });
});

require __DIR__ . '/auth.php';
