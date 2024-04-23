<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login-api', [ApiController::class, 'loginApi']);
Route::post('/register-api', [ApiController::class, 'registerApi']);


// AUTH API
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/auth-token-api', [ApiController::class, 'checkTokenValidity']);
    Route::post('/logout-api', [ApiController::class, 'logout']);

    // BUKU SECTION
    Route::get('/get-buku', [ApiController::class, 'getBuku']);

    // peminjaman section
    Route::get('/get-peminjaman', [ApiController::class, 'getPeminjaman']);
    Route::post('/store/peminjaman_buku', [ApiController::class, 'storePeminjaman']);
    Route::put('/cancel/peminjaman_buku/{id}', [ApiController::class, 'cancelPeminjaman']);
    Route::put('/update/peminjaman_buku/{id}', [ApiController::class, 'updatePeminjaman']);

    // koleksi buku section
    Route::get('/check/buku/koleksi_pribadi/{id}', [ApiController::class, 'checkKoleksiPribadi']);
    Route::post('/add/koleksi_pribadi', [ApiController::class, 'tambahKoleksiPribadi']);
    Route::delete('/delete/koleksi_pribadi/{id}', [ApiController::class, 'hapusKoleksiPribadi']);

    Route::get('/ulasan_buku/{id}', [ApiController::class, 'getUlasanBuku']);
    Route::post('store/ulasan_buku', [ApiController::class, 'storeUlasanBuku']);
    Route::put('update/ulasan_buku/{id}', [ApiController::class, 'updateUlasanBuku']);
    
    Route::get('/get-koleksi_pribadi', [ApiController::class, 'getKoleksiPribadi']);
    Route::get('/get-denda', [ApiController::class, 'getDenda']);
    Route::get('/get-profile', [ApiController::class, 'getProfile']);


});

// INI ROUTE BUAT TESTING ASLI!
Route::get('/get-buku-testing', [ApiController::class, 'getBukuTesting']);
Route::get('/get-recent-peminjaman-testing/{id}', [ApiController::class, 'getRecentPeminjamanTesting']);