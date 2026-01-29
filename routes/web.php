<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController; // <-- PERBAIKAN 1: Import Controller
use App\Http\Controllers\BorrowingController;
use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;

Route::get('/', function () {
    return view('welcome');
});

// Route Profil (Bisa diakses Admin maupun Siswa)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Khusus Siswa (User Biasa)
// PERBAIKAN 2: Route dashboard bawaan Breeze dihapus, diganti yang ini
Route::middleware(['auth', 'verified', 'role:siswa'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Route Khusus Admin
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('/admin/books', BookController::class)->names('admin.books');
    // Di dalam Route::middleware(['auth', 'verified', 'role:admin'])
Route::get('/admin/transactions', [BorrowingController::class, 'adminIndex'])->name('admin.transactions.index');
Route::patch('/admin/transactions/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('admin.transactions.return');
});

// Cari group route khusus siswa, lalu ubah jadi seperti ini:
Route::middleware(['auth', 'verified', 'role:siswa'])->group(function () {
    Route::get('/dashboard', [BorrowingController::class, 'index'])->name('dashboard');
    Route::post('/borrow', [BorrowingController::class, 'store'])->name('borrow.store');
});

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $stats = [
            'total_books' => Book::sum('stock'),
            'total_users' => User::where('role', 'siswa')->count(),
            'total_borrowed' => Borrowing::where('status', 'borrowed')->count(),
        ];
        
        $recent_borrowings = Borrowing::with(['user', 'book'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_borrowings'));
    })->name('admin.dashboard');

    Route::resource('/admin/books', BookController::class)->names('admin.books');
});

require __DIR__.'/auth.php';