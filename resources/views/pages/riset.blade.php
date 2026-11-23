@extends('layouts.app')

@section('content')
<main class="w-full text-slate-800 bg-white">

    <!-- 1. SECTION HERO BANNER: KEAHLIAN & PEMINATAN -->
    <section class="py-10 md:py-14 bg-gradient-to-b from-blue-50/50 via-white to-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <!-- Kicker / Tagline -->
            <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-[#D97706] mb-3">
                Eksplorasi Riset & Peminatan
            </span>

            <!-- Headline Utama -->
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#1E3A8A] tracking-tight leading-snug uppercase max-w-4xl mx-auto">
                CARI KEAHLIAN DAN<br>BIDANG MINATMU DISINI
            </h1>

            <!-- Sub-deskripsi -->
            <p class="text-slate-600 max-w-2xl mx-auto text-xs sm:text-sm md:text-base mt-3 leading-relaxed font-normal">
                Temukan bidang peminatan keilmuan yang tepat serta dosen pembimbing riset di Laboratorium Sistem Informasi Universitas Trunojoyo Madura.
            </p>

            <!-- Box Statistik -->
            <div class="mt-8 max-w-4xl mx-auto bg-[#EEF5FF] border border-blue-100 rounded-2xl p-4 sm:p-6 shadow-2xs">
                <div class="grid grid-cols-3 gap-4 sm:gap-6 items-center justify-center text-center">
                    
                    <!-- Stat 1: 30+ Penelitian -->
                    <div class="flex flex-col items-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-[#1E3A8A] tracking-tight">
                            30+
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#D97706] mt-1">
                            PENELITIAN
                        </div>
                    </div>

                    <!-- Stat 2: 30+ Dosen -->
                    <div class="flex flex-col items-center border-x border-blue-200/70 px-2 sm:px-6">
                        <div class="text-2xl sm:text-3xl font-extrabold text-[#1E3A8A] tracking-tight">
                            30+
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#D97706] mt-1">
                            DOSEN
                        </div>
                    </div>

                    <!-- Stat 3: 10+ Peminatan -->
                    <div class="flex flex-col items-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-[#1E3A8A] tracking-tight">
                            10+
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#D97706] mt-1">
                            PEMINATAN
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- 2. SECTION DOSEN RISET -->
    <section class="py-10 md:py-14 bg-[#F8FAFC] border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Judul Section: DOSEN RISET -->
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#D97706]">
                    Katalog Dosen
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-[#1E3A8A] tracking-tight uppercase mt-1.5">
                    DOSEN RISET
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-1.5">
                    Profil dosen peneliti dan kepakaran keilmuan di Program Studi Sistem Informasi UTM.
                </p>
            </div>

            <!-- Grid Kartu Dosen Dinamis dari Database Supabase -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($dosen as $d)
                    @php
                        $dosenImg = null;
                        if (!empty($d->foto_path)) {
                            $dosenImg = str_starts_with($d->foto_path, 'http') ? $d->foto_path : asset('storage/' . $d->foto_path);
                        } elseif (file_exists(public_path('wahyudi-290x300.png'))) {
                            $dosenImg = asset('wahyudi-290x300.png');
                        } else {
                            $dosenImg = 'https://ui-avatars.com/api/?name=' . urlencode($d->nama) . '&background=1E3A8A&color=ffffff';
                        }
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-8 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center text-left group">
                        <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden border-2 border-white shadow-md mb-5 bg-slate-100 ring-4 ring-blue-50 group-hover:scale-105 transition-transform duration-300 shrink-0">
                            <img src="{{ $dosenImg }}" alt="{{ $d->nama }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($d->nama) }}&background=1E3A8A&color=ffffff';">
                        </div>
                        <div class="w-full text-xs sm:text-sm font-medium text-slate-800 leading-normal space-y-2 pt-4 border-t border-slate-100">
                            <p class="font-bold text-[#1E3A8A] text-sm sm:text-base truncate group-hover:text-blue-900 transition-colors" title="{{ $d->nama }}">
                                <span class="text-slate-400 font-semibold">NAMA:</span> {{ $d->nama }}
                            </p>
                            <p><span class="text-slate-400 font-semibold">NIP :</span> {{ $d->nip ?? '-' }}</p>
                            <p><span class="text-slate-400 font-semibold">PRODI :</span> SISTEM INFORMASI {{ $d->prodi }}</p>
                            <p><span class="text-slate-400 font-semibold">KEAHLIAN :</span> <span class="inline-block bg-blue-50 text-[#1E3A8A] font-bold px-2.5 py-0.5 rounded text-xs uppercase">{{ $d->keahlian ?? 'General IT' }}</span></p>
                            @if(!empty($d->email))
                                <p class="truncate"><span class="text-slate-400 font-semibold">EMAIL :</span> <span class="text-slate-600 text-xs">{{ $d->email }}</span></p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12 text-slate-400">
                        Belum ada data profil dosen riset di database.
                    </div>
                @endforelse
            </div>

        </div>
    </section>


    <!-- 3. SECTION ALUR MENGHUBUNGI DOSEN -->
    <section class="py-10 md:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Judul Section -->
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#D97706]">
                    Alur Komunikasi
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-[#1E3A8A] tracking-tight uppercase mt-1.5">
                    ALUR MENGHUBUNGI DOSEN
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-1.5">
                    Tiga langkah terstruktur untuk mengajukan bimbingan riset atau konsultasi ke dosen.
                </p>
            </div>

            <!-- Box Container Biru Lembut #EEF5FF (max-w-5xl) -->
            <div class="bg-[#EEF5FF] border border-blue-100 rounded-2xl p-6 md:p-10 shadow-2xs max-w-5xl mx-auto relative">
                
                <!-- Garis horizontal putus-putus untuk desktop -->
                <div class="hidden md:block absolute top-18 left-[18%] right-[18%] h-0.5 border-t-2 border-dashed border-blue-200/80 z-0"></div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-12 relative z-10">
                    
                    <!-- Langkah 1: Pilih Layanan -->
                    <div class="flex flex-col items-center md:items-start text-center md:text-left">
                        <div class="w-14 h-14 rounded-full bg-[#1E3A8A] text-white font-extrabold flex items-center justify-center text-xl shadow-md shadow-blue-950/20 ring-4 ring-white shrink-0 mb-5">
                            1
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-[#1E3A8A] mb-2">
                            Pilih dosen pembimbing
                        </h3>
                        <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                            Pilih dosen berdasarkan keahlian dan bidang riset yang sesuai dari katalog dosen di atas.
                        </p>
                    </div>

                    <!-- Langkah 2: Isi Pengajuan -->
                    <div class="flex flex-col items-center md:items-start text-center md:text-left">
                        <div class="w-14 h-14 rounded-full bg-[#1E3A8A] text-white font-extrabold flex items-center justify-center text-xl shadow-md shadow-blue-950/20 ring-4 ring-white shrink-0 mb-5">
                            2
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-[#1E3A8A] mb-2">
                            Ajukan bimbingan
                        </h3>
                        <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                            Sampaikan topik riset, tujuan penelitian, dan jadwal yang diinginkan melalui formulir singkat.
                        </p>
                    </div>

                    <!-- Langkah 3: Konfirmasi Admin Lab -->
                    <div class="flex flex-col items-center md:items-start text-center md:text-left">
                        <div class="w-14 h-14 rounded-full bg-[#1E3A8A] text-white font-extrabold flex items-center justify-center text-xl shadow-md shadow-blue-950/20 ring-4 ring-white shrink-0 mb-5">
                            3
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-[#1E3A8A] mb-2">
                            Konfirmasi admin lab
                        </h3>
                        <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                            Admin laboratorium akan menghubungi Anda untuk konfirmasi jadwal dan persyaratan.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- 4. SECTION EKSPLORASI BIDANG MINAT -->
    <section class="py-10 md:py-14 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
            <div class="max-w-4xl mx-auto">
                
                <!-- Kicker -->
                <div class="text-center sm:text-left mb-2">
                    <span class="text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#D97706]">
                        EKSPLORASI BIDANG MINAT
                    </span>
                </div>

                <!-- Big Question Headline -->
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#1E3A8A] tracking-tight leading-tight mb-3">
                    belum yakin dengan bidang minatmu ?
                </h2>

                <!-- Paragraph Description -->
                <p class="text-slate-600 text-sm md:text-base leading-relaxed font-normal mb-6 max-w-3xl">
                    Ikuti asesmen singkat berbasis kasus industri untuk mengetahui rekomendasi bidang minat yang cocok dengangaya belajar dan keunggulan teknismu.
                </p>

                <!-- Wide Action Button: Mulai Test Bidang Minat -->
                <div>
                    <button 
                        type="button" 
                        onclick="bukaAsesmenModal()"
                        class="w-full py-3 px-6 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-white font-bold text-sm sm:text-base shadow-sm shadow-amber-500/20 hover:shadow-md transition-all active:scale-98 text-center inline-flex items-center justify-center gap-2 cursor-pointer max-w-lg mx-auto"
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
    <section id="hasil-asesmen-section" class="py-10 md:py-14 bg-[#F8FAFC] border-t border-slate-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto">
                
                <!-- Header Bar Pill: Hasil asesmen anda (Warna Navy Elegan) -->
                <div class="w-full py-3 px-6 rounded-xl bg-[#1E3A8A] text-white font-bold text-sm sm:text-base text-center shadow-xs mb-6 tracking-wide flex items-center justify-between">
                    <span class="w-6"></span>
                    <span class="tracking-wide uppercase">Hasil asesmen anda</span>
                    <button 
                        type="button" 
                        onclick="bukaAsesmenModal()" 
                        class="text-xs bg-white/10 hover:bg-white/20 text-blue-100 hover:text-white px-3 py-1 rounded-lg transition flex items-center gap-1.5"
                        title="Ulangi Asesmen"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="hidden sm:inline">Ulangi Tes</span>
                    </button>
                </div>

                <!-- Outer Container Box Bersih & Elegan -->
                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-xs">
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">
                        
                        <!-- Kolom Kiri: Score Circle & Breakdown Hasil Minat -->
                        <div class="md:col-span-5 bg-gradient-to-br from-blue-50/80 via-[#EEF5FF] to-blue-50/50 rounded-2xl p-6 sm:p-7 flex flex-col justify-between border border-blue-100 shadow-sm">
                            
                            <div class="flex flex-col items-center text-center">
                                <!-- Circle Percentage -->
                                <div class="relative w-32 h-32 sm:w-36 sm:h-36 rounded-full bg-white flex flex-col items-center justify-center shadow-md border-4 border-[#1E3A8A] transition-all">
                                    <span id="hasilPersenText" class="text-3xl sm:text-4xl font-extrabold text-[#1E3A8A] tracking-tight">
                                        80%
                                    </span>
                                    <span class="text-[10px] uppercase font-bold text-slate-400 mt-0.5">Kecocokan</span>
                                </div>

                                <!-- Label Minat -->
                                <h3 id="hasilBidangText" class="text-lg sm:text-xl font-extrabold text-[#1E3A8A] mt-4 uppercase tracking-tight">
                                    Data Science & AI
                                </h3>

                                <span id="hasilBadgeText" class="inline-block px-3.5 py-1 bg-amber-100/90 text-amber-900 text-xs font-bold rounded-full mt-2 border border-amber-300/80">
                                    Peminatan Paling Dominan
                                </span>

                                <p id="hasilDeskripsiText" class="text-xs text-slate-600 mt-3 leading-relaxed max-w-xs">
                                    Fokus pada eksplorasi big data, analitik statistik, machine learning, dan business intelligence untuk pengambilan keputusan strategis.
                                </p>
                            </div>

                            <!-- Breakdown Bar Persentase 3 Bidang Minat -->
                            <div class="mt-6 pt-5 border-t border-blue-200/60 w-full space-y-3 text-xs">
                                <div class="font-bold text-[#1E3A8A] text-[11px] uppercase tracking-wider mb-2">
                                    Distribusi Minat Keilmuan
                                </div>
                                
                                <!-- Bar Data Science -->
                                <div>
                                    <div class="flex justify-between text-slate-700 font-semibold mb-1">
                                        <span>Data Science & AI</span>
                                        <span id="barDataScienceVal" class="text-[#1E3A8A] font-bold">80%</span>
                                    </div>
                                    <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                                        <div id="barDataScienceTrack" class="bg-[#1E3A8A] h-2 rounded-full transition-all duration-700" style="width: 80%;"></div>
                                    </div>
                                </div>

                                <!-- Bar Software Engineering -->
                                <div>
                                    <div class="flex justify-between text-slate-700 font-semibold mb-1">
                                        <span>Software Engineering</span>
                                        <span id="barSoftwareVal" class="text-[#D97706] font-bold">10%</span>
                                    </div>
                                    <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                                        <div id="barSoftwareTrack" class="bg-[#F59E0B] h-2 rounded-full transition-all duration-700" style="width: 10%;"></div>
                                    </div>
                                </div>

                                <!-- Bar IT Governance -->
                                <div>
                                    <div class="flex justify-between text-slate-700 font-semibold mb-1">
                                        <span>IT Governance & Audit</span>
                                        <span id="barGovernanceVal" class="text-emerald-700 font-bold">10%</span>
                                    </div>
                                    <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                                        <div id="barGovernanceTrack" class="bg-emerald-600 h-2 rounded-full transition-all duration-700" style="width: 10%;"></div>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- Kolom Kanan: Rekomendasi Dosen Pembimbing Sesuai Minat -->
                        <div class="md:col-span-7 flex flex-col justify-between">
                            
                            <div>
                                <!-- Judul Rekomendasi Dosen -->
                                <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                                    <h4 class="text-base sm:text-lg font-bold text-[#1E3A8A] flex items-center gap-2">
                                        <svg class="w-5 h-5 text-[#F59E0B]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span>Rekomendasi Dosen Pembimbing Riset</span>
                                    </h4>
                                    <span id="rekomendasiCountBadge" class="text-xs bg-blue-100 text-[#1E3A8A] font-bold px-2.5 py-0.5 rounded-full">
                                        3 Dosen Cocok
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500 mb-5">
                                    Dosen-dosen berikut memiliki fokus riset, publikasi, dan keahlian yang paling relevan dengan profil minat asesmenmu:
                                </p>

                                <!-- Grid Kartu Dosen Rekomendasi Dinamis -->
                                <div id="dosenRekomendasiGrid" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <!-- Diisi secara dinamis oleh JavaScript -->
                                </div>
                            </div>

                            <!-- Tombol Aksi Bawah -->
                            <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                                <span class="text-slate-500">
                                    Ingin konsultasi langsung? Hubungi dosen atau ajukan topik melalui lab.
                                </span>
                                <a 
                                    href="#alur-bimbingan" 
                                    class="inline-flex items-center gap-1.5 font-bold text-[#1E3A8A] hover:text-[#D97706] transition"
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
<div id="asesmenModal" class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-sm items-center justify-center p-3 sm:p-4 transition-all" style="display: none;">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl overflow-hidden border border-slate-200 flex flex-col max-h-[92vh] animate-fade-in">
        
        <!-- Modal Header -->
        <div class="bg-[#1E3A8A] px-5 sm:px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#F59E0B] animate-pulse"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Asesmen Peminatan Keilmuan</span>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-white mt-0.5">Uji Kecocokan Bidang Minat Sistem Informasi</h3>
                <p class="text-xs text-blue-100 hidden sm:block">Laboratorium Sistem Informasi Universitas Trunojoyo Madura</p>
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
        <div class="bg-slate-50 px-5 sm:px-6 py-3 border-b border-slate-200/80 shrink-0">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-600 mb-1.5">
                <span class="flex items-center gap-1.5 text-[#1E3A8A]">
                    <svg class="w-4 h-4 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Pertanyaan <strong id="wizardStepIndicator">1</strong> dari 10</span>
                </span>
                <span id="wizardProgressPct" class="font-bold text-[#1E3A8A]">10%</span>
            </div>
            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                <div id="wizardProgressBar" class="bg-gradient-to-r from-[#1E3A8A] to-[#F59E0B] h-2 rounded-full transition-all duration-300" style="width: 10%;"></div>
            </div>
        </div>

        <!-- Wizard Questions Container (Scrollable) -->
        <div class="p-5 sm:p-6 overflow-y-auto flex-1">
            <form id="formAsesmenWizard" onsubmit="event.preventDefault();" class="space-y-6">
                
                <!-- PERTANYAAN 1 -->
                <div class="wizard-step" id="step-1">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        1. Topik Tugas Akhir & Skripsi
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Tema proyek riset atau skripsi apa yang paling ingin kamu teliti dan selesaikan?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(1, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q1" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Kecerdasan Buatan & Big Data Analytics</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Membangun model machine learning untuk memprediksi tren bisnis, sentimen pasar, atau klasifikasi data cerdas.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(1, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q1" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Rekayasa Perangkat Lunak Web & Mobile</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Merancang arsitektur aplikasi enterprise, portal web terintegrasi, microservices, atau aplikasi mobile terdistribusi.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(1, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q1" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Tata Kelola TI, Audit & Arsitektur Enterprise</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Audit kepatuhan keamanan informasi (ISO 27001), evaluasi maturitas TI (COBIT), atau blueprint arsitektur TOGAF.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 2 -->
                <div class="wizard-step hidden" id="step-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        2. Minat Mata Kuliah
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Kelompok mata kuliah kurikulum Sistem Informasi yang paling memicu antusiasmemu?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(2, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q2" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Data Mining & Business Intelligence</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Data Mining, Basis Data Lanjutan, Statistika Terapan, dan Data Warehouse.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(2, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q2" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Pemrograman & Rekayasa Perangkat Lunak</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Pemrograman Web, PBO (OOP), Pemrograman Mobile, dan Rekayasa Perangkat Lunak.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(2, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q2" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Manajemen Strategis & Audit TI</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Tata Kelola TI, Audit SI, Manajemen Proyek TI, dan Manajemen Risiko TI.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 3 -->
                <div class="wizard-step hidden" id="step-3">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        3. Eksplorasi Tools & Teknologi
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Stack teknologi atau perangkat lunak mana yang paling ingin kamu kuasai secara mendalam?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(3, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q3" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Eksplorasi Data & Analytics Stack</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Python (Pandas, Scikit-learn), Tableau, Power BI, SQL Kompleks, dan Jupyter Notebook.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(3, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q3" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Modern Application Development Frameworks</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Laravel, React.js / Vue.js, Flutter, Docker, Git / GitHub, dan PostgreSQL.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(3, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q3" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Standar Framework Tata Kelola & Modeling</div>
                                    <div class="text-xs text-slate-600 mt-0.5">COBIT 2019, ITIL 4, TOGAF 10, BPMN (Bizagi / Camunda), dan NIST Cybersecurity.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 4 -->
                <div class="wizard-step hidden" id="step-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        4. Karakteristik Problem Solving
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Tipe tantangan di dunia industri yang paling menarik bagimu untuk dipecahkan?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(4, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q4" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Menemukan Pola Tersembunyi dari Timbunan Data</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Menganalisis anomali dan relasi sebab-akibat pada data transaksi untuk rekomendasi keputusan eksekutif.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(4, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q4" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Membangun Sistem Aplikasi yang Cepat & Bebas Kendala</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Membuat aplikasi yang mampu melayani ribuan request serentak dengan antarmuka yang ramah pengguna.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(4, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q4" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Menyelaraskan Investasi TI dengan Strategi Korporat</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Memastikan biaya proyek TI tepat sasaran, patuh regulasi hukum privasi data, dan bebas kebocoran risiko.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 5 -->
                <div class="wizard-step hidden" id="step-5">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        5. Gaya Belajar di Praktikum Lab
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Saat sesi praktikum di lab komputer, aktivitas mana yang membuatmu paling fokus dan betah?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(5, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q5" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Data Cleansing & Modeling Statistik</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Membersihkan missing values, membuat visualisasi heatmap/scatter plot, dan mengukur akurasi model.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(5, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q5" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Slicing UI & Logika Backend Controller</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Menghubungkan view antarmuka ke database, menulis algoritma routing, dan melakukan testing API.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(5, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q5" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Perancangan Proses Bisnis & SOP</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Memetakan swimlane BPMN, menyusun matriks RACI tata kelola, dan menyusun kuesioner audit kematangan TI.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 6 -->
                <div class="wizard-step hidden" id="step-6">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        6. Aspirasi Karier Masa Depan
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Posisi karier profesional apa yang paling kamu cita-citakan setelah lulus S1 Sistem Informasi?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(6, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q6" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Data Scientist / Data Analyst / AI Specialist</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Pakar pengolah data besar, pengembang model kecerdasan buatan, atau konsultan analitik bisnis.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(6, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q6" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Software Engineer / Fullstack Developer / Tech Lead</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Arsitek sistem piranti lunak, insinyur web/mobile, atau tech leader dalam pengembangan produk digital.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(6, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q6" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">IT Auditor / Enterprise Architect / Chief Information Officer (CIO)</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Konsultan kepatuhan keamanan informasi, arsitek transformasi digital, atau manajer strategis TI perusahaan.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 7 -->
                <div class="wizard-step hidden" id="step-7">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        7. Bentuk Portofolio Unggulan
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Bentuk hasil karya (deliverable) apa yang paling membuatmu bangga saat memamerkannya di portofolio?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(7, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q7" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Dashboard Eksekutif & Temuan Analitik Data</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Visualisasi interaktif yang menyajikan insight bernilai tinggi dari dataset nyata.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(7, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q7" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Aplikasi Live yang Diakses Pengguna Publik</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Produk perangkat lunak interaktif yang berjalan mulus, rapi, dan memecahkan kendala pengguna nyata.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(7, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q7" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Blueprint Enterprise Architecture & Laporan Audit TI</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Dokumen arsitektur komprehensif penataan sistem TI instansi serta analisis mitigasi risikonya.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 8 -->
                <div class="wizard-step hidden" id="step-8">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        8. Peran Alami dalam Tim
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Dalam tugas kelompok mata kuliah Sistem Informasi, peran apa yang secara spontan kamu ambil?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(8, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q8" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Spesialis Analisis Data & Validasi Temuan</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Mengumpulkan dataset, menguji model statistik, dan merumuskan inferensi kuantitatif.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(8, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q8" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Lead Programmer & Technical Builder</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Merancang struktur basis data, mengintegrasikan komponen sistem, dan menulis kode aplikasi.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(8, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q8" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Project Manager & Penanggung Jawab Kualitas</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Mengatur jadwal deliverable, menyusun dokumentasi spesifikasi kebutuhan, dan menjaga standar kualitas.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 9 -->
                <div class="wizard-step hidden" id="step-9">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        9. Pendekatan Troubleshooting
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Ketika sebuah sistem operasional di instansi sering mengalami kegagalan, apa investigasi pertamamu?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(9, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q9" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Menganalisis Riwayat Log Kejadian & Anomali Data</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Menggali riwayat error log secara analitik untuk mendeteksi akar penyebab kegagalan berkala.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(9, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q9" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Memeriksa Kode Program & Mengatasi Celah Bug</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Debugging arsitektur kode, optimasi query database yang lambat, dan memvalidasi exception handling.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(9, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q9" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Mengevaluasi SOP, Kontrol Akses & Kepatuhan SLA</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Meninjau kepatuhan prosedur operasional, hak akses pengguna, dan tata kelola keamanan informasi.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- PERTANYAAN 10 -->
                <div class="wizard-step hidden" id="step-10">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E3A8A] mb-2">
                        10. Dampak & Nilai Tambah Utama
                    </span>
                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mb-4 leading-snug">
                        Nilai tambah (value creation) apa yang paling ingin kamu kontribusikan bagi kemajuan instansi?
                    </h4>
                    <div class="space-y-2.5">
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(10, 'datascience', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q10" value="datascience" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Keputusan Strategis Berbasis Bukti Data Presisi</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Membantu organisasi bergerak cepat dengan wawasan analitik dan prediksi masa depan bisnis yang akurat.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(10, 'software', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q10" value="software" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Transformasi Digital & Otomasi Kerja Terpadu</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Menciptakan aplikasi yang menghemat waktu ribuan orang dan mendigitalkan alur kerja manual.</div>
                                </div>
                            </div>
                        </label>
                        <label class="option-card block p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer" onclick="pilihOpsi(10, 'governance', this)">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="q10" value="governance" class="mt-1 text-[#1E3A8A] focus:ring-[#1E3A8A]">
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-[#1E3A8A]">Keberlanjutan Organisasi, Keamanan & Tata Kelola Prima</div>
                                    <div class="text-xs text-slate-600 mt-0.5">Menjamin investasi teknologi informasi aman, sesuai regulasi hukum, dan terlindungi dari ancaman siber.</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

            </form>
        </div>

        <!-- Wizard Navigation Footer -->
        <div class="bg-slate-50 px-5 sm:px-6 py-4 border-t border-slate-200/80 flex items-center justify-between shrink-0">
            <div>
                <button 
                    type="button" 
                    id="btnWizardPrev"
                    onclick="navigasiStep(-1)" 
                    class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs sm:text-sm transition flex items-center gap-1.5 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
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
                    class="px-3.5 py-2 rounded-xl text-slate-500 hover:text-slate-800 text-xs sm:text-sm font-medium transition cursor-pointer"
                >
                    Tutup
                </button>

                <!-- Tombol Selanjutnya -->
                <button 
                    type="button" 
                    id="btnWizardNext"
                    onclick="navigasiStep(1)" 
                    class="px-5 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-blue-900 text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center gap-1.5 cursor-pointer"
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
                    class="px-6 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-white font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 transition flex items-center gap-2 cursor-pointer active:scale-95"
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
            warnaCircle: '#1E3A8A'
        },
        software: {
            nama: 'Software Engineering',
            badge: 'Peminatan Paling Dominan',
            deskripsi: 'Fokus pada rekayasa perangkat lunak enterprise, pengembangan aplikasi web/mobile modern, arsitektur microservices, dan solusi komputasi awan.',
            warnaCircle: '#D97706'
        },
        governance: {
            nama: 'IT Governance & EA',
            badge: 'Peminatan Paling Dominan',
            deskripsi: 'Fokus pada audit sistem informasi, mitigasi risiko TI, penyelarasan strategis bisnis-TI (COBIT/ITIL), dan perancangan Enterprise Architecture (TOGAF).',
            warnaCircle: '#047857'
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
                c.classList.remove('border-[#1E3A8A]', 'bg-blue-50/70', 'ring-2', 'ring-blue-500/20');
                c.classList.add('border-slate-200');
            });
            if (element) {
                element.classList.remove('border-slate-200');
                element.classList.add('border-[#1E3A8A]', 'bg-blue-50/70', 'ring-2', 'ring-blue-500/20');
                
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
            // Tentukan URL foto
            let fotoUrl = '';
            if (d.foto_path && d.foto_path.startsWith('http')) {
                fotoUrl = d.foto_path;
            } else if (d.foto_path) {
                fotoUrl = `{{ asset('/') }}${d.foto_path}`;
            } else {
                fotoUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(d.nama)}&background=1E3A8A&color=ffffff&size=150`;
            }

            const mailSubject = encodeURIComponent(`Konsultasi Minat Riset Sistem Informasi (${d.keahlian || 'Umum'})`);
            const mailBody = encodeURIComponent(`Halo Bapak/Ibu ${d.nama},\n\nSaya ingin berkonsultasi mengenai topik riset/capstone terkait peminatan ${d.keahlian || ''}.\n\nTerima kasih.`);
            const emailHref = d.email ? `mailto:${d.email}?subject=${mailSubject}&body=${mailBody}` : '#';

            html += `
                <div class="bg-[#F8FAFC] rounded-2xl p-5 flex flex-col justify-between items-center text-left border border-slate-200/80 shadow-xs hover:border-blue-300 hover:shadow-md transition-all group">
                    <div class="w-full flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-white shadow-sm mb-3 bg-slate-100 ring-2 ring-blue-100 group-hover:scale-105 transition-transform shrink-0">
                            <img 
                                src="${fotoUrl}" 
                                alt="${d.nama}" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(d.nama)}&background=1E3A8A&color=ffffff';"
                            >
                        </div>
                        <div class="w-full text-xs text-slate-700 leading-normal space-y-1.5">
                            <p class="font-bold text-[#1E3A8A] text-xs sm:text-sm line-clamp-1 group-hover:text-blue-900 transition" title="${d.nama}">
                                <span class="text-slate-400 font-medium">NAMA:</span> ${d.nama}
                            </p>
                            <p class="truncate"><span class="text-slate-400 font-medium">NIP :</span> ${d.nip || '-'}</p>
                            <p class="truncate"><span class="text-slate-400 font-medium">PRODI :</span> SISTEM INFORMASI ${d.prodi ? d.prodi : ''}</p>
                            <p class="line-clamp-2"><span class="text-slate-400 font-medium">KEAHLIAN :</span> <span class="text-[#1E3A8A] font-bold">${(d.keahlian || 'General IT').toUpperCase()}</span></p>
                        </div>
                    </div>

                    ${d.email ? `
                        <div class="w-full mt-4 pt-3 border-t border-slate-200/70">
                            <a 
                                href="${emailHref}" 
                                class="w-full py-1.5 px-3 rounded-lg bg-blue-50 hover:bg-[#1E3A8A] text-[#1E3A8A] hover:text-white font-bold text-[11px] text-center transition flex items-center justify-center gap-1.5"
                                title="Kirim email konsultasi"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

