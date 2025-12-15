@extends('layouts.admin')

@section('title', 'Kelola Status Pesanan')

@section('content')
<header class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Status Pesanan</h1>
    <p class="text-gray-600">Perbarui status pengiriman untuk setiap transaksi.</p>
</header>

@if (session('status'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
        <span class="block sm:inline">{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
        <strong class="font-bold">Error!</strong>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="bg-white rounded-xl shadow-md overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3">ID</th>
                <th scope="col" class="px-6 py-3">Pembeli</th>
                <th scope="col" class="px-6 py-3">Tanggal</th>
                <th scope="col" class="px-6 py-3">Total</th>
                <th scope="col" class="px-6 py-3 text-center">Status</th>
                <th scope="col" class="px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $trx)
                <tr class="bg-white border-b hover:bg-gray-50">
                    {{-- ID / Invoice --}}
                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $trx->invoice_number }}
                    </td>
                    
                    {{-- Nama Pembeli --}}
                    <td class="px-6 py-4">
                        {{ $trx->user->name ?? 'Guest/Terhapus' }}
                    </td>
                    
                    {{-- Tanggal --}}
                    <td class="px-6 py-4">
                        {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}
                    </td>
                    
                    {{-- Total --}}
                    <td class="px-6 py-4">
                        Rp {{ number_format($trx->grand_total, 0, ',', '.') }}
                    </td>
                    
                    {{-- Status Badge (Tampilan Indonesia) --}}
                    <td class="px-6 py-4 text-center">
                        @php
                            // Mapping Warna
                            $colors = [
                                'pending'   => 'bg-yellow-500',
                                'paid'      => 'bg-blue-500',
                                'sent'      => 'bg-teal-500',
                                'completed' => 'bg-green-500',
                                'cancelled' => 'bg-red-500',
                            ];
                            $color = $colors[$trx->status] ?? 'bg-gray-500';

                            // Mapping Bahasa (Inggris DB -> Indonesia Tampilan)
                            $labels = [
                                'pending'   => 'Belum Dibayar',
                                'paid'      => 'Lunas',
                                'sent'      => 'Dikirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];
                            $text = $labels[$trx->status] ?? ucfirst($trx->status);
                        @endphp

                        <span class="px-3 py-1 text-xs font-bold text-white rounded-full {{ $color }}">
                            {{ $text }}
                        </span>
                    </td>
                    
                    {{-- Aksi Edit Status --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.status.update', $trx->id) }}">
                                @csrf
                                @method('PATCH')
                                
                                {{-- Dropdown Status --}}
                                <select name='status_pesanan' class='block w-full rounded-md border-gray-300 shadow-sm text-sm py-1 cursor-pointer focus:ring focus:ring-blue-200' onchange="this.form.submit()">
                                    @php
                                        // Array Mapping untuk Dropdown juga
                                        $dropdownLabels = [
                                            'pending'   => 'Belum Dibayar',
                                            'paid'      => 'Lunas',
                                            'sent'      => 'Dikirim',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                        ];
                                    @endphp
                                    
                                    {{-- Loop Status Bahasa Inggris dari Controller --}}
                                    @foreach ($valid_statuses as $statusKey)
                                        {{-- Value = Inggris (untuk DB), Text = Indonesia (untuk Mata User) --}}
                                        <option value='{{ $statusKey }}' @selected($trx->status == $statusKey)>
                                            {{ $dropdownLabels[$statusKey] ?? ucfirst($statusKey) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>

                            {{-- Tombol Hapus --}}
                            <form method="POST" action="{{ route('admin.status.destroy', $trx->id) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type='submit' class='p-1.5 text-sm bg-red-600 text-white rounded-md hover:bg-red-700 transition' title="Hapus Transaksi">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
             <tr class="bg-white border-b">
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Belum ada transaksi masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($transaksi->hasPages())
    <div class="p-4 border-t border-gray-200">
         {{ $transaksi->links('pagination::tailwind') }}
    </div>
    @endif
</div>
@endsection