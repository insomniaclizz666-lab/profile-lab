@extends('admin.layout')

@section('title', 'Modul Praktikum & Banner')
@section('page_title', 'Kelola Modul Praktikum & Banner Halaman Publik')

@section('admin_content')
<div class="space-y-8">

    <!-- 1. PENGATURAN LARGE HERO BANNER HALAMAN MODUL (SUPERADMIN CMS) -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100 dark:border-slate-800">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 bg-amber-50 dark:bg-amber-950/40 px-2.5 py-1 rounded-full border border-amber-200 dark:border-amber-900/50">
                    CMS Visual Banner
                </span>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mt-1">
                    Pengaturan Large Hero Banner Halaman Modul
                </h3>
                <p class="text-xs text-slate-500">
                    Kustomisasi gambar besar, judul, dan sub-teks pada halaman publik <code>/modul-praktikum</code>.
                </p>
            </div>
            <a href="{{ route('modul.index') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-[#1E3A8A] text-xs font-bold hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-300 transition">
                <span>Lihat Halaman Publik ↗</span>
            </a>
        </div>

        <form action="{{ route('admin.modul.banner.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Preview Banner Image -->
                <div class="lg:col-span-1">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-2">Pratinjau Banner Saat Ini</label>
                    @php
                        $bannerImg = $heroBanner->hero_image_path ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80';
                        if (!str_starts_with($bannerImg, 'http')) {
                            $bannerImg = asset('storage/' . $bannerImg);
                        }
                    @endphp
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs group">
                        <img id="bannerImagePreview" src="{{ $bannerImg }}" alt="Preview Banner" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-slate-950/30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <span class="text-xs text-white font-medium bg-black/60 px-2.5 py-1 rounded-lg">Gambar Aktif</span>
                        </div>
                    </div>
                    <div class="mt-2.5">
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Ganti Berkas Gambar (Max 5MB)</label>
                        <input 
                            type="file" 
                            name="hero_image" 
                            accept="image/*"
                            onchange="previewHeroFile(this)"
                            class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-300"
                        />
                    </div>
                </div>

                <!-- Formulir Teks Banner -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Judul Utama (Headline)</label>
                            <input 
                                type="text" 
                                name="hero_title" 
                                required 
                                value="{{ old('hero_title', $heroBanner->hero_title ?? 'Modul Praktikum & Panduan Riset Terpadu') }}"
                                placeholder="Contoh: Modul Praktikum & Riset Terstandar" 
                                class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Teks Badge / Pill Tagline</label>
                            <input 
                                type="text" 
                                name="hero_badge_text" 
                                value="{{ old('hero_badge_text', $heroBanner->hero_badge_text ?? '15+ Praktikum Aktif') }}"
                                placeholder="Contoh: 15+ Praktikum Aktif Semester Ini" 
                                class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Sub-judul / Deskripsi Banner</label>
                        <textarea 
                            name="hero_subtitle" 
                            rows="2" 
                            placeholder="Deskripsi singkat yang tampil di bawah judul..." 
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >{{ old('hero_subtitle', $heroBanner->hero_subtitle ?? 'Eksplorasi silabus, materi ajar, dan petunjuk praktikum resmi Laboratorium Sistem Informasi UTM per mata kuliah.') }}</textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 py-2.5 px-6 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#1E3A8A] hover:bg-[#1E40AF] shadow-md shadow-blue-900/10 transition active:scale-95">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Banner Halaman</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- 2. UPLOAD MODUL BARU KE PRIVATE STORAGE -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="pb-3 mb-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Unggah Modul Praktikum Baru</h3>
                <p class="text-xs text-slate-500">Berkas disimpan ke private disk dan disajikan secara aman tanpa fitur unduh untuk publik.</p>
            </div>
            <span class="text-xs text-amber-600 font-semibold bg-amber-50 dark:bg-amber-950/40 px-2.5 py-1 rounded-lg">
                🔒 Private Storage Protected
            </span>
        </div>

        <form action="{{ route('admin.modul.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Mata Kuliah -->
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Mata Kuliah Praktikum</label>
                    <select name="mata_kuliah_id" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                        <option value="">Pilih Mata Kuliah...</option>
                        @foreach($mataKuliah as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->nama }} (Sem {{ $mk->semester }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Urutan Modul -->
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Nomor / Urutan Modul</label>
                    <input type="number" name="urutan" min="1" value="1" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                </div>

                <!-- Judul Modul -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Judul / Nama Materi Modul</label>
                    <input type="text" name="judul" required placeholder="Contoh: Modul 02: Relational Database & DDL" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Versi -->
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Versi Rilis</label>
                    <input type="text" name="versi" value="1.0" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                </div>

                <!-- Berkas PDF -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Berkas Dokumen (Hanya PDF, Max 25MB)</label>
                    <input type="file" name="file_modul" accept="application/pdf" required class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-300">
                </div>

                <!-- Tombol Submit -->
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition active:scale-95">
                        + Unggah Modul Praktikum
                    </button>
                </div>
            </div>

            <!-- Ringkasan Singkat -->
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Ringkasan Materi / Silabus (Opsional)</label>
                <input type="text" name="ringkasan" placeholder="Penjelasan singkat pokok bahasan pada modul ini..." class="w-full px-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
            </div>
        </form>
    </div>

    <!-- 3. TABEL DAFTAR MODUL PRAKTIKUM -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Daftar Seluruh Modul Praktikum</h3>
            <span class="text-xs text-slate-500">Total: <strong>{{ $modulList->total() }}</strong> berkas</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">Mata Kuliah & Lab</th>
                        <th class="py-4 px-6">No. Modul & Judul</th>
                        <th class="py-4 px-6">Versi</th>
                        <th class="py-4 px-6">Status & Views</th>
                        <th class="py-4 px-6">Tanggal Upload</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                    @forelse($modulList as $m)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-900 dark:text-white">{{ $m->mataKuliah->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $m->mataKuliah->ruangLab->nama_ruang ?? 'Lab SI' }} (Semester {{ $m->mataKuliah->semester ?? '-' }})</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-bold mr-1">
                                    Modul {{ $m->urutan ?? 1 }}
                                </span>
                                <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $m->judul }}</span>
                                @if($m->ringkasan)
                                    <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $m->ringkasan }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-xs font-mono font-medium text-slate-700 dark:text-slate-300">
                                    v{{ $m->versi }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold {{ $m->is_published ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-slate-100 text-slate-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $m->is_published ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $m->is_published ? 'Published' : 'Draft' }}
                                </span>
                                <span class="text-slate-400 block mt-1">👁️ {{ $m->total_views ?? 0 }} views</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-500">
                                {{ $m->created_at ? $m->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        onclick="bukaModalEditModul({{ json_encode($m) }})"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-amber-500/10 text-amber-600 hover:bg-amber-500/20 transition">
                                        Edit
                                    </button>
                                    <a href="{{ route('modul.stream', $m) }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-200 transition" title="Test Stream Reader">
                                        Uji Stream
                                    </a>
                                    <form action="{{ route('admin.modul.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus modul praktikum ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-100 hover:bg-red-200 text-red-700 dark:bg-red-900/30 dark:text-red-300 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-slate-400">
                                Belum ada berkas modul praktikum.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">
            {{ $modulList->links() }}
        </div>
    </div>
</div>

<!-- Modal Edit Modul -->
<div id="modalEditModul" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
    <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 dark:text-white text-sm">Edit Modul Praktikum</h3>
            <button type="button" onclick="document.getElementById('modalEditModul').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>

        <form id="formEditModul" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Mata Kuliah Praktikum</label>
                <select id="edit_modul_mk_id" name="mata_kuliah_id" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                    @foreach($mataKuliah as $mk)
                        <option value="{{ $mk->id }}">{{ $mk->nama }} (Sem {{ $mk->semester }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Nomor / Urutan</label>
                    <input type="number" id="edit_modul_urutan" name="urutan" min="1" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Versi</label>
                    <input type="text" id="edit_modul_versi" name="versi" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Judul / Nama Modul</label>
                <input type="text" id="edit_modul_judul" name="judul" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Ringkasan / Silabus Ringkas</label>
                <input type="text" id="edit_modul_ringkasan" name="ringkasan" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-500 mb-1">Ganti Berkas PDF (Opsional)</label>
                <input type="file" name="file_modul" accept="application/pdf" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-2 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengganti file PDF.</p>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" id="edit_modul_is_published" name="is_published" value="1" class="rounded text-blue-600 focus:ring-blue-500">
                <label for="edit_modul_is_published" class="text-xs font-semibold text-slate-700 dark:text-slate-300">Publikasikan modul di halaman web</label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                <button type="button" onclick="document.getElementById('modalEditModul').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewHeroFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('bannerImagePreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function bukaModalEditModul(modul) {
    const form = document.getElementById('formEditModul');
    form.action = "{{ url('/admin/modul') }}/" + modul.id;
    document.getElementById('edit_modul_mk_id').value = modul.mata_kuliah_id;
    document.getElementById('edit_modul_urutan').value = modul.urutan || 1;
    document.getElementById('edit_modul_judul').value = modul.judul || '';
    document.getElementById('edit_modul_versi').value = modul.versi || '1.0';
    document.getElementById('edit_modul_ringkasan').value = modul.ringkasan || '';
    document.getElementById('edit_modul_is_published').checked = modul.is_published ? true : false;
    document.getElementById('modalEditModul').classList.remove('hidden');
}
</script>
@endsection
