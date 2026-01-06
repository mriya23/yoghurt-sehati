@extends('admin.layouts.app')
@section('title', 'Profil Saya')
@section('content')

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
        <p class="text-gray-600 mt-2 text-lg">Kelola informasi akun dan keamanan Anda.</p>
    </div>

    <!-- Update Profile Form -->
    <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-8 mb-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Informasi Pribadi</h2>
            <span class="px-4 py-1.5 rounded-full text-sm font-bold bg-red-50 text-red-600 border border-red-100">
                {{ ucfirst($user->role ?? 'Admin') }}
            </span>
        </div>

        <form action="{{ route('admin.profile.info') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                     <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                     <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-3.5 rounded-xl border border-gray-200 shadow-sm focus:border-red-500 focus:ring-red-500 text-gray-900 font-medium text-lg transition-all bg-gray-50 focus:bg-white placeholder-gray-400" required>
                </div>
                <div>
                     <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                     <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            class="w-full px-4 py-3.5 rounded-xl border border-gray-200 shadow-sm focus:border-red-500 focus:ring-red-500 text-gray-900 font-medium text-lg transition-all bg-gray-50 focus:bg-white placeholder-gray-400" required>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password Form -->
    <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Keamanan & Password</h2>
        
        <form action="{{ route('admin.profile.password') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="max-w-4xl space-y-8">
                <div>
                    <label for="current_password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" 
                           class="w-full max-w-lg px-4 py-3.5 rounded-xl border border-gray-200 shadow-sm focus:border-red-500 focus:ring-red-500 text-lg transition-all bg-gray-50 focus:bg-white placeholder-gray-400" 
                           placeholder="Masukkan password lama Anda" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" 
                               class="w-full px-4 py-3.5 rounded-xl border border-gray-200 shadow-sm focus:border-red-500 focus:ring-red-500 text-lg transition-all bg-gray-50 focus:bg-white placeholder-gray-400" 
                               placeholder="Buat password baru" required oninput="checkStrength()">
                        
                        <!-- Strength Meter -->
                        <div class="mt-3 bg-gray-100 rounded-full h-1.5 overflow-hidden w-full flex opacity-0 transition-opacity duration-300" id="strength-container">
                            <div class="h-full transition-all duration-500 ease-out" id="strength-bar" style="width: 0%"></div>
                        </div>
                        <div class="flex justify-between items-center mt-2 opacity-0 transition-opacity duration-300" id="strength-label-container">
                            <span class="text-xs font-bold text-gray-500" id="strength-text">Lemah</span>
                            <span class="text-xs text-gray-400">Min. 8 karakter</span>
                        </div>
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                               class="w-full px-4 py-3.5 rounded-xl border border-gray-200 shadow-sm focus:border-red-500 focus:ring-red-500 text-lg transition-all bg-gray-50 focus:bg-white placeholder-gray-400" 
                               placeholder="Ulangi password baru" required>
                    </div>
                </div>

                <div class="pt-4 flex justify-end border-t border-gray-50 mt-8">
                    <button type="submit" class="px-8 py-3 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all shadow-lg hover:shadow-xl shadow-red-200 transform hover:-translate-y-0.5">
                        Update Password
                    </button>
                </div>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    function checkStrength() {
        const input = document.getElementById('new_password');
        const container = document.getElementById('strength-container');
        const labelContainer = document.getElementById('strength-label-container');
        const bar = document.getElementById('strength-bar');
        const text = document.getElementById('strength-text');
        const val = input.value;

        if (val.length > 0) {
            container.classList.remove('opacity-0');
            labelContainer.classList.remove('opacity-0');
        } else {
            container.classList.add('opacity-0');
            labelContainer.classList.add('opacity-0');
            return;
        }

        let score = 0;
        if (val.length >= 8) score += 20;
        if (val.length >= 12) score += 10;
        if (val.match(/[A-Z]/)) score += 20;
        if (val.match(/[0-9]/)) score += 20;
        if (val.match(/[^A-Za-z0-9]/)) score += 30;

        let color = 'bg-red-500';
        let status = 'Lemah';
        let width = Math.min(score, 100);

        if (score > 40) {
            color = 'bg-yellow-500';
            status = 'Cukup';
        }
        if (score > 70) {
            color = 'bg-green-500';
            status = 'Kuat';
        }
        if (score > 90) {
            color = 'bg-green-600';
            status = 'Sangat Kuat';
        }

        bar.className = `h-full transition-all duration-500 ease-out ${color}`;
        bar.style.width = `${width}%`;
        
        text.innerText = status;
        text.className = `text-xs font-bold transition-colors ${color.replace('bg-', 'text-')}`;
    }
</script>
@endpush