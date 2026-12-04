@extends('admin.layout')

@section('title', 'Jadwal Kelas Rutin')
@section('page_title', 'Kelola Jadwal Kelas & Jam Rutin Mingguan')

@section('admin_content')
<div class="space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Jadwal Rutin</div>
            <div class="text-2xl font-extrabold text-[#1E3A8A] mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-4">
            <div class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Aktif Mengunci Kalender</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['aktif'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Nonaktif / Dijeda</div>
            <div class="text-2xl font-extrabold text-slate-600 mt-1">{{ $stats['nonaktif'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-4">
            <div class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">MK Praktikum Aktif</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['praktikum_aktif'] }}</div>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="bg-[#EEF5FF] border border-blue-200 rounded-2xl p-4 flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-[#1E3A8A] text-white flex items-center justify-center shrink-0 mt-0.5">
            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="text-xs text-slate-700 leading-relaxed">
            <p class="font-bold text-[#1E3A8A] text-sm">Cara Kerja Jadwal Kelas Rutin Mingguan</p>
            <p class="mt-0.5">
                Setiap jadwal yang ditambahkan dan berstatus <strong>Aktif</strong> akan <strong>berulang otomatis setiap minggu</strong> pada hari &amp; rentang jam yang dipilih (contoh: setiap Senin jam <code>07:30 - 09:00</code>). Sesi peminjaman di kalender publik yang bersinggungan dengan jam tersebut otomatis terkunci (tidak bisa dipinjam).
            </p>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 text-xs space-y-1">
            <p class="font-bold">Periksa kembali input formulir:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Grid Utama: Form Tambah + Tabel Jadwal Rutin -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        <!-- Kiri (5 cols): Form Tambah Jadwal Rutin -->
        <div class="xl:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <h3 class="text-sm font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#1E3A8A] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </span>
                Tambah Jadwal Kelas / Jam Rutin
            </h3>

            <form action="{{ route('admin.jadwalRutin.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Laboratorium</label>
                    <select name="ruang_lab_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A]">
                        <option value="">— Semua Ruang Lab —</option>
                        @foreach($ruangLabs as $lab)
                            <option value="{{ $lab->id }}" {{ old('ruang_lab_id') == $lab->id ? 'selected' : '' }}>
                                Lab {{ $lab->kode }} — {{ $lab->nama_ruang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelas / Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_jadwal" value="{{ old('nama_jadwal') }}" required
                        placeholder="Contoh: Kelas Pagi — Pemrograman Web"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A] placeholder:text-slate-400">
                </div>

                <!-- Pilihan Hari (Bisa Multi-Hari) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Hari (Berulang Tiap Minggu) <span class="text-rose-500">*</span></label>
                        <button type="button" onclick="pilihHariKerja()" class="text-[11px] font-semibold text-[#1E3A8A] hover:underline">
                            Pilih Sen–Jum
                        </button>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hariItem)
                            <label class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50/60 cursor-pointer text-xs font-medium text-slate-700 transition">
                                <input type="checkbox" name="hari[]" value="{{ $hariItem }}"
                                    class="hari-checkbox rounded border-slate-300 text-[#1E3A8A] focus:ring-[#1E3A8A]"
                                    {{ is_array(old('hari')) && in_array($hariItem, old('hari')) ? 'checked' : '' }}>
                                <span>{{ $hariItem }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Preset Jam Cepat -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Preset Jam Cepat</label>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="setJamPreset('07:00', '09:30')" class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-semibold transition">
                            Pagi (07:00–09:30)
                        </button>
                        <button type="button" onclick="setJamPreset('09:30', '12:00')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">
                            Pagi–Siang (09:30–12:00)
                        </button>
                        <button type="button" onclick="setJamPreset('12:35', '15:05')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">
                            Siang (12:35–15:05)
                        </button>
                        <button type="button" onclick="setJamPreset('15:05', '17:35')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition">
                            Sore (15:05–17:35)
                        </button>
                        <button type="button" onclick="setJamPreset('07:00', '17:35')" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 text-[11px] font-semibold transition">
                            Weekend Full (07:00–17:35)
                        </button>
                    </div>
                </div>

                <!-- Jam Mulai & Jam Selesai -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai <span class="text-rose-500">*</span></label>
                        <input type="time" id="inputJamMulai" name="jam_mulai" value="{{ old('jam_mulai', '07:30') }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai <span class="text-rose-500">*</span></label>
                        <input type="time" id="inputJamSelesai" name="jam_selesai" value="{{ old('jam_selesai', '09:00') }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Dosen / Penanggung Jawab (Opsional)</label>
                    <input type="text" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}"
                        placeholder="Contoh: Dosen Pengampu / Koordinator Asisten"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A] placeholder:text-slate-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Tambahan (Opsional)</label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                        placeholder="Contoh: Semester Ganjil 2026/2027"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A] placeholder:text-slate-400">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1E3A8A] hover:bg-[#172554] text-white text-xs font-bold shadow-sm transition active:scale-95 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Jadwal Rutin Mingguan
                </button>
            </form>
        </div>

        <!-- Kanan (7 cols): Daftar Jadwal Rutin Mingguan -->
        <div class="xl:col-span-7 space-y-4">

            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mr-1">Lab:</span>
                    <a href="{{ route('admin.jadwalRutin', request()->except('ruang_lab_id')) }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-medium {{ !request('ruang_lab_id') ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.jadwalRutin', array_merge(request()->all(), ['ruang_lab_id' => 'all_labs'])) }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-medium {{ request('ruang_lab_id') === 'all_labs' ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua Lab
                    </a>
                    @foreach($ruangLabs as $lab)
                        <a href="{{ route('admin.jadwalRutin', array_merge(request()->all(), ['ruang_lab_id' => $lab->id])) }}"
                            class="px-2.5 py-1 rounded-lg text-xs font-medium {{ request('ruang_lab_id') == $lab->id ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Lab {{ $lab->kode }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mr-1">Hari:</span>
                    <a href="{{ route('admin.jadwalRutin', request()->except('hari')) }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-medium {{ !request('hari') ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hariTab)
                        <a href="{{ route('admin.jadwalRutin', array_merge(request()->all(), ['hari' => $hariTab])) }}"
                            class="px-2.5 py-1 rounded-lg text-xs font-medium {{ request('hari') === $hariTab ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ substr($hariTab, 0, 3) }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Tabel Jadwal Rutin -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#1E3A8A]">Daftar Jadwal Kelas &amp; Jam Rutin Mingguan</h3>
                    <span class="text-xs font-semibold text-slate-500">{{ $jadwals->count() }} jadwal</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Hari &amp; Jam</th>
                                <th class="py-3 px-4">Ruang Lab</th>
                                <th class="py-3 px-4">Nama Kelas / Kegiatan</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($jadwals as $item)
                                <tr class="hover:bg-slate-50/70 transition {{ !$item->is_active ? 'opacity-60' : '' }}">
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                            Setiap {{ $item->hari }}
                                        </span>
                                        <div class="font-mono font-bold text-slate-800 mt-1">
                                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }} WIB
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($item->ruangLab)
                                            <span class="font-bold text-[#1E3A8A]">Lab {{ $item->ruangLab->kode }}</span>
                                            <div class="text-[11px] text-slate-500">{{ $item->ruangLab->nama_ruang }}</div>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 font-bold text-[11px]">Semua Lab</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-slate-900">{{ $item->nama_jadwal }}</p>
                                        @if($item->penanggung_jawab)
                                            <p class="text-[11px] text-slate-500">PJ: {{ $item->penanggung_jawab }}</p>
                                        @endif
                                        @if($item->keterangan)
                                            <p class="text-[10px] text-slate-400 italic">{{ $item->keterangan }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <form action="{{ route('admin.jadwalRutin.toggle', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" title="Klik untuk ubah status aktif/nonaktif"
                                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold border transition
                                                {{ $item->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200' }}">
                                                {{ $item->is_active ? '● Aktif' : '○ Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                onclick="bukaModalEditRutin({{ json_encode($item) }})"
                                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-amber-500/10 text-amber-700 hover:bg-amber-500/20 transition">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.jadwalRutin.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Hapus jadwal rutin: {{ addslashes($item->nama_jadwal) }} ({{ $item->hari }})?')" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-rose-500/10 text-rose-600 hover:bg-rose-500/20 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-400 text-xs">
                                        Belum ada jadwal kelas rutin yang ditambahkan. Gunakan formulir di sebelah kiri untuk menambahkan jam rutin (misal: 07:30 - 09:00).
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Section Bawah: Jadwal Mata Kuliah Praktikum Bawaan -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-[#1E3A8A]">Jadwal Mata Kuliah Praktikum Terdaftar</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Mata kuliah praktikum berstatus <strong>Aktif</strong> di bawah ini juga otomatis mengunci slot mingguan di kalender peminjaman.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $praktikums->count() }} mata kuliah</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Mata Kuliah</th>
                        <th class="py-3 px-4">Ruang Lab</th>
                        <th class="py-3 px-4">Hari &amp; Jam</th>
                        <th class="py-3 px-4">Dosen Pengampu</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($praktikums as $mk)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-900">{{ $mk->nama }}</p>
                                <p class="text-[11px] text-slate-500">Kelas {{ $mk->kelas ?? 'A' }} • Semester {{ $mk->semester }}</p>
                            </td>
                            <td class="py-3 px-4">
                                @if($mk->ruangLab)
                                    <span class="font-bold text-[#1E3A8A]">Lab {{ $mk->ruangLab->kode }}</span>
                                @else
                                    <span class="text-slate-400">Belum dipilih</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-semibold text-slate-800">{{ $mk->hari ?? 'Senin' }}</span>
                                <span class="text-slate-400 mx-1">•</span>
                                <span class="font-mono font-bold text-[#1E3A8A]">
                                    {{ substr($mk->jam_mulai ?? '08:00', 0, 5) }} - {{ substr($mk->jam_selesai ?? '10:30', 0, 5) }} WIB
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $mk->dosen_pengampu ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold
                                    {{ $mk->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($mk->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <button type="button"
                                    onclick="bukaModalEditPraktikum({{ json_encode($mk) }})"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-blue-50 text-[#1E3A8A] hover:bg-blue-100 transition">
                                    Atur Jadwal
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-xs">Belum ada data mata kuliah praktikum.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL EDIT JADWAL RUTIN -->
<div id="modalEditRutin" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
    <div class="bg-white rounded-2xl max-w-md w-full border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
            <h3 class="font-bold text-[#1E3A8A] text-sm">Edit Jadwal Kelas Rutin</h3>
            <button type="button" onclick="document.getElementById('modalEditRutin').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form id="formEditRutin" method="POST" class="p-5 space-y-3.5">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Lab</label>
                <select name="ruang_lab_id" id="edit_rutin_lab" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    <option value="">— Semua Ruang Lab —</option>
                    @foreach($ruangLabs as $lab)
                        <option value="{{ $lab->id }}">Lab {{ $lab->kode }} — {{ $lab->nama_ruang }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelas / Kegiatan</label>
                <input type="text" name="nama_jadwal" id="edit_rutin_nama" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Hari</label>
                <select name="hari" id="edit_rutin_hari" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $h)
                        <option value="{{ $h }}">{{ $h }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="edit_rutin_mulai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="edit_rutin_selesai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab" id="edit_rutin_pj" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                <input type="text" name="keterangan" id="edit_rutin_ket" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="edit_rutin_active" value="1" class="rounded border-slate-300 text-[#1E3A8A]">
                <label for="edit_rutin_active" class="text-xs font-semibold text-slate-700">Status Aktif (mengunci kalender)</label>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditRutin').classList.add('hidden')" class="w-1/3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600">Batal</button>
                <button type="submit" class="w-2/3 py-2 rounded-xl bg-[#1E3A8A] hover:bg-[#172554] text-white text-xs font-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT JADWAL PRAKTIKUM -->
<div id="modalEditPraktikum" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
    <div class="bg-white rounded-2xl max-w-md w-full border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
            <h3 class="font-bold text-[#1E3A8A] text-sm">Atur Jadwal Praktikum: <span id="edit_mk_title"></span></h3>
            <button type="button" onclick="document.getElementById('modalEditPraktikum').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form id="formEditPraktikum" method="POST" class="p-5 space-y-3.5">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Lab</label>
                    <select name="ruang_lab_id" id="edit_mk_lab" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <option value="">— Pilih Lab —</option>
                        @foreach($ruangLabs as $lab)
                            <option value="{{ $lab->id }}">Lab {{ $lab->kode }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Hari</label>
                    <select name="hari" id="edit_mk_hari" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $h)
                            <option value="{{ $h }}">{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="edit_mk_mulai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="edit_mk_selesai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                    <input type="text" name="kelas" id="edit_mk_kelas" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                    <select name="status" id="edit_mk_status" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Dosen Pengampu</label>
                <input type="text" name="dosen_pengampu" id="edit_mk_dosen" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditPraktikum').classList.add('hidden')" class="w-1/3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600">Batal</button>
                <button type="submit" class="w-2/3 py-2 rounded-xl bg-[#1E3A8A] hover:bg-[#172554] text-white text-xs font-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function setJamPreset(mulai, selesai) {
        document.getElementById('inputJamMulai').value = mulai;
        document.getElementById('inputJamSelesai').value = selesai;
    }

    function pilihHariKerja() {
        const checkboxes = document.querySelectorAll('.hari-checkbox');
        const weekdays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        checkboxes.forEach(cb => {
            cb.checked = weekdays.includes(cb.value);
        });
    }

    function bukaModalEditRutin(item) {
        document.getElementById('formEditRutin').action = `/admin/jadwal-rutin/${item.id}`;
        document.getElementById('edit_rutin_lab').value = item.ruang_lab_id || '';
        document.getElementById('edit_rutin_nama').value = item.nama_jadwal || '';
        document.getElementById('edit_rutin_hari').value = item.hari || 'Senin';
        document.getElementById('edit_rutin_mulai').value = (item.jam_mulai || '07:30').substring(0, 5);
        document.getElementById('edit_rutin_selesai').value = (item.jam_selesai || '09:00').substring(0, 5);
        document.getElementById('edit_rutin_pj').value = item.penanggung_jawab || '';
        document.getElementById('edit_rutin_ket').value = item.keterangan || '';
        document.getElementById('edit_rutin_active').checked = Boolean(item.is_active);
        document.getElementById('modalEditRutin').classList.remove('hidden');
    }

    function bukaModalEditPraktikum(mk) {
        document.getElementById('formEditPraktikum').action = `/admin/jadwal-praktikum/${mk.id}`;
        document.getElementById('edit_mk_title').textContent = mk.nama;
        document.getElementById('edit_mk_lab').value = mk.ruang_lab_id || '';
        document.getElementById('edit_mk_hari').value = mk.hari || 'Senin';
        document.getElementById('edit_mk_mulai').value = (mk.jam_mulai || '08:00').substring(0, 5);
        document.getElementById('edit_mk_selesai').value = (mk.jam_selesai || '10:30').substring(0, 5);
        document.getElementById('edit_mk_kelas').value = mk.kelas || 'A';
        document.getElementById('edit_mk_status').value = mk.status || 'aktif';
        document.getElementById('edit_mk_dosen').value = mk.dosen_pengampu || '';
        document.getElementById('modalEditPraktikum').classList.remove('hidden');
    }
</script>
@endsection
