<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="py-3 px-4">Nama Siswa</th>
                            <th class="py-3 px-4">Judul Buku</th>
                            <th class="py-3 px-4">Tgl Pinjam</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($borrowings as $borrowing)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $borrowing->user->name }}</td>
                            <td class="py-3 px-4">{{ $borrowing->book->title }}</td>
                            <td class="py-3 px-4">{{ $borrowing->borrow_date }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded text-xs {{ $borrowing->status == 'borrowed' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $borrowing->status == 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($borrowing->status == 'borrowed')
                                    <form action="{{ route('admin.transactions.return', $borrowing) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:underline font-bold">Proses Kembali</button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-sm italic">Selesai pada {{ $borrowing->actual_return_date }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>