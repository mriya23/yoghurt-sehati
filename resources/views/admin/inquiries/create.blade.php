@extends('admin.layouts.app')
@section('title','Tambah Transaksi Yoghurt')
@section('content')

<div class="bg-[#FFF9F5] min-h-screen p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('admin.inquiries.index') }}"
                   class="text-red-500 hover:text-red-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-3xl font-bold text-[#1F1F1F]">
                    Tambah Transaksi Yoghurt
                </h1>
            </div>
            <p class="text-gray-600 ml-9">
                Lengkapi form di bawah untuk mencatat transaksi produk yoghurt
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-red-100">
            <form action="{{ route('admin.inquiries.store') }}" method="POST">
                @csrf

                <!-- Informasi Produk -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-[#1F1F1F] mb-4">
                        Informasi Produk Yoghurt
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Pilih Produk -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih Produk Yoghurt <span class="text-red-500">*</span>
                            </label>
                            <select
                                name="product_id"
                                required
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                focus:ring-2 focus:ring-red-500 focus:border-transparent
                                @error('product_id') border-red-500 @enderror">
                                <option value="">-- Pilih Produk Yoghurt --</option>
                                @foreach($products ?? [] as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->title }} — Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Jumlah (Qty) <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="qty"
                                min="1"
                                value="{{ old('qty', 1) }}"
                                required
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                focus:ring-2 focus:ring-red-500 focus:border-transparent
                                @error('qty') border-red-500 @enderror">
                            @error('qty')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status Pembayaran <span class="text-red-500">*</span>
                            </label>
                            <select
                                name="status"
                                required
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                focus:ring-2 focus:ring-red-500 focus:border-transparent
                                @error('status') border-red-500 @enderror">
                                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                                <option value="unpaid" {{ old('status', 'unpaid') == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Informasi Pelanggan -->
                <div class="mb-6 pt-6 border-t border-red-100">
                    <h2 class="text-lg font-semibold text-[#1F1F1F] mb-4">
                        Informasi Pelanggan
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Nama -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Contoh: Budi Santoso"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                focus:ring-2 focus:ring-red-500 focus:border-transparent
                                @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telepon -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                placeholder="08xxxxxxxxxx"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                focus:ring-2 focus:ring-red-500 focus:border-transparent
                                @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan / Pesan Tambahan
                            </label>
                            <textarea
                                name="message"
                                rows="4"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                focus:ring-2 focus:ring-red-500 focus:border-transparent
                                @error('message') border-red-500 @enderror"
                                placeholder="Catatan khusus untuk pesanan yoghurt...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-red-100">
                    <a href="{{ route('admin.inquiries.index') }}"
                       class="px-6 py-2.5 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition flex items-center space-x-2 shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Transaksi</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
