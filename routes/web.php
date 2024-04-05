<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\auth\LoginController;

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
        Route::get('/member', [MemberController::class, 'index'])->name('user.member')->middleware('userAccess:superadmin,member');
        Route::get('/member/edit/{id}', [MemberController::class, 'edit'])->name('user.member.edit')->middleware('userAccess:superadmin,member');
        Route::put('/member/edit/update/{id}', [MemberController::class, 'update'])->name('user.member.update')->middleware('userAccess:superadmin,member');
        Route::get('/member/detail/{id}', [MemberController::class, 'show'])->name('user.member.detail')->middleware('userAccess:superadmin,member');
        Route::put('/member/change_status/{id}', [MemberController::class, 'change_status'])->name('user.member.status')->middleware('userAccess:superadmin,member');
        Route::delete('/member/delete/{id}', [MemberController::class, 'destroy'])->name('user.member.delete')->middleware('userAccess:superadmin,member');
    });
    // Route::get('/user/admin', [AdminController::class, 'index'])->name('admin');
});