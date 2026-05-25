<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

// --- GUEST ROUTES (Hanya bisa diakses jika belum login) ---
Route::middleware(['guest'])->group(function () {
  Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
  Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// --- AUTH ROUTES (Hanya bisa diakses jika sudah login) ---
Route::middleware(['auth'])->group(function () {
  // // jika tidak ditambahkan route ini, maka setelah berhasil login dan mengakses kembali ke route /login
  // // yang ditampilkan diakses halaman default dari auth yaitu /home, bukan dashboard. 
  // // Karena itu kita buat route untuk menampilkan dashboard dan mengarahkan ke sana setelah login sukses.
  // Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); --- Solusi ini ternyata tidak berhasil, looping /login terus, karena middleware guest akan memeriksa jika sudah login maka akan redirect ke route yang ditentukan di RouteServiceProvider yaitu /dashboard, sehingga tetap terjadi looping. ---
  // solusinya perbaiki di RouteServiceProvider dengan mengubah nilai HOME menjadi /dashboard, sehingga setelah login sukses akan diarahkan ke /dashboard, bukan /home. ---
    
  // Halaman Dashboard Utama
  Route::get('/dashboard', function () {
    return view('dashboard'); // Pastikan file resources/views/dashboard.blade.php sudah ada
  })->name('dashboard');

  
  

  // Logout
  // Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
  
  // // Route Khusus Admin (Contoh menggunakan middleware Role yang kita buat sebelumnya)
  // Route::middleware(['role:admin'])->group(function () {
  //   Route::get('/admin/settings', function () {
  //     return "Halaman Pengaturan Admin";
  //   });
  // });

  // contoh implementasi route yang menggunakan RBAC
  // Halaman daftar user, hanya bisa diakses oleh admin
  Route::get('/users', [UserController::class, 'index'])->name('users');
  // contoh implementasi route yang menggunakan RBAC
  // Halaman daftar role, hanya bisa diakses oleh admin
  Route::get('/roles', [RoleController::class, 'index'])->name('roles');
  // contoh implementasi route yang menggunakan RBAC
  // Halaman daftar aset, bisa diakses oleh semua role (admin, manager, user)
  Route::get('/assets', [AssetController::class, 'index'])->name('assets');

});


// Halaman depan (Landing Page)
// Route::get('/', [RumahController::class, 'index'])->name('home');
Route::get('/', function () {
  return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');




