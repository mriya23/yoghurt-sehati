@extends('admin.layouts.app')
@section('title','Edit Yoghurt Sehati')
@section('content')
<div class="bg-white min-h-screen p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-3xl font-bold text-red-600">Edit Yoghurt Sehati</h1>
            </div>
            <p class="text-gray-700 ml-9">Update informasi produk {{ $product->title }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Informasi Dasar -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-red-600 mb-4">Informasi Dasar</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nama Produk -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="title" 
                                value="{{ old('title', $product->title) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent @error('title') border-red-500 @enderror"
                                placeholder="Contoh: Yoghurt Sehati Original 250ml"
                                required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="category_id" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent @error('category_id') border-red-500 @enderror"
                                required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="status" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent @error('status') border-red-500 @enderror"
                                required>
                                <option value="available" {{ old('status', $product->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="unavailable" {{ old('status', $product->status) == 'unavailable' ? 'selected' : '' }}>Habis</option>
                                <option value="preorder" {{ old('status', $product->status) == 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Deskripsi <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                name="description" 
                                rows="4"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent @error('description') border-red-500 @enderror"
                                placeholder="Jelaskan detail tentang yoghurt ini..."
                                required>{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Harga & Stok -->
                <div class="mb-6 pt-6 border-t border-gray-200">
                    <h2 class="text-lg font-semibold text-red-600 mb-4">Harga & Stok</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Harga (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                name="price" 
                                value="{{ old('price', $product->price) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent @error('price') border-red-500 @enderror"
                                placeholder="15000"
                                min="0"
                                required>
                            @error('price')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Stok <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                name="stock" 
                                value="{{ old('stock', $product->stock) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent @error('stock') border-red-500 @enderror"
                                placeholder="100"
                                min="0"
                                required>
                            @error('stock')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unit -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Satuan
                            </label>
                            <input 
                                type="text" 
                                name="unit" 
                                value="{{ old('unit', $product->unit ?? 'pcs') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                placeholder="pcs">
                        </div>
                    </div>
                </div>

                <!-- Foto Produk -->
                <div class="mb-6 pt-6 border-t border-gray-200">
                    <h2 class="text-lg font-semibold text-red-600 mb-4">📸 Foto Produk</h2>
                    
                    <!-- Gambar yang Sudah Ada -->
                    @if($product->images->count() > 0)
                    <div class="mb-6">
                        <p class="text-sm text-gray-600 mb-3">Gambar saat ini (klik tombol hapus untuk menghapus):</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @foreach($product->images as $img)
                            <div class="relative rounded-xl overflow-hidden border-2 border-gray-200 bg-gray-50 group" id="img-{{ $img->id }}">
                                <img src="{{ asset($img->path) }}" class="w-full h-36 object-cover">
                                
                                <!-- Hidden checkbox for form submission -->
                                <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="hidden" id="remove-{{ $img->id }}">
                                
                                <!-- Delete Button Overlay -->
                                <button type="button" 
                                    onclick="toggleRemoveImage({{ $img->id }})"
                                    class="absolute bottom-0 left-0 right-0 bg-red-500 hover:bg-red-600 text-white py-2 text-sm font-medium transition-all flex items-center justify-center gap-2"
                                    id="btn-{{ $img->id }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span>Hapus Foto</span>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Marked for Deletion Info -->
                        <div id="deletion-info" class="hidden mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-sm text-yellow-700">
                                ⚠️ <span id="deletion-count">0</span> foto akan dihapus saat Anda klik "Update Produk"
                            </p>
                        </div>
                    </div>
                    @else
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg text-center">
                        <p class="text-gray-500 text-sm">Belum ada foto produk</p>
                    </div>
                    @endif

                    <!-- Upload Foto Baru -->
                    <div>
                        <p class="text-sm text-gray-600 mb-3">Tambah foto baru:</p>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-red-400 hover:bg-red-50/30 transition-all cursor-pointer" 
                             onclick="document.getElementById('imageUpload').click()">
                            <div class="bg-red-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </div>
                            <p class="text-gray-700 font-medium mb-1">Klik untuk upload foto</p>
                            <p class="text-xs text-gray-500">PNG, JPG, JPEG (Maks. 5MB per foto)</p>
                            <input 
                                type="file" 
                                name="images[]" 
                                multiple 
                                accept="image/*"
                                class="hidden" 
                                id="imageUpload">
                        </div>
                        
                        <!-- Preview Foto Baru -->
                        <div id="images-preview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></div>
                        
                        @error('images')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.products.index') }}" 
                       class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button 
                        type="submit" 
                        class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Update Produk</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Toggle remove image (for existing images)
function toggleRemoveImage(imgId) {
    const checkbox = document.getElementById('remove-' + imgId);
    const imgContainer = document.getElementById('img-' + imgId);
    const btn = document.getElementById('btn-' + imgId);
    
    checkbox.checked = !checkbox.checked;
    
    if (checkbox.checked) {
        // Mark for deletion
        imgContainer.classList.add('opacity-50');
        imgContainer.querySelector('img').classList.add('grayscale');
        btn.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
            </svg>
            <span>Batal Hapus</span>
        `;
        btn.classList.remove('bg-red-500', 'hover:bg-red-600');
        btn.classList.add('bg-gray-600', 'hover:bg-gray-700');
    } else {
        // Cancel deletion
        imgContainer.classList.remove('opacity-50');
        imgContainer.querySelector('img').classList.remove('grayscale');
        btn.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            <span>Hapus Foto</span>
        `;
        btn.classList.add('bg-red-500', 'hover:bg-red-600');
        btn.classList.remove('bg-gray-600', 'hover:bg-gray-700');
    }
    
    updateDeletionInfo();
}

function updateDeletionInfo() {
    const checked = document.querySelectorAll('input[name="remove_images[]"]:checked');
    const info = document.getElementById('deletion-info');
    const count = document.getElementById('deletion-count');
    
    if (checked.length > 0) {
        info.classList.remove('hidden');
        count.textContent = checked.length;
    } else {
        info.classList.add('hidden');
    }
}

// New image upload preview
let selectedFiles = [];

document.getElementById('imageUpload').addEventListener('change', function(e) {
    const preview = document.getElementById('images-preview');
    preview.innerHTML = '';
    selectedFiles = Array.from(e.target.files).slice(0, 5);
    
    selectedFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(event) {
            const div = document.createElement('div');
            div.className = 'relative rounded-xl overflow-hidden border-2 border-green-400 bg-green-50';
            div.innerHTML = `
                <img src="${event.target.result}" class="w-full h-36 object-cover">
                <div class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full font-medium">
                    Baru
                </div>
            `;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});

// Auto-update Status based on Stock
const stockInput = document.querySelector('input[name="stock"]');
const statusSelect = document.querySelector('select[name="status"]');

// Check on load
if (parseInt(stockInput.value) <= 0) {
    statusSelect.value = 'unavailable';
}

stockInput.addEventListener('input', function() {
    if (parseInt(this.value) <= 0) {
        statusSelect.value = 'unavailable';
    } else {
        if (statusSelect.value === 'unavailable') {
            statusSelect.value = 'available';
        }
    }
});
</script>
@endsection
