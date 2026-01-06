<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel - Yoghurt Sehati')</title>

    <!-- Google Fonts: Inter for Modern UI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="/css/app.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Hamburger Animation */
        .hamburger-line { transition: all 0.3s ease-in-out; transform-origin: left center; }
        #sidebar-toggle.active .line-1 { transform: rotate(45deg) translateY(-2px); width: 1.25rem; }
        #sidebar-toggle.active .line-2 { opacity: 0; transform: translateX(100%); width: 0; }
        #sidebar-toggle.active .line-3 { transform: rotate(-45deg) translateY(2px); width: 1.25rem; }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    {{-- Navbar --}}
    @include('admin.layouts.navbar')

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        @include('admin.layouts.sidebar')

        {{-- Mobile Backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-900/20 z-20 hidden md:hidden backdrop-blur-sm transition-all"></div>

        {{-- Main Content --}}
        <main class="flex-1 p-6 md:p-8 lg:p-10 md:ml-64 w-full pt-4">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Sidebar toggle
            var btn = document.getElementById('sidebar-toggle');
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            
            if (btn && sidebar) {
                btn.addEventListener('click', function () {
                    sidebar.classList.toggle('-translate-x-full');
                    if(backdrop) backdrop.classList.toggle('hidden');
                    btn.classList.toggle('active');
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    if (btn) btn.classList.remove('active');
                });
            }

            // Delete confirmation
            document.body.addEventListener('submit', function (e) {
                var form = e.target;
                if (form.matches('.confirm-delete')) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: 'Data yang dihapus tidak dapat dikembalikan.',
                        icon: 'warning',
                        iconColor: '#EF4444',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#E5E7EB',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        cancelButtonColor: '#374151',
                        customClass: {
                            popup: 'rounded-2xl shadow-xl border border-gray-100',
                            title: 'text-xl font-bold text-gray-900',
                            confirmButton: 'font-medium rounded-xl',
                            cancelButton: 'text-gray-700 font-medium rounded-xl'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                }
            });

            // Image preview
            document.querySelectorAll('input.image-input[type=file]').forEach(input => {
                input.addEventListener('change', function () {
                    const target = document.getElementById(input.dataset.previewTarget);
                    if (!target) return;

                    target.innerHTML = '';
                    Array.from(input.files).forEach(file => {
                        const reader = new FileReader();
                        reader.onload = e => {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'h-24 w-24 object-cover rounded-xl mr-2 inline-block border border-gray-200 shadow-sm';
                            target.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    });
                });
            });

        });
    </script>
    
    {{-- SweetAlert Flash --}}
    @if(session('success') || session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                },
                customClass: { popup: 'rounded-xl' }
            })
            Toast.fire({ icon: 'success', title: {!! json_encode(session('success')) !!} })
            @endif

            @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Ops!',
                text: {!! json_encode(session('error')) !!},
                customClass: { popup: 'rounded-2xl' }
            });
            @endif
        });
    </script>
    @endif


    
    @stack('scripts')
</body>
</html>
