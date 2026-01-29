<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog Buku Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col justify-between border border-gray-100 hover:shadow-lg transition-shadow">
                        <div>
                            <div class="text-xs font-bold text-blue-600 uppercase mb-1">{{ $book->publisher }}</div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $book->title }}</h3>
                            <p class="text-sm text-gray-600 mb-1">Penulis: <span class="font-medium">{{ $book->author }}</span></p>
                            <p class="text-sm text-gray-600 mb-4">Tahun: {{ $book->publication_year }}</p>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded">Stok: {{ $book->stock }}</span>
                            </div>
                            
                            <form action="{{ route('borrow.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" onclick="return confirm('Pinjam buku ini?')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                                    Pinjam Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-gray-500 italic">Belum ada koleksi buku yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>