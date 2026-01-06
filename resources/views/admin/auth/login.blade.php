<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Admin | Yoghurt Sehati</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        html, body { height: 100%; }
    </style>
</head>

<body class="bg-[#FFF9F5] min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md px-4">
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-red-100">

            <!-- Header -->
            <div class="p-6 sm:p-8">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="h-12 w-12 rounded-full bg-red-600 flex items-center justify-center shadow">
                        <!-- icon -->
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 5v5l4 2-.8 1.6L11 13V7h2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-[#1F1F1F]">
                            Admin Yoghurt Sehati
                        </h1>
                        <p class="text-sm text-gray-500">
                            Login untuk mengelola produk yoghurt
                        </p>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email Admin
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg bg-white text-sm
                                   focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        />
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg bg-white text-sm
                                   focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        />
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2
                                   bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold shadow transition"
                        >
                            Masuk ke Admin Panel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer kecil -->
            <div class="bg-[#FFF3EE] text-center py-3 text-xs text-gray-500">
                © 2026 Yoghurt Sehati — Admin System
            </div>

        </div>
    </div>

</body>
</html>
