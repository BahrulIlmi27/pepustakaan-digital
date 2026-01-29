<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Menampilkan daftar semua buku.
     */
    public function index(): View
    {
        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

    /**
     * Menampilkan form tambah buku.
     */
    public function create(): View
    {
        return view('admin.books.create');
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'publisher'        => 'required|string|max:255',
            'publication_year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
            'stock'            => 'required|integer|min:0',
        ]);

        Book::create($validated); 

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku "' . $request->title . '" berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit buku.
     */
    public function edit(Book $book): View
    {
        return view('admin.books.edit', compact('book'));
    }

    /**
     * Memperbarui data buku.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'publisher'        => 'required|string|max:255',
            'publication_year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
            'stock'            => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus buku.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();
        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus dari sistem.');
    }
}