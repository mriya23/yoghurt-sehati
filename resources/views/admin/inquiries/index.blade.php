@extends('admin.layouts.app')
@section('title', 'Manajemen Transaksi Yoghurt')
@section('content')

<div class="bg-white min-h-screen p-6 rounded-2xl">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-[#1F1F1F]">
                    Manajemen Transaksi Yoghurt
                </h1>
                <p class="text-gray-600 mt-1">
                    Kelola transaksi pembelian produk yoghurt
                </p>
            </div>
        </div>

        <!-- Table -->
        <x-table 
            :headers="['No', 'Produk Yoghurt', 'Pelanggan', 'Alamat', 'Jumlah', 'Status', 'Aksi']"
            searchPlaceholder="Cari nama pelanggan atau produk yoghurt"
            addButtonText="Tambah Transaksi Yoghurt"
            :addButtonUrl="route('admin.inquiries.create')"
            :showFilters="true"
            :filters="[
                [
                    'label' => 'Semua Status',
                    'options' => [
                        ['value' => 'paid', 'label' => 'Lunas'],
                        ['value' => 'unpaid', 'label' => 'Belum Dibayar'],
                    ]
                ]
            ]"
        >
            @forelse($inquiries as $index => $inq)
            <tr class="hover:bg-red-50">
                <td class="px-6 py-4 text-sm text-gray-900">
                    {{ $inquiries->firstItem() + $index }}
                </td>

                <!-- Produk -->
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-3">
                        @if($inq->product && $inq->product->images->count() > 0)
                            <img src="{{ asset($inq->product->images->first()->path) }}"
                                 alt="{{ $inq->product->title }}"
                                 class="w-12 h-12 rounded-xl object-cover">
                        @else
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 7h18M3 12h18M3 17h18"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-900">
                                {{ $inq->product?->title ?? '-' }}
                            </p>
                            <p class="text-sm text-gray-500">
                                ID Transaksi #{{ $inq->id }}
                            </p>
                        </div>
                    </div>
                </td>

                <!-- Pelanggan -->
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">{{ $inq->name }}</p>
                            <p class="text-sm text-gray-500">{{ $inq->phone }}</p>
                        </div>
                    </div>
                </td>

                <!-- Alamat -->
                <td class="px-6 py-4">
                    <p class="text-sm text-gray-900 line-clamp-2">{{ $inq->address ?? '-' }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $inq->created_at->format('d M Y') }}
                    </p>
                </td>

                <!-- Qty -->
                <td class="px-6 py-4">
                    <span class="text-sm font-semibold text-gray-900">
                        {{ $inq->qty }} cup
                    </span>
                </td>

                <!-- Status (Quick Change Dropdown) -->
                <td class="px-6 py-4">
                    <form action="{{ route('admin.inquiries.status', $inq) }}" method="POST" class="inline-block">
                        @csrf
                        @method('PATCH')
                        <select name="status" 
                            onchange="this.form.submit()"
                            class="text-xs font-semibold rounded-full px-3 py-1.5 border-0 cursor-pointer transition-all
                            @if($inq->status === 'paid') bg-green-100 text-green-700 hover:bg-green-200
                            @else bg-red-100 text-red-700 hover:bg-red-200 @endif">
                            <option value="paid" {{ $inq->status === 'paid' ? 'selected' : '' }}>✅ Lunas</option>
                            <option value="unpaid" {{ $inq->status === 'unpaid' ? 'selected' : '' }}>❌ Belum Bayar</option>
                        </select>
                    </form>
                </td>

                <!-- Aksi -->
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.inquiries.edit', $inq) }}"
                           class="p-2 bg-red-100 hover:bg-red-200 rounded-full transition"
                           title="Edit Transaksi">
                            ✏️
                        </a>

                        <form action="{{ route('admin.inquiries.destroy', $inq) }}"
                              method="POST"
                              class="inline-block confirm-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-2 bg-gray-200 hover:bg-red-200 rounded-full transition"
                                title="Hapus Transaksi">
                                🗑️
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                    Belum ada transaksi yoghurt
                </td>
            </tr>
            @endforelse
        </x-table>

        <!-- Pagination -->
        @if($inquiries->hasPages())
        <div class="mt-6">
            {{ $inquiries->links() }}
        </div>
        @endif

    </div>
</div>
@endsection
