<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses Login
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/student/dashboard');
    }

    return back()->withErrors(['email' => 'Login gagal.']);
})->name('login.post');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Semua route di bawah ini memerlukan autentikasi
Route::middleware('auth')->group(function () {
    // Redirect lama (jika ada yang akses /student/dashboard)
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');

    // Halaman Absensi Manual
    Route::get('/student/absensi', [StudentController::class, 'absensi'])->name('student.absensi');
    Route::post('/student/absensi', [StudentController::class, 'storeAbsensi'])->name('student.absensi.store');

    // Absen Masuk & Pulang
    Route::post('/student/absen/masuk', [StudentController::class, 'checkIn'])->name('student.absen.masuk');
    Route::post('/student/absen/pulang', [StudentController::class, 'checkOut'])->name('student.absen.pulang');

    // Halaman Riwayat Absensi Lengkap
    Route::get('/student/riwayat', [StudentController::class, 'riwayat'])->name('student.riwayat');
    Route::get('/student/riwayat/pdf', [StudentController::class, 'exportRiwayatPDF'])->name('student.riwayat.pdf');

    // Halaman Rekap Kegiatan Lengkap
    Route::get('/student/rekap-kegiatan', [StudentController::class, 'rekapKegiatan'])->name('student.rekap-kegiatan');
    Route::get('/student/rekap-kegiatan/pdf', [StudentController::class, 'exportRekapKegiatanPDF'])->name('student.rekap-kegiatan.pdf');

    // Halaman Kegiatan
    Route::get('/student/kegiatan', [StudentController::class, 'kegiatan'])->name('student.kegiatan');
    Route::post('/student/kegiatan', [StudentController::class, 'storeActivity'])->name('student.kegiatan.store');
});
