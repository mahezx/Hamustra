<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KategoriBukuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['guest'])->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'loginPost'])->name('loginPost');
});

Route::middleware(['auth'])->group(function () {
    // DASHBOARD ROUTES
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/home/profile/{id}', [HomeController::class, 'profile'])->name('profile');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    // USER GROUP
    Route::prefix('user')->group(function () {
        // ADMIN SECTION
        Route::get('/admin', [AdminController::class, 'index'])->name('user.admin')->middleware('userAccess:superadmin');
        Route::get('/admin/create', [AdminController::class, 'create'])->name('user.admin.create')->middleware('userAccess:superadmin');
        Route::post('/admin/create/store', [AdminController::class, 'store'])->name('user.admin.store')->middleware('userAccess:superadmin');
        Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('user.admin.edit')->middleware('userAccess:superadmin');
        Route::put('/admin/edit/update/{id}', [AdminController::class, 'update'])->name('user.admin.update')->middleware('userAccess:superadmin');
        Route::get('/admin/detail/{id}', [AdminController::class, 'show'])->name('user.admin.detail')->middleware('userAccess:superadmin');
        Route::put('/admin/change_status/{id}', [AdminController::class, 'change_status'])->name('user.admin.status')->middleware('userAccess:superadmin');
        Route::delete('/admin/delete/{id}', [AdminController::class, 'destroy'])->name('user.admin.delete')->middleware('userAccess:superadmin');

        //MEMBER SECTION
        Route::get('/member', [MemberController::class, 'index'])->name('user.member')->middleware('userAccess:superadmin,admin');
        Route::get('/export/member', [MemberController::class, 'exportMember'])->name('user.export_member')->middleware('userAccess:superadmin,admin');
        Route::get('/member/edit/{id}', [MemberController::class, 'edit'])->name('user.member.edit')->middleware('userAccess:superadmin,admin');
        Route::put('/member/edit/update/{id}', [MemberController::class, 'update'])->name('user.member.update')->middleware('userAccess:superadmin,admin');
        Route::get('/member/detail/{id}', [MemberController::class, 'show'])->name('user.member.detail')->middleware('userAccess:superadmin,admin');
        Route::post('/member/change_status/{id}', [MemberController::class, 'change_status'])->name('user.member.status')->middleware('userAccess:superadmin,admin');
        Route::delete('/member/delete/{id}', [MemberController::class, 'destroy'])->name('user.member.delete')->middleware('userAccess:superadmin,admin');
    });

    Route::prefix('data')->middleware('userAccess:admin')->group(function () {
        // KATEGORI BUKU SECTION
        Route::get('/kategori_buku', [KategoriBukuController::class, 'index'])->name('data.kategori_buku'); 
        Route::post('/kategori_buku/create/store', [KategoriBukuController::class, 'store'])->name('data.kategori_buku.store');
        Route::get('/kategori_buku/edit/{id}', [KategoriBukuController::class, 'edit'])->name('data.kategori_buku.edit');
        Route::put('/kategori_buku/edit/update/{id}', [KategoriBukuController::class, 'update'])->name('data.kategori_buku.update');
        Route::get('/kategori_buku/detail/{id}', [KategoriBukuController::class, 'show'])->name('data.kategori_buku.detail');
        Route::post('/kategori_buku/create/store', [KategoriBukuController::class, 'store'])->name('data.kategori_buku.store');
        Route::delete('/kategori_buku/delete/{id}', [KategoriBukuController::class, 'destroy'])->name('data.kategori_buku.delete');

        // BUKU SECTION
        Route::get('/buku', [BukuController::class, 'index'])->name('data.buku');
        Route::get('/buku/create', [BukuController::class, 'create'])->name('data.buku.create');
        Route::post('/buku/create/store', [BukuController::class, 'store'])->name('data.buku.store');
        Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('data.buku.edit');
        Route::put('/buku/edit/update/{id}', [BukuController::class, 'update'])->name('data.buku.update');
        Route::get('/buku/detail/{id}', [BukuController::class, 'show'])->name('data.buku.detail');
        Route::delete('/buku/delete/{id}', [BukuController::class, 'destroy'])->name('data.buku.delete');
        Route::get('/export/buku', [BukuController::class, 'exportBuku'])->name('data.buku.export_buku');
        Route::get('/download/template_import/buku', [BukuController::class, 'downloadTemplateImportBuku'])->name('data.buku.download_template_import_buku');
        Route::post('/import/buku', [BukuController::class, 'importBuku'])->name('data.buku.import_buku');
    });

    Route::prefix('transaksi')->middleware('userAccess:admin')->group(function () {
        // KATEGORI BUKU SECTION
        Route::get('/peminjaman', [PeminjamanController::class, 'index_peminjaman'])->name('transaksi.peminjaman'); 
        Route::get('/peminjaman/detail_approval/{id}', [PeminjamanController::class, 'detail_approval_peminjaman'])->name('transaksi.peminjaman.detail_approval'); 
        Route::put('/peminjaman/detail_approval/approval_request/{id}', [PeminjamanController::class, 'approval_request'])->name('transaksi.peminjaman.approval_request');
        Route::put('/peminjaman/detail_approval/approval_peminjaman/{id}', [PeminjamanController::class, 'approval_peminjaman'])->name('transaksi.peminjaman.approval_peminjaman');
        Route::get('/peminjaman/detail_penerimaan/{id}', [PeminjamanController::class, 'showPenerimaan'])->name('transaksi.peminjaman.detail_penerimaan');

        Route::get('/pengembalian', [PeminjamanController::class, 'index_pengembalian'])->name('transaksi.pengembalian'); 
        Route::get('/pengembalian/detail_approval/{id}', [PeminjamanController::class, 'detail_approval_pengembalian'])->name('transaksi.pengembalian.detail_approval'); 
        Route::put('/pengembalian/detail_telat/approval_pengembalian_telat/{id}', [PeminjamanController::class, 'approval_pengembalian_telat'])->name('transaksi.pengembalian.approval_pengembalian_telat');
        Route::put('/pengembalian/detail_approval/approval_pengembalian/{id}', [PeminjamanController::class, 'approval_pengembalian'])->name('transaksi.pengembalian.approval_pengembalian');
        Route::get('/pengembalian/detail_telat/{id}', [PeminjamanController::class, 'showTelat'])->name('transaksi.peminjaman.detail_telat'); 
    });

    Route::prefix('denda')->middleware('userAccess:admin')->group(function () {
        // KATEGORI BUKU SECTION
        Route::get('/', [DendaController::class, 'index'])->name('denda'); 
        Route::get('/detail_approval/{id}', [DendaController::class, 'show'])->name('denda.detail_approval'); 
        Route::put('/detail_approval/approval_denda/{id}', [DendaController::class, 'approval_denda'])->name('denda.detail_approval.approval_denda'); 
        Route::get('/export/data_denda/{year}', [DendaController::class, 'exportDenda'])->name('denda.export_data_denda.approval_denda'); 
    });

    Route::prefix('arsip')->middleware('userAccess:superadmin,admin')->group(function () {
        // KATEGORI BUKU SECTION
        Route::get('/peminjaman', [ArsipController::class, 'index_peminjaman'])->name('arsip.peminjaman'); 
        Route::get('/peminjaman/detail/{id}', [ArsipController::class, 'detail_peminjaman'])->name('arsip.peminjaman.detail'); 
        Route::get('/denda', [ArsipController::class, 'index_denda'])->name('arsip.denda'); 
        Route::get('/denda/detail/{id}', [ArsipController::class, 'detail_denda'])->name('arsip.denda.detail'); 
        Route::get('/export/peminjaman_arsip/{year}', [ArsipController::class, 'exportPeminjamanArsip'])->name('arsip.peminjaman_arsip.export');
        Route::get('/export/denda_arsip/{year}', [ArsipController::class, 'exportDendaArsip'])->name('arsip.denda_arsip.export');
        
    });

    
    // Route::get('/user/admin', [AdminController::class, 'index'])->name('admin');
    // ->middleware('userAccess:admin')
});