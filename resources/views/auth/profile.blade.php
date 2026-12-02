@extends('layouts.app')

@section('content')
<main class="w-full min-h-[85vh] bg-[#FAF6EB] py-12 px-4 sm:px-6 lg:px-8 text-[#2E3D1F]">
    <div class="max-w-2xl mx-auto space-y-6">

        <!-- Header -->
        <div class="bg-[#172B4D] text-white rounded-3xl p-6 sm:p-8 shadow-lg border border-[#7BA68D]/35 flex flex-col sm:flex-row items-center gap-5">
            @if($user->avatar)
                <img src="{{ str_starts_with($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-2xl object-cover border-2 border-[#F28C28] shrink-0">
            @else
                <div class="w-20 h-20 rounded-2xl bg-[#0F1E38] border-2 border-[#F28C28] flex items-center justify-center text-2xl font-extrabold text-[#F4E6C1] shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div class="text-center sm:text-left">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#F4E6C1]/20 text-[#F4E6C1] text-[10px] font-bold uppercase tracking-wider">
                    Pengaturan Akun User
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold mt-1">{{ $user->name }}</h1>
                <p class="text-xs sm:text-sm text-[#F4E6C1]/85">
                    {{ $user->username ? '@' . $user->username : ($user->email ?? 'Akun Civitas Lab SI') }} • NIM/NIP: {{ $user->nim_nip ?? '-' }}
                </p>
            </div>
            <div class="sm:ml-auto">
                <a href="{{ route('komunitas') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white text-xs font-bold transition">
                    Ke Forum Komunitas
                </a>
            </div>
        </div>

        <!-- Form Pengaturan -->
        <div class="bg-[#FFFDF7] rounded-3xl border border-[#7BA68D]/40 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg font-extrabold text-[#172B4D] mb-1">Informasi Profil &amp; Keamanan</h2>
            <p class="text-xs text-[#2E3D1F]/70 mb-6">Perbarui nama, NIM, username, foto profil, atau kata sandi Anda.</p>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prof_name" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">Nama Lengkap <span class="text-rose-600">*</span></label>
                        <input id="prof_name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]">
                        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="prof_nim" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">NIM / NIP <span class="text-rose-600">*</span></label>
                        <input id="prof_nim" name="nim_nip" type="text" required value="{{ old('nim_nip', $user->nim_nip) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]">
                        @error('nim_nip') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prof_username" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">Username <span class="text-rose-600">*</span></label>
                        <input id="prof_username" name="username" type="text" required value="{{ old('username', $user->username) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]">
                        @error('username') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="prof_telp" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">No. WhatsApp (Opsional)</label>
                        <input id="prof_telp" name="no_telp" type="text" value="{{ old('no_telp', $user->no_telp) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]"
                            placeholder="08xxxxxxxxxx">
                        @error('no_telp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="prof_email" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">Email (Opsional)</label>
                    <input id="prof_email" name="email" type="email" value="{{ old('email', $user->email) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]"
                        placeholder="email@student.trunojoyo.ac.id">
                    @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="prof_avatar" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">Foto Profil (Opsional)</label>
                    <input id="prof_avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp"
                        class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#F4E6C1] file:text-[#172B4D] hover:file:bg-[#F28C28]/20">
                    @error('avatar') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 border-t border-[#7BA68D]/25 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prof_pass" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">Kata Sandi Baru (Opsional)</label>
                        <input id="prof_pass" name="password" type="password"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]"
                            placeholder="Kosongkan jika tidak diganti">
                        @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="prof_pass_conf" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1">Konfirmasi Kata Sandi</label>
                        <input id="prof_pass_conf" name="password_confirmation" type="password"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm text-[#2E3D1F] focus:outline-none focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]"
                            placeholder="Ulangi kata sandi baru">
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs sm:text-sm font-bold shadow-sm transition active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
@endsection
