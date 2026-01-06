@extends('admin.layouts.app')

@section('title', 'Detail Transaksi Yoghurt #'.$inquiry->id)

@section('content')
<div class="bg-[#FFF9F5] min-h-screen p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-[#1F1F1F]">
                Detail Transaksi Yoghurt #{{ $inquiry->id }}
            </h1>
            <div class="space-x-2">
                <a href="#"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl transition">
                    Konversi ke Order
                </a>
                <a href="{{ route('admin.inquiries.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-xl transition">
                    Kembali
                </a>
            </div>
        </div>

        <!-- Informasi Transaksi -->
        <div class="bg-white rounded-2xl shadow-sm p-6 mb-6 border border-red-100">
            <h2 class="font-semibold text-lg text-[#1F1F1F] mb-4">
                Informasi Pelanggan
            </h2>
            <p class="text-gray-700">
                <strong>Nama:</strong> {{ $inquiry->name }}
            </p>
            <p class="text-gray-700">
                <strong>Kontak:</strong> {{ $inquiry->phone }}
            </p>

            <h2 class="font-semibold text-lg text-[#1F1F1F] mt-6 mb-2">
                Produk Yoghurt
            </h2>
            <p class="text-gray-700">
                {{ $inquiry->product?->title ?? 'Produk yoghurt tidak tersedia' }}
            </p>

            <h2 class="font-semibold text-lg text-[#1F1F1F] mt-6 mb-2">
                Catatan Pelanggan
            </h2>
            <p class="whitespace-pre-wrap text-gray-600">
                {{ $inquiry->message ?? '-' }}
            </p>
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Update Status -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-red-100">
                <h3 class="font-semibold text-lg text-[#1F1F1F] mb-4">
                    Update Status Transaksi
                </h3>
                <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}">
                    @csrf
                    @method('PATCH')

                    <select name="status"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-4
                               focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="paid" {{ $inquiry->status=='paid'?'selected':'' }}>
                            Lunas
                        </option>
                        <option value="unpaid" {{ $inquiry->status=='unpaid'?'selected':'' }}>
                            Belum Dibayar
                        </option>
                    </select>

                    <button
                        class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl transition">
                        Simpan Status
                    </button>
                </form>
            </div>

            <!-- Reply / Note -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-red-100">
                <h3 class="font-semibold text-lg text-[#1F1F1F] mb-4">
                    Catatan Admin / Balasan
                </h3>
                <form method="POST" action="{{ route('admin.inquiries.reply', $inquiry) }}">
                    @csrf
                    <textarea name="message"
                        class="w-full border border-gray-300 rounded-xl p-4
                               focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        rows="4"
                        placeholder="Tulis catatan internal atau balasan untuk pelanggan..."></textarea>

                    <div class="mt-4 text-right">
                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">
                            Simpan Catatan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
