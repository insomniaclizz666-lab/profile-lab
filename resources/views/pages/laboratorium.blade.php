@extends('layouts.app')

@section('content')
    <!-- SECTION LABORATORIUM — Daftar Ruang & Praktikum Aktif -->
    <section id="laboratorium" class="py-10 md:py-14 bg-[#FAF6EB] text-[#2E3D1F]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-[#F4E6C1] font-semibold text-xs uppercase tracking-widest bg-[#172B4D] px-3 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Modul Laboratorium
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#172B4D] mt-2.5 tracking-tight">
                        Ruang & Jadwal Laboratorium
                    </h2>
                    <p class="text-[#2E3D1F]/80 mt-1.5 text-xs sm:text-sm">
                        Daftar seluruh ruang laboratorium beserta praktikum yang sedang aktif berjalan di semester ini.
                    </p>
                </div>
                <!-- Legend -->
                <div class="flex items-center gap-4 text-xs font-medium text-[#2E3D1F]/80 bg-[#FFFDF7] px-3.5 py-1.5 rounded-xl border border-[#7BA68D]/40">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#7BA68D]"></span> Aktif
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#2E3D1F]/40"></span> Selesai
                    </span>
                </div>
            </div>

            <!-- Grid Cards Laboratorium (Dinamis dari Supabase) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @forelse ($laboratorium as $item)
                <!-- Card Laboratorium -->
                <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 overflow-hidden shadow-2xs hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col group">

                    <!-- Card Color Header -->
                    <div class="relative h-24 sm:h-28 bg-gradient-to-br from-[#172B4D] to-[#0F1E38] flex items-center justify-center">
                        <div class="text-white text-center px-4">
                            <div class="text-3xl font-extrabold text-[#F4E6C1]/20">Lab</div>
                            <div class="text-3xl sm:text-4xl font-black -mt-3 text-white">{{ $item->ruangLab?->kode ?? 'SI' }}</div>
                        </div>
                        <!-- Badge Status Modul -->
                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $item->status === 'aktif' ? 'bg-[#F4E6C1] text-[#2E3D1F] border border-[#7BA68D]' : 'bg-[#0F1E38]/90 text-[#F4E6C1]/80 border border-[#7BA68D]/30' }}">
                            @if($item->status === 'aktif')
                                <span class="w-1.5 h-1.5 rounded-full bg-[#7BA68D] animate-ping"></span>
                            @endif
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="text-[11px] text-[#2E3D1F]/60 uppercase font-semibold mb-1">
                                Semester {{ $item->semester }} &bull; {{ $item->sks }} SKS
                            </div>
                            <h3 class="text-base font-bold text-[#172B4D] group-hover:text-[#F28C28] transition-colors">
                                {{ $item->nama }}
                            </h3>

                            <!-- Info Singkat -->
                            <div class="mt-3 space-y-1.5 text-xs text-[#2E3D1F]/80 bg-[#F4E6C1]/45 p-3 rounded-xl border border-[#7BA68D]/30">
                                <div class="flex justify-between">
                                    <span class="text-[#2E3D1F]/60">Ruang Lab:</span>
                                    <span class="font-medium text-[#172B4D]">{{ $item->ruangLab?->nama_ruang ?? 'Lab Sistem Informasi' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-[#2E3D1F]/60">Lokasi:</span>
                                    <span class="font-medium text-[#172B4D]">{{ $item->ruangLab?->lokasi ?? 'Gedung RKB C' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-[#2E3D1F]/60">Modul Tersedia:</span>
                                    <span class="font-semibold text-[#172B4D]">{{ $item->modul->count() }} Berkas</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="mt-4 pt-3 border-t border-[#7BA68D]/25">
                            @php $latestModul = $item->modul->first(); @endphp
                            @if($latestModul)
                                <a href="{{ asset('storage/' . $latestModul->file_path) }}" target="_blank"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-[#F28C28] hover:bg-[#dc7a19] text-white font-semibold text-xs sm:text-sm py-2 px-3 rounded-xl shadow-2xs hover:shadow-xs transition active:scale-[0.98]">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    <span>Unduh Modul (v{{ $latestModul->versi }})</span>
                                </a>
                            @else
                                <button disabled
                                    class="w-full inline-flex items-center justify-center gap-2 bg-[#F4E6C1]/60 text-[#2E3D1F]/50 font-semibold text-xs sm:text-sm py-2 px-3 rounded-xl cursor-not-allowed border border-[#7BA68D]/30">
                                    <span>Modul Belum Tersedia</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12 text-[#2E3D1F]/60">
                    Belum ada data mata kuliah praktikum di database.
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
