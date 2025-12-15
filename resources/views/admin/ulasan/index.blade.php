@extends('layouts.admin')

@section('title', 'Kelola Ulasan')

@section('content')
<header class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Ulasan Produk</h1>
    <p class="text-gray-600">Lihat dan hapus ulasan yang diberikan oleh pelanggan.</p>
</header>

@if (session('status'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
        <span class="block sm:inline">{{ session('status') }}</span>
    </div>
@endif

<div class="bg-white rounded-xl shadow-md overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3">Produk</th>
                <th scope="col" class="px-6 py-3">User</th>
                <th scope="col" class="px-6 py-3">Rating</th>
                <th scope="col" class="px-6 py-3">Komentar</th>
                <th scope="col" class="px-6 py-3">Tanggal</th>
                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ulasan as $review)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $review->barang->nama ?? 'Produk Dihapus' }}</td>
                    <td class="px-6 py-4">{{ $review->user->username ?? 'User Dihapus' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @for ($i = 0; $i < 5; $i++)
                                <i @class([
                                    'fas fa-star',
                                    'text-yellow-400' => $i < $review->rating,
                                    'text-gray-300' => $i >= $review->rating,
                                ])></i>
                            @endfor
                        </div>
                    </td>
                    <td class="px-6 py-4 max-w-sm whitespace-normal">{{ $review->komentar }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($review->tanggal)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <form method="POST" action="{{ route('admin.ulasan.destroy', $review->id) }}" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type='submit' name='hapus' class='font-medium text-red-600 hover:underline'>Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr class="bg-white border-b">
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Belum ada ulasan yang masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($ulasan->hasPages())
    <div class="p-4 border-t border-gray-200">
         {{ $ulasan->links('pagination::tailwind') }}
    </div>
    @endif
</div>
@endsection