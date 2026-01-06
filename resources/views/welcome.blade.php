@extends('layouts.app')
@section('title', 'Yoghurt Sehati - Selamat Datang')

@section('content')

{{-- AOS Library & Custom Styles --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* Custom Hero Animation */
    @keyframes fadeInUpCustom {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .hero-animate { animation: fadeInUpCustom 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    .delay-100 { animation-delay: 0.2s; }
    .delay-200 { animation-delay: 0.4s; }
    .delay-300 { animation-delay: 0.6s; }
    .delay-500 { animation-delay: 0.8s; }
</style>

{{-- HERO SECTION: REFINED DARK STYLE --}}
<section id="home" class="relative w-full h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
    
    {{-- Background Image --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/heroyoghurtsehati.png') }}" 
             alt="Yoghurt Sehati Hero" 
             class="w-full h-full object-cover transform scale-105 animate-[pulse_20s_infinite_ease-in-out]">
    </div>

    {{-- Dark Overlay --}}
    <div class="absolute inset-0 bg-black/60 z-10"></div>

    {{-- Content --}}
    <div class="relative z-20 text-center px-4 max-w-5xl mx-auto flex flex-col items-center justify-center h-full">
        
        {{-- Hero Text Container --}}
        <div>
            <h2 class="hero-animate text-white text-base md:text-xl font-medium tracking-[0.2em] uppercase mb-4 text-red-100 drop-shadow-md">
                Premium Homemade Yoghurt
            </h2>
            
            <h1 class="hero-animate delay-100 text-5xl sm:text-6xl md:text-8xl font-black text-white mb-6 leading-tight drop-shadow-2xl">
                Sehat & Segar <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-red-600">Setiap Hari</span>
            </h1>
            
            <p class="hero-animate delay-200 text-gray-100 text-lg md:text-2xl max-w-2xl mx-auto mb-12 leading-relaxed font-light drop-shadow-lg">
                Nikmati kebaikan susu sapi murni olahan terbaik tanpa pengawet.
                Pilihan tepat untuk kesehatan keluarga Anda.
            </p>

            <div class="hero-animate delay-300 flex flex-col sm:flex-row gap-6 justify-center">
                <a href="#produkSection" 
                   class="px-10 py-4 bg-red-600 text-white font-bold text-lg rounded-full hover:bg-red-700 transition duration-300 shadow-[0_10px_20px_-10px_rgba(220,38,38,0.5)] hover:shadow-[0_20px_25px_-5px_rgba(220,38,38,0.6)] transform hover:-translate-y-1 hover:scale-105">
                    Lihat Produk
                </a>
            </div>
        </div>

    </div>
    
    {{-- Scroll Indicator --}}
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce text-white/70 md:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
        </svg>
    </div>
</section>

{{-- ABOUT SECTION --}}
<section id="tentangSection" class="py-24 bg-white scroll-mt-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            {{-- Image --}}
            <div class="w-full relative" data-aos="fade-right" data-aos-duration="1000">
                <div class="absolute -inset-4 bg-gradient-to-tr from-red-100 to-red-50 rounded-[2rem] transform rotate-2 shadow-inner"></div>
                <img src="{{ asset('images/tentang_yoghurt.png') }}" 
                     alt="Tentang Kami" 
                     class="relative w-full rounded-2xl shadow-2xl object-cover h-[400px] lg:h-[500px]">
            </div>
            
            {{-- Text --}}
            <div class="w-full" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <span class="inline-block px-4 py-2 bg-red-50 text-red-600 rounded-full text-sm font-bold tracking-wide mb-6 border border-red-100">
                    TENTANG KAMI
                </span>
                <h2 class="text-3xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                    Berawal dari Niat Mulia untuk <span class="text-red-600 underline decoration-red-200 underline-offset-4">Kesehatan Keluarga</span>
                </h2>
                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    Yoghurt Sehati didirikan oleh Bapak Kuwanto Setianto di Purwokerto Utara. 
                    Berawal dari industri rumahan, kami berkomitmen menghadirkan produk olahan susu fermentasi yang tidak hanya lezat tapi juga memberikan manfaat kesehatan nyata.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100 transition hover:bg-red-50 hover:border-red-100 group">
                        <div class="bg-white p-2 rounded-full shadow-sm text-red-500 group-hover:bg-red-500 group-hover:text-white transition">
                             <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <span class="text-gray-700 font-medium text-lg">Tanpa Pengawet Buatan</span>
                    </div>
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100 transition hover:bg-red-50 hover:border-red-100 group">
                        <div class="bg-white p-2 rounded-full shadow-sm text-red-500 group-hover:bg-red-500 group-hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <span class="text-gray-700 font-medium text-lg">100% Halal & Higienis</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PRODUCT CATALOG --}}
<div id="produkSection" class="bg-gray-50 pt-24 pb-24 scroll-mt-20 relative z-20">
    <div class="text-center mb-16" data-aos="fade-up" data-aos-duration="1000">
        <span class="inline-block px-4 py-2 bg-red-50 text-red-600 rounded-full text-sm font-bold tracking-wide mb-6 border border-red-100 shadow-sm">
            PRODUK KAMI
        </span>
        <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Katalog Pilihan</h2>
        <div class="w-24 h-1.5 bg-red-500 mx-auto rounded-full"></div>
    </div>
    <div data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
        <x-product-section :products="$products" />
    </div>
</div>

{{-- FEATURES SECTION --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-down" data-aos-duration="1000">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Kenapa Memilih Kami?</h2>
            <div class="w-20 h-1 bg-[#D32F2F] mx-auto rounded-full"></div>
            <p class="text-gray-500 mt-4 max-w-2xl mx-auto">Keunggulan kualitas yang kami tawarkan di setiap tetesnya.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            {{-- Feature 1 --}}
            <div class="group bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100 text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 relative overflow-hidden" data-aos="zoom-in" data-aos-delay="100">
                <div class="absolute inset-0 bg-red-50 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="w-24 h-24 mx-auto bg-red-50 text-[#D32F2F] rounded-2xl rotate-3 group-hover:rotate-6 transition-transform duration-300 flex items-center justify-center mb-8 text-3xl shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">100% Homemade</h3>
                <p class="text-gray-600 leading-relaxed">Dibuat dengan ketelitian dan standar kebersihan rumahan yang tinggi, memastikan rasa otentik.</p>
            </div>

            {{-- Feature 2 --}}
            <div class="group bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100 text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 relative overflow-hidden" data-aos="zoom-in" data-aos-delay="200">
                <div class="absolute inset-0 bg-green-50 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="w-24 h-24 mx-auto bg-green-50 text-green-600 rounded-2xl -rotate-3 group-hover:-rotate-6 transition-transform duration-300 flex items-center justify-center mb-8 text-3xl shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Bahan Alami</h3>
                <p class="text-gray-600 leading-relaxed">Tanpa pemanis buatan, tanpa pengawet. Menggunakan murni susu sapi segar dan buah asli pilihan.</p>
            </div>

            {{-- Feature 3 --}}
            <div class="group bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100 text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 relative overflow-hidden" data-aos="zoom-in" data-aos-delay="300">
                <div class="absolute inset-0 bg-blue-50 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="w-24 h-24 mx-auto bg-blue-50 text-blue-600 rounded-2xl rotate-3 group-hover:rotate-6 transition-transform duration-300 flex items-center justify-center mb-8 text-3xl shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Sehat & Bergizi</h3>
                <p class="text-gray-600 leading-relaxed">Kaya akan probiotik alami yang baik untuk menjaga dan memperbaiki kesehatan pencernaan Anda.</p>
            </div>
        </div>
    </div>
</section>

{{-- FAQ SECTION --}}
<section id="faqSection" class="py-24 bg-gray-50">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-red-50 text-red-600 rounded-full text-sm font-bold tracking-wide mb-6">
                FAQ
            </span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">Pertanyaan Umum</h2>
        </div>
        
        <div class="space-y-4" x-data="{ active: null }">
            @foreach([
                1 => ['q' => 'Bagaimana cara memesan produk Yoghurt Sehati?', 'a' => 'Anda dapat memesan melalui tombol WhatsApp yang tersedia di setiap halaman produk. Tim kami akan merespons pesanan Anda dengan cepat.'],
                2 => ['q' => 'Berapa lama masa simpan yoghurt?', 'a' => 'Yoghurt Sehati dapat bertahan 2-3 minggu dalam suhu kulkas (2-6°C). Pastikan kemasan tertutup rapat setelah dibuka.'],
                3 => ['q' => 'Apakah yoghurt ini aman untuk anak-anak?', 'a' => 'Tentu saja! Produk kami dibuat tanpa pengawet dan pemanis buatan, sehingga aman dikonsumsi oleh anak-anak maupun dewasa.'],
                4 => ['q' => 'Apakah melayani pengiriman ke luar kota?', 'a' => 'Saat ini kami melayani pengiriman di area Purwokerto dan sekitarnya. Untuk pesanan luar kota, silakan hubungi kami terlebih dahulu.']
            ] as $id => $faq)
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <button @click="active = (active === {{ $id }} ? null : {{ $id }})" 
                        class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <span class="font-bold text-gray-800 text-lg">{{ $faq['q'] }}</span>
                    <span class="bg-red-50 p-2 rounded-full text-red-600 transition-transform duration-300" :class="{'rotate-180 bg-red-600 text-white': active === {{ $id }}}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                             <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="active === {{ $id }}" x-collapse.duration.500ms>
                    <div class="px-8 pb-8 text-gray-600 leading-relaxed border-t border-gray-100 pt-6">
                        {{ $faq['a'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="py-32 relative overflow-hidden bg-fixed bg-center bg-cover bg-no-repeat"
     style="background-image: url('{{ asset('images/heroyoghurtsehati.png') }}');">
    
    {{-- Dark Overlay --}}
    <div class="absolute inset-0 bg-black/80 z-0"></div>

    <div class="max-w-5xl mx-auto px-6 relative z-10 text-center">
        <h2 class="text-4xl md:text-6xl font-black text-white mb-8 leading-tight drop-shadow-2xl" data-aos="zoom-in" data-aos-duration="1000">
            Rasakan Kesegarannya Sekarang
        </h2>
        <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto font-light leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Jangan tunda hidup sehat Anda. Pesan Yoghurt Sehati murni dan nikmati kebaikan susu asli.
        </p>
        
        <a href="#produkSection" 
           class="inline-flex items-center gap-4 bg-red-600 text-white px-12 py-5 rounded-full font-bold text-xl shadow-2xl hover:bg-red-700 transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_20px_40px_-10px_rgba(220,38,38,0.6)] group" data-aos="flip-up" data-aos-delay="400">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 group-hover:animate-bounce">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            Belanja Sekarang
        </a>
    </div>
</section>

{{-- Alpine + FontAwesome + AOS --}}
<script src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js" defer></script>
<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100,
            delay: 100,
        });
    });
</script>

@endsection
