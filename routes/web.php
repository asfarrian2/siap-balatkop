<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeksiController;
use App\Http\Controllers\TahunanggaranController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DiklatController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AuthController::class, 'view']);
Route::get('/spadmin', [AuthController::class, 'viewsp']);

Route::post('/superadmin/login', [AuthController::class, 'loginAdmin']);
Route::post('/proseslogin', [AuthController::class, 'loginUser'])->name('login');
Route::get('/proseslogout', [AuthController::class, 'logout']);

Route::middleware('auth:admin')->group(function () {
Route::get('/superadmin/home', [HomeController::class, 'view']);
//Crud Seksi/Bidang
Route::get('/superadmin/seksi', [SeksiController::class, 'view']);
Route::post('/superadmin/seksi/store', [SeksiController::class, 'store']);
Route::post('/superadmin/seksi/edit', [SeksiController::class, 'edit']);
Route::post('/superadmin/seksi/update', [SeksiController::class, 'update']);
Route::get('/superadmin/seksi/{id_seksi}/hapus', [SeksiController::class, 'hapus']);

//Crud Tahun Anggaran
Route::get('/superadmin/tahunanggaran', [TahunanggaranController::class, 'view']);
Route::post('/superadmin/tahunanggaran/store', [TahunanggaranController::class, 'store']);
Route::post('/superadmin/tahunanggaran/edit', [TahunanggaranController::class, 'edit']);
Route::post('/superadmin/tahunanggaran/update', [TahunanggaranController::class, 'update']);
Route::get('/superadmin/tahunanggaran/{id_tahunanggaran}/hapus', [TahunanggaranController::class, 'hapus']);

//Crud User
Route::get('/superadmin/user', [UserController::class, 'view']);
Route::post('/superadmin/user/store', [UserController::class, 'store']);
Route::post('/superadmin/user/edit', [UserController::class, 'edit']);
Route::post('/superadmin/user/update', [UserController::class, 'update']);
Route::get('/superadmin/user/{id_user}/hapus', [UserController::class, 'hapus']);

//Crud Diklat
Route::get('/superadmin/diklat', [DiklatController::class, 'view']);
Route::post('/superadmin/diklat/store', [DiklatController::class, 'store']);
Route::post('/superadmin/diklat/edit', [DiklatController::class, 'edit']);
Route::post('/superadmin/diklat/update', [DiklatController::class, 'update']);
Route::get('/superadmin/diklat/{id_diklat}/hapus', [DiklatController::class, 'hapus']);

});

Route::middleware('auth:operator')->group(function () {
Route::get('/home', [HomeController::class, 'Uview']);
Route::get('/diklat', [DiklatController::class, 'Uview']);
Route::post('/diklat/store', [DiklatController::class, 'Ustore']);
Route::post('/diklat/edit', [DiklatController::class, 'Uedit']);
Route::post('/diklat/update', [DiklatController::class, 'Uupdate']);
Route::get('/diklat/{id_diklat}/hapus', [DiklatController::class, 'Uhapus']);

//Laporan
Route::get('/laporan', [LaporanController::class, 'operator']);
Route::post('/laporan/bulan{bulan}', [LaporanController::class, 'store']);
});
