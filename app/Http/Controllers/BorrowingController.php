<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    // Menampilkan daftar buku yang tersedia untuk siswa
    public function index()
    {
        // Ambil buku yang stoknya lebih dari 0
        $books = Book::where('stock', '>', 0)->latest()->get();
        return view('dashboard', compact('books'));
    }

    // Proses simpan data peminjaman
    public function store(Request $request)
    {
        $book = Book::findOrFail($request->book_id);

        // Validasi: Pastikan stok masih ada sebelum diproses
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // 1. Buat data transaksi di tabel borrowings
        Borrowing::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'return_date' => now()->addDays(7), // Default pinjam 7 hari
            'status' => 'borrowed',
        ]);

        // 2. Kurangi stok buku secara otomatis
        $book->decrement('stock');

        return redirect()->route('dashboard')->with('success', 'Buku "' . $book->title . '" berhasil dipinjam!');
    }

    // Menampilkan semua transaksi peminjaman (Untuk Admin)
public function adminIndex()
{
    // Mengambil data peminjaman beserta data User dan Buku (Eager Loading)
    $borrowings = Borrowing::with(['user', 'book'])->latest()->get();
    return view('admin.borrowings.index', compact('borrowings'));
}

// Proses Pengembalian Buku
public function returnBook(Borrowing $borrowing)
{
    // 1. Update status dan tanggal kembali asli
    $borrowing->update([
        'actual_return_date' => now(),
        'status' => 'returned',
    ]);

    // 2. Tambahkan kembali stok buku
    $borrowing->book->increment('stock');

    return back()->with('success', 'Buku telah dikembalikan dan stok diperbarui.');
}
}