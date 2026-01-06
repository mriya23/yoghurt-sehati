@props(['products'])

<section id="produkSection" class="bg-gray-50 pb-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 justify-items-center">
            @foreach ($products as $product)
                <div class="w-full bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition relative flex flex-col h-full">
                    <div class="relative">
                        <a href="{{ route('front.product.show', $product['slug']) }}">
                            <img src="{{ $product['image'] ?? asset('images/sample-product.jpg') }}"
                                alt="{{ $product['name'] }}"
                                class="w-full aspect-square object-cover transition duration-300">
                        </a>
                    </div>

                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start gap-2 mb-2">
                                <h4 class="font-bold text-lg text-gray-900 leading-tight">
                                   <a href="{{ route('front.product.show', $product['slug']) }}" class="hover:text-red-600 transition">
                                        {{ $product['name'] }}
                                   </a>
                                </h4>
                                
                            </div>
                            
                            <p class="text-gray-500 text-sm mb-4 line-clamp-4 leading-relaxed">
                                {{ $product['desc'] ?? 'Deskripsi produk belum tersedia.' }}
                            </p>
                        </div>

                        <div class="mt-2 pt-4 border-t border-gray-100">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-bold text-xl text-red-600">
                                    {{ $product['price'] ?? 'Rp0' }}
                                </span>
                                <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                    Stok: {{ $product['stock'] }}
                                </span>
                            </div>
                            
                            {{-- Status Badge --}}
                            <div class="flex justify-end">
                                @if(($product['status'] ?? 'available') === 'unavailable' || $product['stock'] <= 0)
                                    <span class="text-xs font-bold px-3 py-1 bg-red-100 text-red-600 rounded-full">
                                        Habis
                                    </span>
                                @elseif(($product['status'] ?? 'available') === 'preorder')
                                    <span class="text-xs font-bold px-3 py-1 bg-orange-100 text-orange-600 rounded-full">
                                        Pre-Order
                                    </span>
                                @else
                                    <span class="text-xs font-bold px-3 py-1 bg-green-100 text-green-600 rounded-full">
                                        Tersedia
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
