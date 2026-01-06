<style>
    .nav-link {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .nav-link:active {
        transform: scale(0.95);
    }
    .navbar-scrolled {
        background-color: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    /* Hamburger Animation */
    .hamburger-line { 
        display: block; 
        transition: all 0.3s ease-in-out; 
        transform-origin: center; 
    }
    /* Active State: Form X */
    #mobile-menu-button.active .line-1 { transform: translateY(9px) rotate(45deg); }
    #mobile-menu-button.active .line-2 { opacity: 0; transform: translateX(10px); }
    #mobile-menu-button.active .line-3 { transform: translateY(-9px) rotate(-45deg); }

    /* Mobile Menu Animation */
    #mobile-menu {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        max-height: 0;
        opacity: 0;
        overflow: hidden;
    }
    #mobile-menu.open {
        max-height: 400px;
        opacity: 1;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    
    .mobile-nav-link {
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.3s ease-out;
    }
    #mobile-menu.open .mobile-nav-link {
        opacity: 1;
        transform: translateY(0);
    }
    /* Stagger Delays */
    #mobile-menu.open .mobile-nav-link:nth-child(1) { transition-delay: 0.1s; }
    #mobile-menu.open .mobile-nav-link:nth-child(2) { transition-delay: 0.15s; }
    #mobile-menu.open .mobile-nav-link:nth-child(3) { transition-delay: 0.2s; }
    #mobile-menu.open .mobile-nav-link:nth-child(4) { transition-delay: 0.25s; }
</style>

{{-- NAVBAR: TRANSPARENT HERO -> WHITE SCROLLED --}}
<nav id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <div class="flex items-center self-start -mt-3">
                <a href="/" class="relative flex items-center group">
                    <img id="nav-logo-img" src="/images/logo_yohurt.png" alt="Yoghurt Sehati" 
                         class="h-28 w-auto object-contain transition-all duration-300 filter drop-shadow-md group-hover:scale-105">
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ request()->is('/') ? '#home' : '/#home' }}"
                    class="nav-link text-sm font-medium tracking-widest uppercase transition-colors duration-300
                    {{ request()->is('/') ? 'text-white/90 hover:text-white' : 'text-white/90 hover:text-white' }}">
                    Home
                </a>

                <a href="{{ request()->is('/') ? '#produkSection' : '/#produkSection' }}" 
                   class="nav-link text-sm font-medium tracking-widest uppercase text-white/90 hover:text-white transition-colors duration-300">
                    Produk
                </a>

                <a href="{{ request()->is('/') ? '#tentangSection' : '/#tentangSection' }}" 
                   class="nav-link text-sm font-medium tracking-widest uppercase text-white/90 hover:text-white transition-colors duration-300">
                    Tentang
                </a>

                <a href="{{ request()->is('/') ? '#faqSection' : '/#faqSection' }}" 
                   class="nav-link text-sm font-medium tracking-widest uppercase text-white/90 hover:text-white transition-colors duration-300">
                    FAQ
                </a>
            </div>

            <!-- Mobile Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button"
                    class="p-2 rounded-xl text-white hover:bg-white/10 transition-colors duration-300 focus:outline-none" aria-label="Toggle Menu">
                    <div class="w-6 h-5 flex flex-col justify-between overflow-hidden relative">
                        <span class="hamburger-line line-1 w-full h-0.5 bg-current rounded-full"></span>
                        <span class="hamburger-line line-2 w-full h-0.5 bg-current rounded-full"></span>
                        <span class="hamburger-line line-3 w-full h-0.5 bg-current rounded-full"></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden bg-white shadow-xl">
        <div class="px-6 py-4 space-y-2">
            <a href="{{ request()->is('/') ? '#home' : '/#home' }}"
                class="nav-link mobile-nav-link block py-3 text-sm font-medium tracking-widest uppercase text-gray-800 hover:text-red-600">
                Home
            </a>

            <a href="{{ request()->is('/') ? '#produkSection' : '/#produkSection' }}"
                class="nav-link mobile-nav-link block py-3 text-sm font-medium tracking-widest uppercase text-gray-800 hover:text-red-600 border-t border-gray-100">
                Produk
            </a>

            <a href="{{ request()->is('/') ? '#tentangSection' : '/#tentangSection' }}"
                class="nav-link mobile-nav-link block py-3 text-sm font-medium tracking-widest uppercase text-gray-800 hover:text-red-600 border-t border-gray-100">
                Tentang
            </a>

            <a href="{{ request()->is('/') ? '#faqSection' : '/#faqSection' }}"
                class="nav-link mobile-nav-link block py-3 text-sm font-medium tracking-widest uppercase text-gray-800 hover:text-red-600 border-t border-gray-100">
                FAQ
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            const navbar = document.getElementById('main-navbar');
            const navLinks = document.querySelectorAll('.hidden.md\\:flex .nav-link');
            
            // --- Mobile Menu Toggle ---
            if (btn && menu) {
                btn.addEventListener('click', () => {
                    menu.classList.toggle('open');
                    btn.classList.toggle('active');
                });
            }

            // --- Navbar Scroll Logic ---
            function handleScroll() {
                const shouldBeScrolled = window.scrollY > 100;

                if (shouldBeScrolled) {
                    // SCROLLED STATE (White Background) or INTERNAL PAGE
                    navbar.classList.add('navbar-scrolled');
                    
                    // Mobile Button Icon: Dark
                    btn.classList.remove('text-white', 'hover:bg-white/10');
                    btn.classList.add('text-gray-900', 'hover:bg-gray-100');

                    // Desktop Links: Dark Gray with Red Hover
                    navLinks.forEach(link => {
                        link.classList.remove('text-white', 'text-white/90', 'hover:text-white', 'hover:text-gray-200');
                        link.classList.add('text-gray-700', 'hover:text-red-600');
                    });

                } else {
                    // HERO STATE (Transparent Background) - ONLY ON HOME TOP
                    navbar.classList.remove('navbar-scrolled');
                    
                     // Mobile Button Icon: White
                    btn.classList.remove('text-gray-900', 'hover:bg-gray-100');
                    btn.classList.add('text-white', 'hover:bg-white/10');

                    // Desktop Links: White with White Hover
                    navLinks.forEach(link => {
                        link.classList.remove('text-gray-700', 'hover:text-red-600');
                        link.classList.add('text-white', 'hover:text-gray-200');
                    });
                }
                
                // --- SCROLL SPY: Aktifkan Link Berdasarkan Section ---
                updateActiveLink();
            }

            window.addEventListener('scroll', handleScroll);
            handleScroll(); // Init check
            
            // --- SCROLL SPY FUNCTION ---
            function updateActiveLink() {
                // SKIP scroll spy di halaman detail produk
                if (window.location.pathname.includes('/produk/')) {
                    // Di halaman detail produk, jangan ada yang bold merah
                    const allNavLinks = document.querySelectorAll('.nav-link');
                    allNavLinks.forEach(link => {
                        link.classList.remove('!font-bold', '!text-red-600');
                        
                        // Restore normal color
                        if (window.scrollY > 100) {
                            if (link.closest('.md\\:flex')) {
                                link.classList.add('text-gray-700');
                            } else {
                                link.classList.add('text-gray-800');
                            }
                        } else {
                            if (link.closest('.md\\:flex')) {
                                link.classList.add('text-white/90');
                            }
                        }
                    });
                    return; // Stop function
                }
                
                const sections = [
                    { id: 'faqSection', href: '#faqSection' },
                    { id: 'tentangSection', href: '#tentangSection' },
                    { id: 'produkSection', href: '#produkSection' },
                    { id: 'home', href: '#home' }
                ];
                
                let currentSection = '#home'; // Default
                const scrollPosition = window.scrollY + 200; // Offset untuk navbar
                
                // Cari section yang sedang terlihat (dari paling bawah ke atas)
                for (const section of sections) {
                    const element = document.getElementById(section.id);
                    if (element) {
                        const offsetTop = element.offsetTop;
                        
                        if (scrollPosition >= offsetTop) {
                            currentSection = section.href;
                            break; // Stop saat ketemu section pertama
                        }
                    }
                }
                
                // Update active state pada semua nav links
                const allNavLinks = document.querySelectorAll('.nav-link');
                allNavLinks.forEach(link => {
                    const href = link.getAttribute('href');
                    const isActive = href && (href.endsWith(currentSection) || href === currentSection);
                    
                    if (isActive) {
                        // ACTIVE: Bold + Red
                        link.classList.add('!font-bold', '!text-red-600');
                        link.classList.remove('text-white', 'text-white/90', 'text-gray-700', 'text-gray-800');
                    } else {
                        // INACTIVE: Remove bold & red
                        link.classList.remove('!font-bold', '!text-red-600');
                        
                        // Restore original colors based on scroll state
                        if (window.scrollY > 100) {
                            // Scrolled state
                            if (link.closest('.md\\:flex')) { // Desktop
                                link.classList.add('text-gray-700');
                                link.classList.remove('text-white', 'text-white/90');
                            } else { // Mobile
                                link.classList.add('text-gray-800');
                            }
                        } else {
                            // Hero state
                            if (link.closest('.md\\:flex')) { // Desktop
                                link.classList.add('text-white/90');
                                link.classList.remove('text-gray-700');
                            }
                        }
                    }
                });
            }

            // Mobile menu closes on link click
            const mobileLinks = menu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    menu.classList.remove('open');
                    btn.classList.remove('active');
                });
            });

            navLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (href.startsWith('#')) {
                        e.preventDefault();
                        const target = document.getElementById(href.substring(1));
                        if (target) {
                            window.scrollTo({
                                top: target.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
        });
    </script>
</nav>
