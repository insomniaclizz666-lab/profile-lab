@extends('layouts.app')

@section('content')
<main class="w-full text-[#2E3D1F] bg-[#FAF6EB]">

    <!-- 1. SECTION HERO BANNER: KEAHLIAN & PEMINATAN (60% Dominant: Biru Teal Gelap #172B4D) -->
    <section class="py-10 md:py-14 bg-[#172B4D] border-b border-[#7BA68D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <!-- Kicker / Tagline (10% Accent: Oranye Cerah #F28C28) -->
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F28C28]/15 border border-[#F28C28]/40 text-xs font-bold uppercase tracking-[0.2em] text-[#F28C28] mb-3">
                Eksplorasi Riset & Peminatan
            </span>

            <!-- Headline Utama -->
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-snug uppercase max-w-4xl mx-auto">
                CARI KEAHLIAN DAN<br><span class="text-[#F4E6C1]">BIDANG MINATMU DISINI</span>
            </h1>

            <!-- Sub-deskripsi -->
            <p class="text-[#F4E6C1]/90 max-w-2xl mx-auto text-xs sm:text-sm md:text-base mt-3 leading-relaxed font-normal">
                Temukan bidang peminatan keilmuan yang tepat serta dosen pembimbing riset di Laboratorium Sistem Informasi Universitas Trunojoyo Madura.
            </p>

            <!-- Box Statistik -->
            <div class="mt-8 max-w-4xl mx-auto bg-[#0F1E38] border border-[#7BA68D]/35 rounded-2xl p-4 sm:p-6 shadow-md">
                <div class="grid grid-cols-3 gap-4 sm:gap-6 items-center justify-center text-center">
                    
                    <!-- Stat 1: 30+ Penelitian -->
                    <div class="flex flex-col items-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-[#F4E6C1] tracking-tight">
                            30+
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#F28C28] mt-1">
                            PENELITIAN
                        </div>
                    </div>

                    <!-- Stat 2: 30+ Dosen -->
                    <div class="flex flex-col items-center border-x border-[#7BA68D]/35 px-2 sm:px-6">
                        <div class="text-2xl sm:text-3xl font-extrabold text-[#F4E6C1] tracking-tight">
                            30+
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#F28C28] mt-1">
                            DOSEN
                        </div>
                    </div>

                    <!-- Stat 3: 10+ Peminatan -->
                    <div class="flex flex-col items-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-[#F4E6C1] tracking-tight">
                            10+
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#F28C28] mt-1">
                            PEMINATAN
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- 2. SECTION DOSEN RISET (30% Secondary: Krem / Champagne #F4E6C1) -->
    <section class="py-10 md:py-14 bg-[#F4E6C1] border-y border-[#7BA68D]/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Judul Section: DOSEN RISET -->
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#172B4D] text-[#F4E6C1] text-xs font-bold uppercase tracking-[0.2em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Katalog Dosen
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-[#172B4D] tracking-tight uppercase mt-2">
                    DOSEN RISET
                </h2>
                <p class="text-[#2E3D1F] text-xs sm:text-sm mt-1.5">
                    Profil dosen peneliti dan kepakaran keilmuan di Program Studi Sistem Informasi UTM.
                </p>
            </div>

            <!-- Grid Kartu Dosen Dinamis dari Database Supabase -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($dosen as $d)
                    @php
                        $dosenImg = null;
                        if (!empty($d->foto_path)) {
                            $cleanFoto = ltrim(preg_replace('#^storage/#', '', $d->foto_path), '/');
                            if (str_starts_with($d->foto_path, 'http')) {
                                $dosenImg = $d->foto_path;
                            } elseif (file_exists(public_path($cleanFoto))) {
                                $dosenImg = asset($cleanFoto);
                            } else {
                                $dosenImg = asset('storage/' . $cleanFoto);
                            }
                        } else {
                            $dosenImg = 'https://ui-avatars.com/api/?name=' . urlencode($d->nama) . '&background=172B4D&color=ffffff';
                        }
                    @endphp
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#172B4D]/15 hover:border-[#172B4D]/45 p-6 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center text-left group">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden border-2 border-[#F4E6C1] shadow-md mb-4 bg-[#F4E6C1]/40 ring-4 ring-[#7BA68D]/35 group-hover:scale-105 transition-transform duration-300 shrink-0">
                            <img src="{{ $dosenImg }}" alt="{{ $d->nama }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($d->nama) }}&background=172B4D&color=ffffff';">
                        </div>
                        <div class="w-full text-xs text-[#2E3D1F] leading-normal space-y-2 pt-4 border-t border-[#7BA68D]/30">
                            <h3 class="font-bold text-[#172B4D] text-sm sm:text-base leading-snug line-clamp-2 text-center group-hover:text-[#F28C28] transition-colors" title="{{ $d->nama }}">
                                {{ $d->nama }}
                            </h3>
                            <p class="text-center text-[11px] font-mono text-[#2E3D1F]/70">NIP: {{ $d->nip ?? '-' }}</p>
                            <div class="pt-1 space-y-1.5 text-xs">
                                <p><span class="text-[#2E3D1F]/60 font-semibold">Prodi:</span> SISTEM INFORMASI {{ $d->prodi }}</p>
                                <div>
                                    <span class="text-[#2E3D1F]/60 font-semibold block mb-1">Keahlian:</span>
                                    <span class="inline-block bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 font-bold px-2.5 py-0.5 rounded text-[11px] uppercase leading-snug">{{ $d->keahlian ?? 'General IT' }}</span>
                                </div>
                                @if(!empty($d->email))
                                    <p class="truncate" title="{{ $d->email }}"><span class="text-[#2E3D1F]/60 font-semibold">Email:</span> <span class="text-[#2E3D1F]/85">{{ $d->email }}</span></p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12 text-[#2E3D1F]/70">
                        Belum ada data profil dosen riset di database.
                    </div>
                @endforelse
            </div>

        </div>
    </section>


    <!-- 3. SECTION ALUR MENGHUBUNGI DOSEN -->
    <section id="alur-bimbingan" class="py-10 md:py-14 bg-[#FAF6EB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Judul Section -->
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40 text-xs font-bold uppercase tracking-[0.2em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Alur Komunikasi
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-[#172B4D] tracking-tight uppercase mt-2">
                    ALUR MENGHUBUNGI DOSEN
                </h2>
                <p class="text-[#2E3D1F]/85 text-xs sm:text-sm mt-1.5">
                    Tiga langkah terstruktur untuk mengajukan bimbingan riset atau konsultasi ke dosen.
                </p>
            </div>

            <!-- Box Container Biru Teal Gelap #172B4D (max-w-5xl) -->
            <div class="bg-[#172B4D] border border-[#7BA68D]/35 rounded-2xl p-6 md:p-10 shadow-lg max-w-5xl mx-auto relative">
                
                <!-- Garis horizontal putus-putus untuk desktop (tepat melewati tengah lingkaran 1-2-3) -->
                <div class="hidden md:block absolute top-[68px] left-[16.666%] right-[16.666%] h-0.5 border-t-2 border-dashed border-[#7BA68D]/60 z-0"></div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10 relative z-10">
                    
                    <!-- Langkah 1: Pilih Layanan -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-14 h-14 rounded-full bg-[#F28C28] text-white font-extrabold flex items-center justify-center text-xl shadow-md shadow-black/25 ring-4 ring-[#172B4D] outline outline-2 outline-[#F4E6C1]/40 shrink-0 mb-5">
                            1
                        </div>
                        <h3 class="text-lg font-bold text-[#F4E6C1] mb-2">
                            Pilih dosen pembimbing
                        </h3>
                        <p class="text-sm text-white/85 leading-relaxed max-w-xs">
                            Pilih dosen berdasarkan keahlian dan bidang riset yang sesuai dari katalog dosen di atas.
                        </p>
                    </div>

                    <!-- Langkah 2: Isi Pengajuan -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-14 h-14 rounded-full bg-[#F28C28] text-white font-extrabold flex items-center justify-center text-xl shadow-md shadow-black/25 ring-4 ring-[#172B4D] outline outline-2 outline-[#F4E6C1]/40 shrink-0 mb-5">
                            2
                        </div>
                        <h3 class="text-lg font-bold text-[#F4E6C1] mb-2">
                            Ajukan bimbingan
                        </h3>
                        <p class="text-sm text-white/85 leading-relaxed max-w-xs">
                            Sampaikan topik riset, tujuan penelitian, dan jadwal yang diinginkan melalui formulir singkat.
                        </p>
                    </div>

                    <!-- Langkah 3: Konfirmasi Admin Lab -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-14 h-14 rounded-full bg-[#F28C28] text-white font-extrabold flex items-center justify-center text-xl shadow-md shadow-black/25 ring-4 ring-[#172B4D] outline outline-2 outline-[#F4E6C1]/40 shrink-0 mb-5">
                            3
                        </div>
                        <h3 class="text-lg font-bold text-[#F4E6C1] mb-2">
                            Konfirmasi admin lab
                        </h3>
                        <p class="text-sm text-white/85 leading-relaxed max-w-xs">
                            Admin laboratorium akan menghubungi Anda untuk konfirmasi jadwal dan persyaratan.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- 4. SECTION EKSPLORASI BIDANG MINAT -->
    <section class="py-10 md:py-14 bg-[#172B4D] border-t border-[#7BA68D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
            <div class="max-w-4xl mx-auto">
                
                <!-- Kicker -->
                <div class="text-center sm:text-left mb-2">
                    <span class="text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#F28C28]">
                        EKSPLORASI BIDANG MINAT
                    </span>
                </div>

                <!-- Big Question Headline -->
                <h2 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight leading-tight mb-3">
                    belum yakin dengan bidang minatmu ?
                </h2>

                <!-- Paragraph Description -->
                <p class="text-[#F4E6C1]/90 text-sm md:text-base leading-relaxed font-normal mb-6 max-w-3xl">
                    Ikuti asesmen singkat berbasis kasus industri untuk mengetahui rekomendasi bidang minat yang cocok dengangaya belajar dan keunggulan teknismu.
                </p>

                <!-- Wide Action Button: Mulai Test Bidang Minat (10% Accent: Oranye Cerah #F28C28) -->
                <div>
                    <button 
                        type="button" 
                        onclick="bukaAsesmenModal()"
                        class="w-full py-3 px-6 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-sm sm:text-base shadow-md shadow-black/20 hover:shadow-lg transition-all active:scale-98 text-center inline-flex items-center justify-center gap-2 cursor-pointer max-w-lg mx-auto"
                    >
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>mulai test bidang minat</span>
                    </button>
                </div>

            </div>
        </div>
    </section>


    <!-- 5. SECTION HASIL ASESMEN ANDA & REKOMENDASI DOSEN -->
    <section id="hasil-asesmen-section" class="py-10 md:py-14 bg-[#F4E6C1]/50 border-t border-[#7BA68D]/35">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div>
                
                <!-- Header Bar Pill: Hasil asesmen anda (Biru Teal Gelap #172B4D) -->
                <div class="w-full py-3 px-6 rounded-xl bg-[#172B4D] text-white font-bold text-sm sm:text-base text-center shadow-sm mb-6 tracking-wide flex items-center justify-between">
                    <span class="w-6"></span>
                    <span class="tracking-wide uppercase">Hasil asesmen anda</span>
                    <button 
                        type="button" 
                        onclick="bukaAsesmenModal()" 
                        class="text-xs bg-[#F28C28]/20 hover:bg-[#F28C28] text-[#F4E6C1] hover:text-white border border-[#F28C28]/40 px-3 py-1 rounded-lg transition flex items-center gap-1.5"
                        title="Ulangi Asesmen"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="hidden sm:inline">Ulangi Tes</span>
                    </button>
                </div>

                <!-- Outer Container Box Bersih & Elegan -->
                <div class="rounded-2xl border border-[#7BA68D]/40 bg-[#FFFDF7] p-6 sm:p-8 shadow-sm">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                        
                        <!-- Kolom Kiri: Score Circle & Breakdown Hasil Minat (Biru Teal Gelap #172B4D) -->
                        <div class="lg:col-span-4 bg-[#172B4D] text-white rounded-2xl p-6 sm:p-7 flex flex-col justify-between border border-[#7BA68D]/35 shadow-sm">
                            
                            <div class="flex flex-col items-center text-center">
                                <!-- Circle Percentage -->
                                <div class="relative w-32 h-32 sm:w-36 sm:h-36 rounded-full bg-[#F4E6C1] flex flex-col items-center justify-center shadow-md border-4 border-[#F28C28] transition-all">
                                    <span id="hasilPersenText" class="text-3xl sm:text-4xl font-extrabold text-[#172B4D] tracking-tight">
                                        80%
                                    </span>
                                    <span class="text-[10px] uppercase font-bold text-[#2E3D1F] mt-0.5">Kecocokan</span>
                                </div>

                                <!-- Label Minat -->
                                <h3 id="hasilBidangText" class="text-lg sm:text-xl font-extrabold text-white mt-4 uppercase tracking-tight">
                                    Data Science & AI
                                </h3>

                                <span id="hasilBadgeText" class="inline-block px-3.5 py-1 bg-[#F28C28] text-white text-xs font-bold rounded-full mt-2 shadow-xs">
                                    Peminatan Paling Dominan
                                </span>

                                <p id="hasilDeskripsiText" class="text-xs text-[#F4E6C1]/90 mt-3 leading-relaxed max-w-xs">
                                    Fokus pada eksplorasi big data, analitik statistik, machine learning, dan business intelligence untuk pengambilan keputusan strategis.
                                </p>
                            </div>

                            <!-- Breakdown Bar Persentase 3 Bidang Minat -->
                            <div class="mt-6 pt-5 border-t border-[#7BA68D]/35 w-full space-y-3 text-xs">
                                <div class="font-bold text-[#F4E6C1] text-[11px] uppercase tracking-wider mb-2">
                                    Distribusi Minat Keilmuan
                                </div>
                                
                                <!-- Bar Data Science -->
                                <div>
                                    <div class="flex justify-between text-white/90 font-semibold mb-1">
                                        <span>Data Science & AI</span>
                                        <span id="barDataScienceVal" class="text-[#F4E6C1] font-bold">80%</span>
                                    </div>
                                    <div class="w-full bg-white/15 rounded-full h-2 overflow-hidden">
                                        <div id="barDataScienceTrack" class="bg-[#F4E6C1] h-2 rounded-full transition-all duration-700" style="width: 80%;"></div>
                                    </div>
                                </div>

                                <!-- Bar Software Engineering -->
                                <div>
                                    <div class="flex justify-between text-white/90 font-semibold mb-1">
                                        <span>Software Engineering</span>
                                        <span id="barSoftwareVal" class="text-[#F28C28] font-bold">10%</span>
                                    </div>
                                    <div class="w-full bg-white/15 rounded-full h-2 overflow-hidden">
                                        <div id="barSoftwareTrack" class="bg-[#F28C28] h-2 rounded-full transition-all duration-700" style="width: 10%;"></div>
                                    </div>
                                </div>

                                <!-- Bar IT Governance -->
                                <div>
                                    <div class="flex justify-between text-white/90 font-semibold mb-1">
                                        <span>IT Governance & Audit</span>
                                        <span id="barGovernanceVal" class="text-[#7BA68D] font-bold">10%</span>
                                    </div>
                                    <div class="w-full bg-white/15 rounded-full h-2 overflow-hidden">
                                        <div id="barGovernanceTrack" class="bg-[#7BA68D] h-2 rounded-full transition-all duration-700" style="width: 10%;"></div>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- Kolom Kanan: Rekomendasi Dosen Pembimbing Sesuai Minat -->
                        <div class="lg:col-span-8 flex flex-col justify-between">
                            
                            <div>
                                <!-- Judul Rekomendasi Dosen -->
                                <div class="flex items-center justify-between mb-4 border-b border-[#7BA68D]/30 pb-3">
                                    <h4 class="text-base sm:text-lg font-bold text-[#172B4D] flex items-center gap-2">
                                        <svg class="w-5 h-5 text-[#F28C28]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span>Rekomendasi Dosen Pembimbing Riset</span>
                                    </h4>
                                    <span id="rekomendasiCountBadge" class="text-xs bg-[#172B4D] text-[#F4E6C1] font-bold px-2.5 py-0.5 rounded-full">
                                        3 Dosen Cocok
                                    </span>
                                </div>

                                <p class="text-xs text-[#2E3D1F]/80 mb-5">
                                    Dosen-dosen berikut memiliki fokus riset, publikasi, dan keahlian yang paling relevan dengan profil minat asesmenmu:
                                </p>

                                <!-- Grid Kartu Dosen Rekomendasi Dinamis -->
                                <div id="dosenRekomendasiGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                                    <!-- Diisi secara dinamis oleh JavaScript -->
                                </div>
                            </div>

                            <!-- Tombol Aksi Bawah -->
                            <div class="mt-6 pt-4 border-t border-[#7BA68D]/30 flex flex-wrap items-center justify-between gap-3 text-xs">
                                <span class="text-[#2E3D1F]/75">
                                    Ingin konsultasi langsung? Hubungi dosen atau ajukan topik melalui lab.
                                </span>
                                <a 
                                    href="#alur-bimbingan" 
                                    class="inline-flex items-center gap-1.5 font-bold text-[#172B4D] hover:text-[#F28C28] transition"
                                >
                                    <span>Lihat Alur Bimbingan</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

</main>


<!-- MODAL: ASESMEN MINAT RISET INTERAKTIF 10 PERTANYAAN (Multi-Step Wizard Sistem Informasi) -->
<div id="asesmenModal" class="fixed inset-0 z-50 bg-[#172B4D]/75 backdrop-blur-sm items-center justify-center p-3 sm:p-4 transition-all" style="display: none;">
    <div class="bg-[#FFFDF7] rounded-3xl max-w-2xl w-full shadow-2xl overflow-hidden border border-[#7BA68D]/40 flex flex-col max-h-[92vh] animate-fade-in">
        
        <!-- Modal Header -->
        <div class="bg-[#172B4D] px-5 sm:px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#F28C28] animate-pulse"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#F28C28]">Asesmen Peminatan Keilmuan</span>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-white mt-0.5">Uji Kecocokan Bidang Minat Sistem Informasi</h3>
                <p class="text-xs text-[#F4E6C1]/90 hidden sm:block">Laboratorium Sistem Informasi Universitas Trunojoyo Madura</p>
            </div>
            <button 
                type="button" 
                onclick="tutupAsesmenModal()" 
                class="text-white/80 hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition cursor-pointer"
                title="Tutup Form Asesmen"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Progress Tracker Bar -->
        <div class="bg-[#F4E6C1]/40 px-5 sm:px-6 py-3 border-b border-[#7BA68D]/30 shrink-0">
            <div class="flex items-center justify-between text-xs font-semibold text-[#2E3D1F] mb-1.5">
                <span class="flex items-center gap-1.5 text-[#172B4D]">
                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Pertanyaan <strong id="wizardStepIndicator">1</strong> dari 10</span>
                </span>
                <span id="wizardProgressPct" class="font-bold text-[#172B4D]">10%</span>
            </div>
            <div class="w-full bg-[#7BA68D]/25 rounded-full h-2 overflow-hidden">
                <div id="wizardProgressBar" class="bg-gradient-to-r from-[#172B4D] to-[#F28C28] h-2 rounded-full transition-all duration-300" style="width: 10%;"></div>
            </div>
        </div>

        <!-- Wizard Questions Container (Scrollable) -->
        <div class="p-5 sm:p-6 overflow-y-auto flex-1">
            <form id="formAsesmenWizard" onsubmit="event.preventDefault();" class="space-y-6">
                
                <!-- PERTANYAAN 1 -->
                <div class="wizard-step" id="step-1">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        1. Topik Tugas Akhir & Skripsi
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Tema proyek riset atau skripsi apa yang paling ingin kamu teliti dan selesaikan?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(1, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q1" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Kecerdasan Buatan & Big Data Analytics</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Membangun model machine learning untuk memprediksi tren bisnis, sentimen pasar, atau klasifikasi data cerdas.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(1, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q1" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Rekayasa Perangkat Lunak Web & Mobile</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Merancang arsitektur aplikasi enterprise, portal web terintegrasi, microservices, atau aplikasi mobile terdistribusi.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(1, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q1" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Tata Kelola TI, Audit & Arsitektur Enterprise</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Audit kepatuhan keamanan informasi (ISO 27001), evaluasi maturitas TI (COBIT), atau blueprint arsitektur TOGAF.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 2 -->
                <div class="wizard-step hidden" id="step-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        2. Minat Mata Kuliah
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Kelompok mata kuliah kurikulum Sistem Informasi yang paling memicu antusiasmemu?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(2, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q2" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Data Mining & Business Intelligence</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Data Mining, Basis Data Lanjutan, Statistika Terapan, dan Data Warehouse.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(2, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q2" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Pemrograman & Rekayasa Perangkat Lunak</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Pemrograman Web, PBO (OOP), Pemrograman Mobile, dan Rekayasa Perangkat Lunak.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(2, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q2" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Manajemen Strategis & Audit TI</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Tata Kelola TI, Audit SI, Manajemen Proyek TI, dan Manajemen Risiko TI.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 3 -->
                <div class="wizard-step hidden" id="step-3">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        3. Eksplorasi Tools & Teknologi
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Stack teknologi atau perangkat lunak mana yang paling ingin kamu kuasai secara mendalam?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(3, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q3" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Eksplorasi Data & Analytics Stack</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Python (Pandas, Scikit-learn), Tableau, Power BI, SQL Kompleks, dan Jupyter Notebook.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(3, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q3" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Modern Application Development Frameworks</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Laravel, React.js / Vue.js, Flutter, Docker, Git / GitHub, dan PostgreSQL.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(3, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q3" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Standar Framework Tata Kelola & Modeling</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">COBIT 2019, ITIL 4, TOGAF 10, BPMN (Bizagi / Camunda), dan NIST Cybersecurity.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 4 -->
                <div class="wizard-step hidden" id="step-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        4. Karakteristik Problem Solving
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Tipe tantangan di dunia industri yang paling menarik bagimu untuk dipecahkan?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(4, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q4" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Menemukan Pola Tersembunyi dari Timbunan Data</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Menganalisis anomali dan relasi sebab-akibat pada data transaksi untuk rekomendasi keputusan eksekutif.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(4, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q4" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Membangun Sistem Aplikasi yang Cepat & Bebas Kendala</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Membuat aplikasi yang mampu melayani ribuan request serentak dengan antarmuka yang ramah pengguna.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(4, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q4" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Menyelaraskan Investasi TI dengan Strategi Korporat</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Memastikan biaya proyek TI tepat sasaran, patuh regulasi hukum privasi data, dan bebas kebocoran risiko.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 5 -->
                <div class="wizard-step hidden" id="step-5">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        5. Gaya Belajar di Praktikum Lab
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Saat sesi praktikum di lab komputer, aktivitas mana yang membuatmu paling fokus dan betah?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(5, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q5" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Data Cleansing & Modeling Statistik</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Membersihkan missing values, membuat visualisasi heatmap/scatter plot, dan mengukur akurasi model.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(5, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q5" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Slicing UI & Logika Backend Controller</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Menghubungkan view antarmuka ke database, menulis algoritma routing, dan melakukan testing API.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(5, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q5" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Perancangan Proses Bisnis & SOP</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Memetakan swimlane BPMN, menyusun matriks RACI tata kelola, dan menyusun kuesioner audit kematangan TI.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 6 -->
                <div class="wizard-step hidden" id="step-6">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        6. Aspirasi Karier Masa Depan
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Posisi karier profesional apa yang paling kamu cita-citakan setelah lulus S1 Sistem Informasi?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(6, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q6" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Data Scientist / Data Analyst / AI Specialist</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Pakar pengolah data besar, pengembang model kecerdasan buatan, atau konsultan analitik bisnis.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(6, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q6" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Software Engineer / Fullstack Developer / Tech Lead</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Arsitek sistem piranti lunak, insinyur web/mobile, atau tech leader dalam pengembangan produk digital.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(6, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q6" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">IT Auditor / Enterprise Architect / Chief Information Officer (CIO)</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Konsultan kepatuhan keamanan informasi, arsitek transformasi digital, atau manajer strategis TI perusahaan.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 7 -->
                <div class="wizard-step hidden" id="step-7">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        7. Bentuk Portofolio Unggulan
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Bentuk hasil karya (deliverable) apa yang paling membuatmu bangga saat memamerkannya di portofolio?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(7, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q7" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Dashboard Eksekutif & Temuan Analitik Data</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Visualisasi interaktif yang menyajikan insight bernilai tinggi dari dataset nyata.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(7, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q7" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Aplikasi Live yang Diakses Pengguna Publik</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Produk perangkat lunak interaktif yang berjalan mulus, rapi, dan memecahkan kendala pengguna nyata.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(7, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q7" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Blueprint Enterprise Architecture & Laporan Audit TI</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Dokumen arsitektur komprehensif penataan sistem TI instansi serta analisis mitigasi risikonya.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 8 -->
                <div class="wizard-step hidden" id="step-8">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        8. Peran Alami dalam Tim
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Dalam tugas kelompok mata kuliah Sistem Informasi, peran apa yang secara spontan kamu ambil?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(8, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q8" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Spesialis Analisis Data & Validasi Temuan</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Mengumpulkan dataset, menguji model statistik, dan merumuskan inferensi kuantitatif.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(8, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q8" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Lead Programmer & Technical Builder</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Merancang struktur basis data, mengintegrasikan komponen sistem, dan menulis kode aplikasi.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(8, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q8" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Project Manager & Penanggung Jawab Kualitas</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Mengatur jadwal deliverable, menyusun dokumentasi spesifikasi kebutuhan, dan menjaga standar kualitas.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 9 -->
                <div class="wizard-step hidden" id="step-9">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        9. Pendekatan Troubleshooting
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Ketika sebuah sistem operasional di instansi sering mengalami kegagalan, apa investigasi pertamamu?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(9, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q9" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Menganalisis Riwayat Log Kejadian & Anomali Data</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Menggali riwayat error log secara analitik untuk mendeteksi akar penyebab kegagalan berkala.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(9, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q9" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Memeriksa Kode Program & Mengatasi Celah Bug</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Debugging arsitektur kode, optimasi query database yang lambat, dan memvalidasi exception handling.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(9, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q9" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Mengevaluasi SOP, Kontrol Akses & Kepatuhan SLA</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Meninjau kepatuhan prosedur operasional, hak akses pengguna, dan tata kelola keamanan informasi.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 10 -->
                <div class="wizard-step hidden" id="step-10">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 mb-2">
                        10. Dampak & Nilai Tambah Utama
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-[#2E3D1F] mb-4 leading-snug">
                        Nilai tambah (value creation) apa yang paling ingin kamu kontribusikan bagi kemajuan instansi?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(10, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q10" value="datascience" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Keputusan Strategis Berbasis Bukti Data Presisi</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Membantu organisasi bergerak cepat dengan wawasan analitik dan prediksi masa depan bisnis yang akurat.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(10, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q10" value="software" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Transformasi Digital & Otomasi Kerja Terpadu</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Menciptakan aplikasi yang menghemat waktu ribuan orang dan mendigitalkan alur kerja manual.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:border-[#172B4D] hover:bg-[#F4E6C1]/35 transition cursor-pointer" onclick="pilihOpsi(10, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q10" value="governance" class="mt-1 text-[#172B4D] focus:ring-[#172B4D]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#172B4D]">Keberlanjutan Organisasi, Keamanan & Tata Kelola Prima</div>
                                    <div class="text-xs text-[#2E3D1F]/80 mt-0.5">Menjamin investasi teknologi informasi aman, sesuai regulasi hukum, dan terlindungi dari ancaman siber.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

            </form>
        </div>

        <!-- Wizard Navigation Footer -->
        <div class="bg-[#F4E6C1]/35 px-5 sm:px-6 py-4 border-t border-[#7BA68D]/30 flex items-center justify-between shrink-0">
            <div>
                <button 
                    type="button" 
                    id="btnWizardPrev"
                    onclick="navigasiStep(-1)" 
                    class="px-4 py-2 rounded-xl border border-[#7BA68D]/50 text-[#2E3D1F] hover:bg-[#F4E6C1]/60 font-semibold text-xs sm:text-sm transition flex items-center gap-1.5 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                    style="display: none;"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Sebelumnya</span>
                </button>
            </div>

            <div class="flex items-center gap-2">
                <button 
                    type="button" 
                    onclick="tutupAsesmenModal()" 
                    class="px-3.5 py-2 rounded-xl text-[#2E3D1F]/70 hover:text-[#172B4D] text-xs sm:text-sm font-medium transition cursor-pointer"
                >
                    Tutup
                </button>

                <!-- Tombol Selanjutnya -->
                <button 
                    type="button" 
                    id="btnWizardNext"
                    onclick="navigasiStep(1)" 
                    class="px-5 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center gap-1.5 cursor-pointer"
                >
                    <span>Selanjutnya</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Tombol Submit (Hanya di Step 10) -->
                <button 
                    type="button" 
                    id="btnWizardSubmit"
                    onclick="selesaikanAsesmen()" 
                    class="px-6 py-2.5 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-xs sm:text-sm shadow-md shadow-black/15 transition flex items-center gap-2 cursor-pointer active:scale-95"
                    style="display: none;"
                >
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Lihat Hasil & Rekomendasi Dosen ✨</span>
                </button>
            </div>
        </div>

    </div>
</div>


<!-- JAVASCRIPT LOGIC ASESMEN 10 PERTANYAAN & REKOMENDASI DOSEN DINAMIS -->
<script>
    // Seluruh data dosen dari Supabase di-pass ke JavaScript
    const SEMUA_DOSEN = @json($dosen);
    
    // Konfigurasi metadata bidang minat Prodi Sistem Informasi
    const METADATA_BIDANG = {
        datascience: {
            nama: 'Data Science & AI',
            badge: 'Peminatan Paling Dominan',
            deskripsi: 'Fokus pada eksplorasi big data, analitik statistik, machine learning, data mining, dan business intelligence untuk pengambilan keputusan strategis.',
            warnaCircle: '#172B4D'
        },
        software: {
            nama: 'Software Engineering',
            badge: 'Peminatan Paling Dominan',
            deskripsi: 'Fokus pada rekayasa perangkat lunak enterprise, pengembangan aplikasi web/mobile modern, arsitektur microservices, dan solusi komputasi awan.',
            warnaCircle: '#F28C28'
        },
        governance: {
            nama: 'IT Governance & EA',
            badge: 'Peminatan Paling Dominan',
            deskripsi: 'Fokus pada audit sistem informasi, mitigasi risiko TI, penyelarasan strategis bisnis-TI (COBIT/ITIL), dan perancangan Enterprise Architecture (TOGAF).',
            warnaCircle: '#7BA68D'
        }
    };

    // State Wizard
    let currentStep = 1;
    const totalSteps = 10;
    const jawabanUser = {};

    function bukaAsesmenModal() {
        const modal = document.getElementById('asesmenModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            updateWizardView();
        }
    }

    function tutupAsesmenModal() {
        const modal = document.getElementById('asesmenModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Handler ketika opsi dipilih
    function pilihOpsi(stepNumber, nilaiBidang, element) {
        jawabanUser[stepNumber] = nilaiBidang;

        // Visual update kartu opsi yang dipilih
        const container = document.getElementById(`step-${stepNumber}`);
        if (container) {
            const cards = container.querySelectorAll('.option-card');
            cards.forEach(c => {
                c.classList.remove('border-[#172B4D]', 'bg-[#F4E6C1]/45', 'ring-2', 'ring-[#172B4D]/20');
                c.classList.add('border-[#7BA68D]/40');
            });
            if (element) {
                element.classList.remove('border-[#7BA68D]/40');
                element.classList.add('border-[#172B4D]', 'bg-[#F4E6C1]/45', 'ring-2', 'ring-[#172B4D]/20');
                
                const radio = element.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            }
        }

        // Auto advance ke pertanyaan berikutnya setelah jeda singkat (250ms)
        if (stepNumber < totalSteps) {
            setTimeout(() => {
                if (currentStep === stepNumber) {
                    navigasiStep(1);
                }
            }, 250);
        }
    }

    // Navigasi maju/mundur antar langkah pertanyaan
    function navigasiStep(arah) {
        // Jika hendak maju, pastikan pertanyaan saat ini sudah dijawab
        if (arah === 1) {
            if (!jawabanUser[currentStep]) {
                alert('Silakan pilih salah satu opsi jawaban sebelum melanjutkan.');
                return;
            }
        }

        const nextStep = currentStep + arah;
        if (nextStep >= 1 && nextStep <= totalSteps) {
            currentStep = nextStep;
            updateWizardView();
        }
    }

    // Update tampilan wizard (tampilkan step aktif, progress bar, tombol)
    function updateWizardView() {
        // Sembunyikan semua step, tampilkan yang aktif
        for (let i = 1; i <= totalSteps; i++) {
            const stepEl = document.getElementById(`step-${i}`);
            if (stepEl) {
                if (i === currentStep) {
                    stepEl.classList.remove('hidden');
                } else {
                    stepEl.classList.add('hidden');
                }
            }
        }

        // Update indikator teks dan progress bar
        const stepIndicator = document.getElementById('wizardStepIndicator');
        const progressPct = document.getElementById('wizardProgressPct');
        const progressBar = document.getElementById('wizardProgressBar');

        const pct = Math.round((currentStep / totalSteps) * 100);
        if (stepIndicator) stepIndicator.innerText = currentStep;
        if (progressPct) progressPct.innerText = `${pct}%`;
        if (progressBar) progressBar.style.width = `${pct}%`;

        // Update visibilitas tombol
        const btnPrev = document.getElementById('btnWizardPrev');
        const btnNext = document.getElementById('btnWizardNext');
        const btnSubmit = document.getElementById('btnWizardSubmit');

        if (btnPrev) {
            btnPrev.style.display = currentStep > 1 ? 'inline-flex' : 'none';
        }

        if (currentStep === totalSteps) {
            if (btnNext) btnNext.style.display = 'none';
            if (btnSubmit) btnSubmit.style.display = 'inline-flex';
        } else {
            if (btnNext) btnNext.style.display = 'inline-flex';
            if (btnSubmit) btnSubmit.style.display = 'none';
        }
    }

    // Menghitung hasil skor 10 pertanyaan dan menampilkan rekomendasi dosen
    function selesaikanAsesmen() {
        // Cek pertanyaan ke-10
        if (!jawabanUser[10]) {
            alert('Silakan pilih jawaban untuk pertanyaan ke-10 terlebih dahulu.');
            return;
        }

        // Hitung akumulasi poin untuk tiap bidang
        const skor = { datascience: 0, software: 0, governance: 0 };
        for (let i = 1; i <= totalSteps; i++) {
            const pilihan = jawabanUser[i];
            if (pilihan && skor[pilihan] !== undefined) {
                skor[pilihan]++;
            }
        }

        // Tentukan bidang dengan skor tertinggi
        let winner = 'datascience';
        let maxScore = skor.datascience;

        if (skor.software > maxScore) {
            winner = 'software';
            maxScore = skor.software;
        }
        if (skor.governance > maxScore) {
            winner = 'governance';
            maxScore = skor.governance;
        }

        // Persentase
        const pctDataScience = Math.round((skor.datascience / totalSteps) * 100);
        const pctSoftware = Math.round((skor.software / totalSteps) * 100);
        const pctGovernance = Math.round((skor.governance / totalSteps) * 100);
        const dominantPct = Math.round((maxScore / totalSteps) * 100);

        const hasilData = {
            winner: winner,
            skor: skor,
            persentase: {
                dominant: dominantPct,
                datascience: pctDataScience,
                software: pctSoftware,
                governance: pctGovernance
            },
            waktu: new Date().toISOString()
        };

        // Simpan ke localStorage agar tidak hilang saat reload
        try {
            localStorage.setItem('asesmen_hasil_si', JSON.stringify(hasilData));
        } catch (e) {
            console.warn('LocalStorage error:', e);
        }

        // Terapkan hasil ke DOM
        renderHasilAsesmen(hasilData);

        // Tutup modal
        tutupAsesmenModal();

        // Scroll halus ke section hasil
        setTimeout(() => {
            const section = document.getElementById('hasil-asesmen-section');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth' });
            }
        }, 150);
    }

    // Render hasil dan kartu dosen ke UI
    function renderHasilAsesmen(data) {
        const meta = METADATA_BIDANG[data.winner] || METADATA_BIDANG.datascience;

        // 1. Update Lingkaran Skor & Label
        const elPersen = document.getElementById('hasilPersenText');
        const elBidang = document.getElementById('hasilBidangText');
        const elBadge = document.getElementById('hasilBadgeText');
        const elDeskripsi = document.getElementById('hasilDeskripsiText');

        if (elPersen) elPersen.innerText = `${data.persentase.dominant}%`;
        if (elBidang) elBidang.innerText = meta.nama;
        if (elBadge) elBadge.innerText = meta.badge;
        if (elDeskripsi) elDeskripsi.innerText = meta.deskripsi;

        // 2. Update Breakdown Progress Bar
        const barDsVal = document.getElementById('barDataScienceVal');
        const barDsTrack = document.getElementById('barDataScienceTrack');
        const barSwVal = document.getElementById('barSoftwareVal');
        const barSwTrack = document.getElementById('barSoftwareTrack');
        const barGovVal = document.getElementById('barGovernanceVal');
        const barGovTrack = document.getElementById('barGovernanceTrack');

        if (barDsVal) barDsVal.innerText = `${data.persentase.datascience}%`;
        if (barDsTrack) barDsTrack.style.width = `${data.persentase.datascience}%`;

        if (barSwVal) barSwVal.innerText = `${data.persentase.software}%`;
        if (barSwTrack) barSwTrack.style.width = `${data.persentase.software}%`;

        if (barGovVal) barGovVal.innerText = `${data.persentase.governance}%`;
        if (barGovTrack) barGovTrack.style.width = `${data.persentase.governance}%`;

        // 3. Filter Dosen yang Cocok Berdasarkan Bidang Minat Teratas
        renderDosenRekomendasi(data.winner);
    }

    // Render kartu dosen rekomendasi sesuai bidang minat terpilih
    function renderDosenRekomendasi(bidangMinat) {
        const grid = document.getElementById('dosenRekomendasiGrid');
        const badgeCount = document.getElementById('rekomendasiCountBadge');
        if (!grid) return;

        // Filter dosen dengan bidang_minat yang sesuai
        let dosenCocok = (SEMUA_DOSEN || []).filter(d => {
            return (d.bidang_minat || '').toLowerCase() === bidangMinat.toLowerCase();
        });

        // Fallback jika tidak ada atau kurang dari 3, ambil dari seluruh dosen yang tersedia
        if (dosenCocok.length === 0) {
            dosenCocok = (SEMUA_DOSEN || []).slice(0, 3);
        }

        if (badgeCount) {
            badgeCount.innerText = `${dosenCocok.length} Dosen Cocok`;
        }

        // Generate HTML Kartu Dosen
        let html = '';
        dosenCocok.forEach(d => {
            // Tentukan URL foto (arahkan path relatif ke /storage/...)
            let fotoUrl = '';
            if (d.foto_path && d.foto_path.startsWith('http')) {
                fotoUrl = d.foto_path;
            } else if (d.foto_path) {
                const cleanPath = String(d.foto_path).replace(/^\/+/, '').replace(/^storage\//, '');
                fotoUrl = `{{ asset('storage') }}/${cleanPath}`;
            } else {
                fotoUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(d.nama)}&background=172B4D&color=ffffff&size=150`;
            }

            const mailSubject = encodeURIComponent(`Konsultasi Minat Riset Sistem Informasi (${d.keahlian || 'Umum'})`);
            const mailBody = encodeURIComponent(`Halo Bapak/Ibu ${d.nama},\n\nSaya ingin berkonsultasi mengenai topik riset/capstone terkait peminatan ${d.keahlian || ''}.\n\nTerima kasih.`);
            const emailHref = d.email ? `mailto:${d.email}?subject=${mailSubject}&body=${mailBody}` : '#';

            html += `
                <div class="bg-[#F4E6C1]/35 rounded-2xl p-5 flex flex-col justify-between items-center text-center border border-[#7BA68D]/40 shadow-xs hover:border-[#172B4D] hover:shadow-md transition-all group">
                    <div class="w-full flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-[#F4E6C1] shadow-sm mb-3.5 bg-[#F4E6C1]/40 ring-2 ring-[#7BA68D]/40 group-hover:scale-105 transition-transform shrink-0">
                            <img 
                                src="${fotoUrl}" 
                                alt="${d.nama}" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(d.nama)}&background=172B4D&color=ffffff';"
                            >
                        </div>
                        <div class="w-full text-xs text-[#2E3D1F] leading-normal space-y-1.5">
                            <h5 class="font-bold text-[#172B4D] text-sm leading-snug line-clamp-2 group-hover:text-[#F28C28] transition" title="${d.nama}">
                                ${d.nama}
                            </h5>
                            <p class="text-[11px] font-mono text-[#2E3D1F]/70 truncate">NIP: ${d.nip || '-'}</p>
                            <p class="text-[11px] text-[#2E3D1F]/80">PRODI: SISTEM INFORMASI ${d.prodi ? d.prodi : ''}</p>
                            <div class="pt-1">
                                <span class="inline-block px-2.5 py-0.5 rounded-md bg-[#172B4D]/10 text-[#172B4D] border border-[#172B4D]/20 font-bold text-[10px] uppercase leading-snug">
                                    ${(d.keahlian || 'General IT').toUpperCase()}
                                </span>
                            </div>
                        </div>
                    </div>

                    ${d.email ? `
                        <div class="w-full mt-4 pt-3 border-t border-[#7BA68D]/30">
                            <a 
                                href="${emailHref}" 
                                class="w-full py-2 px-3 rounded-xl bg-[#172B4D] hover:bg-[#F28C28] text-white font-bold text-xs text-center transition flex items-center justify-center gap-1.5 whitespace-nowrap"
                                title="Kirim email konsultasi"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>Hubungi Dosen</span>
                            </a>
                        </div>
                    ` : ''}
                </div>
            `;
        });

        grid.innerHTML = html;
    }

    // Inisialisasi awal saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        // Cek apakah ada data tersimpan di localStorage
        let savedData = null;
        try {
            const raw = localStorage.getItem('asesmen_hasil_si');
            if (raw) savedData = JSON.parse(raw);
        } catch (e) {
            console.warn('Gagal membaca saved data:', e);
        }

        if (savedData && savedData.winner) {
            renderHasilAsesmen(savedData);
        } else {
            // Default awal jika mahasiswa belum pernah ikut asesmen
            renderDosenRekomendasi('datascience');
        }

        // Close modal on outside click
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('asesmenModal');
            if (event.target === modal) {
                tutupAsesmenModal();
            }
        });

        // Close on Escape key
        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupAsesmenModal();
            }
        });
    });
</script>
@endsection

