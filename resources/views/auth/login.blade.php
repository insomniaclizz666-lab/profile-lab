@extends('layouts.app')

@section('content')
<main class="w-full min-h-screen bg-gradient-to-b from-[#172B4D] via-[#0F1E38] to-[#FAF6EB] flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-[#FFFDF7] p-8 sm:p-10 rounded-3xl shadow-2xl border border-[#7BA68D]/40 relative overflow-hidden">
        
        <!-- Header Branding -->
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-[#172B4D] border border-[#7BA68D]/40 text-[#F4E6C1] mb-4 shadow-xs">
                <img src="{{ asset('logo_si_ai.jpg') }}" alt="Logo SI UTM" class="w-12 h-12 rounded-xl object-cover">
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172B4D] tracking-tight">
                Masuk ke Sistem
            </h1>
            <p class="mt-2 text-xs sm:text-sm text-[#2E3D1F]/75 leading-relaxed max-w-xs mx-auto">
                Satu pintu masuk untuk Mahasiswa (Komunitas & Peminjaman) serta Pengelola / Laboran SI.
            </p>
        </div>

        <!-- Tab Switcher: Mahasiswa / User vs Pengelola Lab -->
        <div class="mt-6 grid grid-cols-2 gap-1.5 p-1 bg-[#F4E6C1]/70 rounded-xl border border-[#7BA68D]/40 text-xs font-bold">
            <button type="button" id="loginModeUserBtn" onclick="switchLoginMode('user')" class="py-2 rounded-lg bg-[#172B4D] text-white shadow-xs transition">
                Mahasiswa / User
            </button>
            <button type="button" id="loginModeAdminBtn" onclick="switchLoginMode('admin')" class="py-2 rounded-lg text-[#2E3D1F] hover:text-[#172B4D] transition">
                Pengelola / Laboran
            </button>
        </div>

        @if(session('error'))
            <div class="mt-5 p-4 rounded-2xl bg-rose-50 text-rose-700 text-xs font-semibold border border-rose-200 flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form class="mt-6 space-y-4" action="{{ route('login') }}" method="POST">
            @csrf

            <div>
                <label for="login" id="loginLabelText" class="block text-xs font-bold uppercase tracking-wider text-[#172B4D] mb-1.5">
                    Username atau Email <span class="text-rose-600">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7BA68D]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </span>
                    <input id="login" name="login" type="text" autocomplete="username" required value="{{ old('login', old('email')) }}"
                        class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-[#7BA68D]/50 bg-white focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition text-[#2E3D1F] placeholder-[#2E3D1F]/40"
                        placeholder="contoh: budi_si23">
                </div>
                @error('login')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#172B4D] mb-1.5">
                    Kata Sandi <span class="text-rose-600">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7BA68D]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-[#7BA68D]/50 bg-white focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition text-[#2E3D1F] placeholder-[#2E3D1F]/40"
                        placeholder="••••••••">
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input id="remember" name="remember" type="checkbox"
                        class="w-4 h-4 rounded text-[#172B4D] focus:ring-[#172B4D] border-[#7BA68D]/60 cursor-pointer">
                    <span class="text-[#2E3D1F]/80">Ingat sesi saya</span>
                </label>
                <span class="text-[11px] text-[#2E3D1F]/60">Hubungi Laboran jika lupa akun</span>
            </div>

            <div class="pt-2">
                <button type="submit" id="loginSubmitBtn"
                    class="w-full py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#172B4D] hover:bg-[#0F1E38] shadow-md shadow-[#172B4D]/20 hover:shadow-lg transition-all active:scale-[0.98]">
                    Masuk ke Sistem
                </button>
            </div>
        </form>

        <!-- Register CTA (User / Mahasiswa) -->
        <div id="userRegisterNotice" class="mt-6 pt-5 border-t border-[#7BA68D]/30 text-center space-y-3">
            <p class="text-xs text-[#2E3D1F]/80">
                Belum punya akun mahasiswa? Daftar dulu sebelum masuk sistem Lab SI:
            </p>
            <a href="{{ route('register') }}"
               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-[#F28C28] hover:bg-[#dc7a19] shadow-sm transition active:scale-95">
                Daftar Akun Baru (Nama, NIM, Username)
            </a>
        </div>

        <!-- Info Box Pengelola (tampil saat tab Pengelola dipilih) -->
        <div id="adminInfoNotice" class="hidden mt-6 pt-5 border-t border-[#7BA68D]/30">
            <div class="bg-[#F4E6C1]/60 rounded-2xl p-3.5 border border-[#7BA68D]/40 text-left">
                <p class="text-xs font-bold text-[#172B4D] flex items-center gap-1.5 mb-1">
                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Akses Pengelola & Superadmin</span>
                </p>
                <p class="text-[11px] text-[#2E3D1F]/80 leading-relaxed">
                    Setelah masuk dengan akun Laboran/Superadmin, Anda akan otomatis diarahkan ke Dashboard Admin untuk mengelola jadwal, inventaris, dan moderasi.
                </p>
            </div>
        </div>

    </div>
</main>

<script>
function switchLoginMode(mode) {
    const userBtn = document.getElementById('loginModeUserBtn');
    const adminBtn = document.getElementById('loginModeAdminBtn');
    const loginInput = document.getElementById('login');
    const labelText = document.getElementById('loginLabelText');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const userNotice = document.getElementById('userRegisterNotice');
    const adminNotice = document.getElementById('adminInfoNotice');

    if (mode === 'admin') {
        adminBtn.className = 'py-2 rounded-lg bg-[#172B4D] text-white shadow-xs transition';
        userBtn.className = 'py-2 rounded-lg text-[#2E3D1F] hover:text-[#172B4D] transition';
        labelText.innerHTML = 'Email atau Username Pengelola <span class="text-rose-600">*</span>';
        loginInput.placeholder = 'laboran@utm.ac.id';
        submitBtn.textContent = 'Masuk ke Dashboard Pengelola';
        userNotice.classList.add('hidden');
        adminNotice.classList.remove('hidden');
    } else {
        userBtn.className = 'py-2 rounded-lg bg-[#172B4D] text-white shadow-xs transition';
        adminBtn.className = 'py-2 rounded-lg text-[#2E3D1F] hover:text-[#172B4D] transition';
        labelText.innerHTML = 'Username atau Email <span class="text-rose-600">*</span>';
        loginInput.placeholder = 'contoh: budi_si23';
        submitBtn.textContent = 'Masuk ke Sistem';
        userNotice.classList.remove('hidden');
        adminNotice.classList.add('hidden');
    }
}
</script>
@endsection
