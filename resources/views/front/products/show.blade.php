@extends('layouts.app')

@section('title', $product->title . ' - Yoghurt Sehati')

@section('content')
<div class="min-h-screen pt-32 pb-12 relative overflow-hidden bg-black bg-fixed bg-center bg-no-repeat"
     style="background-image: url('/images/heroyoghurtsehati.png'); background-size: cover;">
    
    {{-- Dark Overlay --}}
    <div class="absolute inset-0 bg-black/60 z-0"></div>

    <div class="max-w-4xl mx-auto px-6 relative z-10">
        
        {{-- Back Button --}}


        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 p-8 md:p-12">
            
            {{-- Product Header + Image --}}
            <div class="flex flex-col items-center text-center mb-12">

                
                <h1 class="text-3xl md:text-5xl font-black text-gray-900 mb-4 leading-tight">
                    {{ $product->title }}
                </h1>
                
                <div class="flex items-baseline gap-2 mb-8">
                    <span class="text-4xl font-bold text-red-600">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    <span class="text-gray-400 font-medium">/ {{ $product->unit ?? 'pcs' }}</span>
                </div>

                @php
                    $img = $product->images->first();
                    $bgImage = $img ? asset($img->path) : asset('images/sample-product.jpg');
                @endphp
                
                <div class="relative w-full max-w-sm mx-auto mb-8">
                     <div class="absolute inset-0 bg-red-50 rounded-full filter blur-3xl opacity-30 transform scale-90"></div>
                     <img src="{{ $bgImage }}" 
                          alt="{{ $product->title }}" 
                          class="relative z-10 w-full h-auto object-contain drop-shadow-2xl">
                </div>
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-100 my-10"></div>

            {{-- Info Details (Stacked) --}}
            <div class="max-w-2xl mx-auto space-y-8">
                
                {{-- Komposisi --}}
                <div>
                   <h3 class="flex items-center gap-2 font-bold text-gray-900 mb-3 text-lg">
                        <i class="fas fa-flask text-red-500"></i> Komposisi
                    </h3>
                    <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
                        <p class="text-gray-600 leading-relaxed text-justify">
                            Susu sapi murni, air, gula, perasa food grade (Strawberry, blueberry, mangga, greentea, dan leci), Lactobacillus bulgaricus, Lactobacillus acidophillus, dan Streptococcus thermophylus.
                        </p>
                    </div>
                </div>

                {{-- Nilai Gizi --}}
                <div>
                    <div class="flex justify-between items-end mb-3">
                        <h3 class="flex items-center gap-2 font-bold text-gray-900 text-lg">
                            <i class="fas fa-table text-red-500"></i> Informasi Nilai Gizi
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">per 100g</span>
                    </div>
                    
                    <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-gray-100">
                                <tr class="bg-white">
                                    <td class="px-6 py-4 text-gray-600 font-medium">Energi Total</td>
                                    <td class="px-6 py-4 text-gray-900 font-bold text-right">60 kkal</td>
                                </tr>
                                <tr class="bg-gray-50/50">
                                    <td class="px-6 py-4 text-gray-600 font-medium">Protein</td>
                                    <td class="px-6 py-4 text-gray-900 font-bold text-right">4.5 g</td>
                                </tr>
                                <tr class="bg-white">
                                    <td class="px-6 py-4 text-gray-600 font-medium">Lemak Total</td>
                                    <td class="px-6 py-4 text-gray-900 font-bold text-right">1.8 g</td>
                                </tr>
                                <tr class="bg-gray-50/50">
                                    <td class="px-6 py-4 text-gray-600 font-medium">Karbohidrat Total</td>
                                    <td class="px-6 py-4 text-gray-900 font-bold text-right">6.0 g</td>
                                </tr>
                                <tr class="bg-red-50 border-t border-red-100">
                                    <td class="px-6 py-4 text-red-700 font-medium">Gula</td>
                                    <td class="px-6 py-4 text-red-700 font-bold text-right">11 g</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-xs text-gray-400 mt-2 italic text-center">*Nilai gizi dapat berubah sesuai varian rasa</p>
                </div>

                {{-- Ordering Section --}}
                <div class="pt-10 border-t border-gray-100">

                    
                    {{-- 1. Pilih Rasa --}}
                    <div class="mb-8 text-center">
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Pilih Varian Rasa</p>
                        <div class="flex flex-wrap justify-center gap-2" id="flavor-container">
                            @foreach(['Strawberry', 'Blueberry', 'Mangga', 'Greentea', 'Leci', 'Plain', 'Original'] as $index => $flavor)
                                <button type="button" 
                                        onclick="selectFlavor('{{ $flavor }}', this)"
                                        class="flavor-btn px-4 py-2 rounded-full border border-gray-200 text-gray-600 text-sm font-medium bg-white hover:border-red-400 hover:text-red-600 transition-all duration-200 focus:outline-none">
                                    {{ $flavor }}
                                </button>
                            @endforeach
                        </div>
                        <p id="flavor-error" class="hidden text-red-500 text-sm mt-3 font-bold animate-bounce bg-red-50 py-2 rounded-lg border border-red-100">
                             ⚠️ Silakan pilih rasa terlebih dahulu!
                        </p>
                    </div>

                    {{-- 2. Quantity --}}
                    <div class="mb-8 flex flex-col items-center">
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Jumlah Pesanan</p>
                        <div class="flex items-center bg-gray-50 rounded-full border border-gray-200 p-1">
                            <button onclick="updateQty(-1)" class="w-10 h-10 rounded-full bg-white shadow-sm text-gray-600 hover:text-red-600 font-bold flex items-center justify-center transition disabled:opacity-50" id="btn-minus">-</button>
                            <span id="qty-display" class="w-16 text-center font-bold text-gray-900 text-xl flex items-center justify-center h-10 pb-1">1</span>
                            <input type="hidden" id="qty-input" value="1">
                            <button onclick="updateQty(1)" class="w-10 h-10 rounded-full bg-white shadow-sm text-gray-600 hover:text-red-600 font-bold flex items-center justify-center transition">+</button>
                        </div>
                    </div>

                    {{-- 3. Data Pemesan (Card Style Redesign) --}}
                    <div class="mb-10 relative">
                        <!-- Decorative Card Background -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-red-50 to-white rounded-3xl transform rotate-1 shadow-sm"></div>

                        <div class="relative bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xl">
                            <div class="text-center mb-8">
                                <h3 class="text-xl font-black text-gray-800 tracking-tight mb-2">
                                    📋 Lengkapi Data Pemesanan
                                </h3>
                                <p class="text-xs text-gray-500">Isi data di bawah ini agar kami bisa mengirim pesananmu.</p>
                            </div>

                            <div class="space-y-5">
                                {{-- Name Input --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 ml-1">Nama Lengkap</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-300 group-focus-within:text-red-500 transition-colors duration-300">
                                            <!-- Heroicons User -->
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="customer-name" 
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-xl text-gray-800 placeholder-gray-400 font-semibold focus:bg-white focus:border-red-500 focus:ring-0 outline-none transition-all duration-300"
                                            placeholder="Contoh: Budi Santoso"
                                            oninput="updateLink()">
                                    </div>
                                </div>

                                {{-- Phone Input --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 ml-1">Nomor Telepon / WhatsApp</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-300 group-focus-within:text-red-500 transition-colors duration-300">
                                            <!-- Heroicons Phone -->
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                        </div>
                                        <input type="tel" id="customer-phone" 
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-xl text-gray-800 placeholder-gray-400 font-semibold focus:bg-white focus:border-red-500 focus:ring-0 outline-none transition-all duration-300"
                                            placeholder="Contoh: 081234567890"
                                            oninput="updateLink()">
                                    </div>
                                </div>

                                {{-- Address Input --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 ml-1">Alamat Pengiriman</label>
                                    <div class="relative group">
                                        <div class="absolute top-4 left-0 pl-4 flex items-start pointer-events-none text-gray-300 group-focus-within:text-red-500 transition-colors duration-300">
                                            <!-- Heroicons Location Marker -->
                                            <svg class="w-6 h-6 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                        <textarea id="customer-address" rows="3" 
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-xl text-gray-800 placeholder-gray-400 font-semibold focus:bg-white focus:border-red-500 focus:ring-0 outline-none transition-all duration-300 resize-none leading-relaxed"
                                            placeholder="Jalan, RT/RW, Kecamatan..."
                                            oninput="updateLink()"></textarea>
                                    </div>
                                </div>

                                {{-- Error Message --}}
                                <div id="form-error" class="hidden transform transition-all duration-300 bg-red-50 border-l-4 border-red-500 rounded-r-xl p-4 flex items-start gap-3">
                                    <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-red-800 font-bold text-sm">Data Belum Lengkap</p>
                                        <p class="text-red-600 text-xs mt-0.5">Mohon isi nama, nomor telepon, dan alamat untuk melanjutkan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. CTA Button --}}
                    <div class="text-center">
                        <a id="wa-link" href="#" target="_blank" onclick="return processOrder(event)" 
                           class="block w-full bg-[#25D366] text-white font-bold py-4 rounded-full shadow-lg hover:shadow-green-500/30 hover:bg-[#20b85c] transition transform hover:-translate-y-1 flex items-center justify-center gap-3 group">
                            <i class="fab fa-whatsapp text-2xl group-hover:animate-bounce"></i>
                            <span class="text-lg">Pesan via WhatsApp</span>
                        </a>
                        <p class="text-center text-gray-400 text-xs mt-4">
                            *Anda akan diarahkan ke WhatsApp
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
    let selectedFlavor = '';
    let quantity = 1;
    const productName = @json($product->title);
    const productUnit = @json($product->unit ?? 'pcs');
    const productId = @json($product->id);
    const csrfToken = "{{ csrf_token() }}";
    const baseWaUrl = "https://wa.me/6285710170680?text=";

    function selectFlavor(flavor, btn) {
        // Reset styles for all buttons (Inactive State)
        document.querySelectorAll('.flavor-btn').forEach(b => {
            b.classList.remove('bg-red-600', 'text-white', 'border-red-600', 'shadow-md', 'hover:bg-red-700');
            b.classList.add('bg-white', 'text-gray-600', 'border-gray-200', 'hover:border-red-400', 'hover:text-red-600');
        });

        // Set active style (Active State)
        btn.classList.remove('bg-white', 'text-gray-600', 'border-gray-200', 'hover:border-red-400', 'hover:text-red-600');
        btn.classList.add('bg-red-600', 'text-white', 'border-red-600', 'shadow-md', 'hover:bg-red-700');

        selectedFlavor = flavor;
        document.getElementById('flavor-error').classList.add('hidden');
        updateLink();
    }

    function updateQty(change) {
        let newQty = quantity + change;
        if (newQty < 1) newQty = 1;
        quantity = newQty;
        document.getElementById('qty-input').value = quantity;
        document.getElementById('qty-display').innerText = quantity;
        updateLink();
    }

    function updateLink() {
        const name = document.getElementById('customer-name').value.trim();
        const phone = document.getElementById('customer-phone').value.trim();
        const address = document.getElementById('customer-address').value.trim();
        
        // Removed emojis to prevent encoding issues (showing as ? on some devices)
        let msg = `Halo Yoghurt Sehati, saya ingin memesan produk:\n\n`;
        msg += `- Produk: *${productName}*\n`;
        if (selectedFlavor) {
            msg += `- Rasa: *${selectedFlavor}*\n`;
        }
        msg += `- Jumlah: *${quantity} ${productUnit}*\n\n`;
        
        msg += `*Data Pemesan:*\n`;
        msg += `- Nama: ${name ? name : '-'}\n`;
        msg += `- No. HP: ${phone ? phone : '-'}\n`;
        msg += `- Alamat: ${address ? address : '-'}\n\n`;
        msg += `Mohon info total harga dan pembayarannya. Terima kasih!`;
        
        const finalUrl = baseWaUrl + encodeURIComponent(msg);
        document.getElementById('wa-link').href = finalUrl;
    }

    async function processOrder(e) {
        let isValid = true;
        const name = document.getElementById('customer-name').value.trim();
        const phone = document.getElementById('customer-phone').value.trim();
        const address = document.getElementById('customer-address').value.trim();
        const errorFlavor = document.getElementById('flavor-error');
        const errorForm = document.getElementById('form-error');
        const btn = document.getElementById('wa-link');

        // Reset errors
        errorFlavor.classList.add('hidden');
        errorForm.classList.add('hidden');

        // Check Flavor
        if (!selectedFlavor) {
            errorFlavor.classList.remove('hidden');
            errorFlavor.classList.add('animate-bounce');
            document.getElementById('flavor-container').scrollIntoView({ behavior: 'smooth', block: 'center' });
            isValid = false;
        }

        // Check Form Data (Name, Phone, Address)
        if (isValid && (!name || !phone || !address)) {
            errorForm.classList.remove('hidden');
            errorForm.classList.add('animate-bounce');
            document.getElementById('customer-name').scrollIntoView({ behavior: 'smooth', block: 'center' });
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            setTimeout(() => {
                 errorFlavor.classList.remove('animate-bounce');
                 errorForm.classList.remove('animate-bounce');
            }, 1000);
            return false;
        }

        e.preventDefault(); // Stop default navigation initially
        
        // Show loading state
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin text-2xl"></i><span class="text-lg">Memproses...</span>';
        btn.classList.add('opacity-75', 'cursor-not-allowed');

        try {
            // Send Data to Backend
            const response = await fetch('/produk/order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    name: name,
                    phone: phone,
                    address: address,
                    flavor: selectedFlavor,
                    qty: quantity
                })
            });

            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.message || 'Terjadi kesalahan server');
            }

            // Success! Proceed to WhatsApp
            // Use current link href which is updated by updateLink()
            const waUrl = btn.getAttribute('href'); 
            window.location.href = waUrl; // Open in same tab (mobile friendly) or use window.open(waUrl, '_blank')
            
        } catch (err) {
            console.error("Order failed:", err);
            // Fallback: Proceed to WhatsApp anyway but warn user? 
            // Better to alert so they know the system didn't catch it, OR just let them go to WA.
            // Let's just let them go to WA but log it.
            const waUrl = btn.getAttribute('href'); 
            window.location.href = waUrl;
        } finally {
             // Restore button (in case user comes back)
            btn.innerHTML = originalText;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
        }
    }

    // Initialize link
    updateLink();
</script>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
