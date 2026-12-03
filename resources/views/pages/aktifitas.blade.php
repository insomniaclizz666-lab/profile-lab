@extends('layouts.app')

@push('styles')
<!-- Font Awesome 6 CDN untuk ikonografi standar industri -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- ScrollCraft Animation Library Stylesheet (dengan graceful fallback) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/scrollcraft@1.0.1/dist/scrollcraft.min.css" onerror="this.onerror=null; window.scrollCraftStyleFailed=true;">

<style>
    /* Dukungan animasi ScrollCraft & Fallback IntersectionObserver */
    [data-scrollcraft], [data-sc] {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .sc-visible, [data-scrollcraft].sc-revealed, [data-sc].sc-revealed {
        opacity: 1 !important;
        transform: translateY(0) scale(1) !important;
    }

    /* Dukungan Aksesibilitas: prefers-reduced-motion */
    @media (prefers-reduced-motion: reduce) {
        *, ::before, ::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
        [data-scrollcraft], [data-sc] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }

    /* Kalender Grid Transition Styling */
    .cal-day-cell {
        min-height: 80px;
        transition: all 0.2s ease;
    }
    @media (min-width: 640px) {
        .cal-day-cell {
            min-height: 104px;
        }
    }
</style>
@endpush

@section('content')
{{-- Flash message: tampilkan dari session setelah redirect --}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof showToast === 'function') {
            showToast('{{ addslashes(session('success')) }}');
        }
    });
</script>
@endif
@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('toast-notification');
        const toastMsg = document.getElementById('toast-message');
        const toastIcon = toast?.querySelector('.fa-circle-check');
        if (toast) {
            if (toastMsg) toastMsg.textContent = '{{ addslashes(session('error')) }}';
            if (toastIcon) toastIcon.className = 'fa-solid fa-circle-xmark text-lg';
            toast.querySelector('.rounded-xl')?.classList.replace('bg-emerald-500/20', 'bg-rose-500/20');
            toast.querySelector('.rounded-xl')?.classList.replace('text-emerald-400', 'text-rose-400');
            toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
                toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
            }, 5000);
        }
    });
</script>
@endif
@php
    /**
     * Fallback Data Dummy Aktivitas Laboratorium.
     * Jika Controller mengirimkan $events atau $archives, Blade akan memprioritaskannya.
     * Struktur data dibuat komprehensif, mencakup variasi kategori dan status.
     */
    $events = $events ?? [
        [
            'id' => 1,
            'title' => 'Workshop UI/UX Design & Prototyping Modern dengan Figma',
            'slug' => 'workshop-ui-ux-design-figma',
            'category' => 'Workshop', // Workshop | Praktikum | Sharing Session
            'status' => 'Akan Datang', // Akan Datang | Berlangsung | Selesai
            'date' => '2026-11-12',
            'date_formatted' => '12 Nov 2026',
            'time' => '09:00 - 12:00 WIB',
            'location' => 'Lab Komputer 2 & Hybrid Zoom',
            'description' => 'Mempelajari metodologi Design Thinking, wireframing, high-fidelity UI design, component variants, hingga prototyping interaktif dengan studi kasus riil sistem informasi kampus.',
            'thumbnail' => 'https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?auto=format&fit=crop&w=800&q=80',
            'mentor' => [
                'name' => 'Fahmi Pratama, S.Kom.',
                'role' => 'Alumni & Lead Product Designer',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=160&q=80',
            ],
        ],
        [
            'id' => 2,
            'title' => 'Praktikum Intensif: Advanced Laravel 11 & Clean API Architecture',
            'slug' => 'praktikum-laravel-api',
            'category' => 'Praktikum',
            'status' => 'Berlangsung',
            'date' => '2026-11-05',
            'date_formatted' => '05 Nov 2026',
            'time' => '13:00 - 16:30 WIB',
            'location' => 'Lab Rekayasa Perangkat Lunak',
            'description' => 'Implementasi Clean Architecture, repository pattern, automated testing dengan Pest, serta security hardening pada RESTful API berbasis Laravel untuk skala enterprise.',
            'thumbnail' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
            'mentor' => [
                'name' => 'Dr. Aris Sugiharto, M.Kom.',
                'role' => 'Dosen Pembina Lab RPL',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=160&q=80',
            ],
        ],
        [
            'id' => 3,
            'title' => 'Sharing Session: Roadmap Karier Cloud Engineer & DevSecOps di Big Tech',
            'slug' => 'sharing-session-cloud-engineer',
            'category' => 'Sharing Session',
            'status' => 'Akan Datang',
            'date' => '2026-11-18',
            'date_formatted' => '18 Nov 2026',
            'time' => '19:30 - 21:30 WIB',
            'location' => 'Online Live Zoom & Youtube Stream',
            'description' => 'Eksplorasi langkah strategis meniti karier DevOps/Cloud, persiapan sertifikasi internasional (AWS/GCP), dan kiat menembus seleksi tech company terkemuka.',
            'thumbnail' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80',
            'mentor' => [
                'name' => 'Bima Kusuma, M.T.',
                'role' => 'Alumni / Senior DevOps Engineer',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=160&q=80',
            ],
        ],
        [
            'id' => 4,
            'title' => 'Hands-on Bootcamp: Data Analytics & Dashboarding with Python & SQL',
            'slug' => 'bootcamp-data-analytics',
            'category' => 'Workshop',
            'status' => 'Akan Datang',
            'date' => '2026-11-22',
            'date_formatted' => '22 Nov 2026',
            'time' => '08:30 - 15:00 WIB',
            'location' => 'Lab Data & Kecerdasan Buatan',
            'description' => 'Eksplorasi exploratory data analysis (EDA), data wrangling dengan Pandas, visualisasi Matplotlib & Seaborn, hingga deployment interactive dashboard Streamlit.',
            'thumbnail' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
            'mentor' => [
                'name' => 'Nabila Rahmawati, S.Tr.Kom.',
                'role' => 'Asisten Lab Basis Data',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=160&q=80',
            ],
        ],
        [
            'id' => 5,
            'title' => 'Praktikum Mandiri: Docker Containerization & CI/CD Pipeline',
            'slug' => 'praktikum-docker-cicd',
            'category' => 'Praktikum',
            'status' => 'Akan Datang',
            'date' => '2026-11-27',
            'date_formatted' => '27 Nov 2026',
            'time' => '10:00 - 13:00 WIB',
            'location' => 'Lab Jaringan Komputer',
            'description' => 'Praktik langsung packaging aplikasi microservices dengan Dockerfile, Docker Compose, serta integrasi automasi pengujian dan deployment via GitHub Actions.',
            'thumbnail' => 'https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=800&q=80',
            'mentor' => [
                'name' => 'Rizky Maulana',
                'role' => 'Koordinator Asisten Lab',
                'avatar' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=160&q=80',
            ],
        ],
        [
            'id' => 6,
            'title' => 'Sharing Session: Penulisan Proposal Skripsi & Publikasi Jurnal SINTA',
            'slug' => 'sharing-session-skripsi-jurnal',
            'category' => 'Sharing Session',
            'status' => 'Selesai',
            'date' => '2026-10-20',
            'date_formatted' => '20 Okt 2026',
            'time' => '14:00 - 16:30 WIB',
            'location' => 'Ruang Seminar Lab SI Lt. 2',
            'description' => 'Bedah kiat menyusun rumusan masalah, sistematika tinjauan pustaka, penggunaan reference manager Zotero, dan strategi submit ke jurnal ilmiah terindeks SINTA.',
            'thumbnail' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80',
            'mentor' => [
                'name' => 'Prof. Dr. Ir. Indah Wahyuni, M.T.',
                'role' => 'Dosen Peneliti & Reviewer',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=160&q=80',
            ],
        ],
    ];

    $archives = $archives ?? [
        [
            'id' => 1,
            'date' => '2026-10-20',
            'date_formatted' => '20 Okt 2026',
            'title' => 'Sharing Session: Penulisan Proposal Skripsi & Publikasi Jurnal SINTA',
            'category' => 'Sharing Session',
            'status' => 'Selesai',
            'materials' => [
                ['type' => 'pdf', 'name' => 'Panduan Skripsi.pdf', 'url' => '#'],
                ['type' => 'ppt', 'name' => 'Slide Presentasi.pptx', 'url' => '#'],
            ],
            'github' => null,
        ],
        [
            'id' => 2,
            'date' => '2026-10-14',
            'date_formatted' => '14 Okt 2026',
            'title' => 'Workshop Microservices with Go & gRPC Protocol',
            'category' => 'Workshop',
            'status' => 'Selesai',
            'materials' => [
                ['type' => 'pdf', 'name' => 'Modul gRPC Go.pdf', 'url' => '#'],
            ],
            'github' => 'https://github.com/wargalab-si/workshop-go-grpc',
        ],
        [
            'id' => 3,
            'date' => '2026-09-28',
            'date_formatted' => '28 Sep 2026',
            'title' => 'Praktikum Terjadwal: Database Optimization & Indexing di PostgreSQL',
            'category' => 'Praktikum',
            'status' => 'Selesai',
            'materials' => [
                ['type' => 'pdf', 'name' => 'Modul Query Optimization.pdf', 'url' => '#'],
                ['type' => 'ppt', 'name' => 'Explain Analyze Slides.pptx', 'url' => '#'],
            ],
            'github' => 'https://github.com/wargalab-si/praktikum-db-indexing',
        ],
        [
            'id' => 4,
            'date' => '2026-09-15',
            'date_formatted' => '15 Sep 2026',
            'title' => 'Workshop React 19 & Tailwind CSS v4 Component Systems',
            'category' => 'Workshop',
            'status' => 'Selesai',
            'materials' => [
                ['type' => 'pdf', 'name' => 'React 19 Architecture Guide.pdf', 'url' => '#'],
            ],
            'github' => 'https://github.com/wargalab-si/react19-tailwind4-starter',
        ],
        [
            'id' => 5,
            'date' => '2026-08-30',
            'date_formatted' => '30 Agu 2026',
            'title' => 'Sharing Session: Menembus Beasiswa IISMA & Magang MSIB Kemendikbud',
            'category' => 'Sharing Session',
            'status' => 'Selesai',
            'materials' => [
                ['type' => 'ppt', 'name' => 'Roadmap & Essay Portfolio.pptx', 'url' => '#'],
                ['type' => 'pdf', 'name' => 'Checklist Berkas IISMA.pdf', 'url' => '#'],
            ],
            'github' => null,
        ],
        [
            'id' => 6,
            'date' => '2026-08-12',
            'date_formatted' => '12 Agu 2026',
            'title' => 'Praktikum Pemrograman Web Lanjut: Fullstack Inertia.js & Vue',
            'category' => 'Praktikum',
            'status' => 'Selesai',
            'materials' => [
                ['type' => 'pdf', 'name' => 'Panduan Lab Inertia.pdf', 'url' => '#'],
            ],
            'github' => 'https://github.com/wargalab-si/praktikum-inertia-vue',
        ],
    ];
@endphp

<main class="w-full text-[#2E3D1F] bg-[#FAF6EB] min-h-screen">

    <!-- ==========================================
         1. HERO BANNER: AGENDA & AKTIVITAS LABORATORIUM
         ========================================== -->
    <header class="py-10 md:py-14 bg-[#172B4D] border-b border-[#7BA68D]/30 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <!-- Kicker / Tagline -->
            <span class="inline-block text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#F28C28] mb-3">
                <i class="fa-solid fa-calendar-days text-[#F28C28] mr-1.5"></i> Agenda & Aktivitas Laboratorium
            </span>

            <!-- Judul H1 -->
            <h1 data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="200" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-tight uppercase max-w-4xl mx-auto">
                AGENDA & AKTIVITAS<br><span class="text-[#F4E6C1]">LABORATORIUM SISTEM INFORMASI</span>
            </h1>

            <!-- Subjudul -->
            <p data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="300" class="text-[#F4E6C1]/90 max-w-2xl mx-auto text-xs sm:text-sm md:text-base mt-3 leading-relaxed font-normal">
                Tingkatkan keahlian teknis melalui rangkaian workshop praktis, praktikum terstruktur, dan sharing session eksklusif bersama asisten, dosen, serta praktisi industri.
            </p>

            <!-- Bilah Pencarian & Dropdown Filter -->
            <div data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="400" class="mt-6 max-w-3xl mx-auto">
                <div class="bg-[#0F1E38] border border-[#7BA68D]/35 p-3 sm:p-4 rounded-2xl shadow-xs flex flex-col md:flex-row gap-3 items-center">
                    
                    <!-- Search Input Real-Time -->
                    <div class="relative flex-1 w-full">
                        <label for="event-search" class="sr-only">Cari workshop, praktikum, atau mentor</label>
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7BA68D]">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </span>
                        <input 
                            type="text" 
                            id="event-search" 
                            placeholder="Cari workshop, praktikum, atau mentor..." 
                            class="w-full pl-10 pr-10 py-2 sm:py-2.5 bg-[#FFFDF7] text-[#2E3D1F] placeholder-[#2E3D1F]/45 text-xs sm:text-sm rounded-xl border border-[#7BA68D]/50 focus:outline-none focus:ring-2 focus:ring-[#F28C28] focus:border-[#F28C28] shadow-2xs transition"
                            aria-label="Cari kegiatan laboratorium"
                        >
                        <!-- Clear Button (Muncul jika ada teks) -->
                        <button 
                            type="button" 
                            id="search-clear-btn" 
                            class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-[#2E3D1F]/50 hover:text-[#172B4D] focus:outline-none"
                            aria-label="Bersihkan pencarian"
                        >
                            <i class="fa-solid fa-circle-xmark text-sm"></i>
                        </button>
                    </div>

                    <!-- Dropdown Filter: Kategori & Status -->
                    <div class="flex flex-col sm:flex-row gap-2.5 w-full md:w-auto">
                        <!-- Filter Kategori -->
                        <div class="relative w-full sm:w-40">
                            <label for="filter-category" class="sr-only">Filter Kategori</label>
                            <select 
                                id="filter-category" 
                                class="w-full py-2 sm:py-2.5 pl-3 pr-8 bg-[#FFFDF7] text-[#2E3D1F] text-xs sm:text-sm rounded-xl border border-[#7BA68D]/50 font-medium focus:outline-none focus:ring-2 focus:ring-[#F28C28] focus:border-[#F28C28] shadow-2xs appearance-none cursor-pointer"
                            >
                                <option value="all">Semua Kategori</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Praktikum">Praktikum</option>
                                <option value="Sharing Session">Sharing Session</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[#172B4D]">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>

                        <!-- Filter Status -->
                        <div class="relative w-full sm:w-40">
                            <label for="filter-status" class="sr-only">Filter Status</label>
                            <select 
                                id="filter-status" 
                                class="w-full py-2 sm:py-2.5 pl-3 pr-8 bg-[#FFFDF7] text-[#2E3D1F] text-xs sm:text-sm rounded-xl border border-[#7BA68D]/50 font-medium focus:outline-none focus:ring-2 focus:ring-[#F28C28] focus:border-[#F28C28] shadow-2xs appearance-none cursor-pointer"
                            >
                                <option value="all">Semua Status</option>
                                <option value="Akan Datang">Akan Datang</option>
                                <option value="Berlangsung">Berlangsung</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[#172B4D]">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </header>


    <!-- ==========================================
         2. HEADER SEKSI & TOGGLE TAMPILAN
         Penghitung kegiatan & Segmented Switcher (Kartu vs Kalender)
         ========================================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-[#7BA68D]/35 pb-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-[#172B4D] text-[#F4E6C1] text-[11px] font-bold uppercase tracking-[0.18em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Jadwal & Agenda
                </span>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-[#172B4D] tracking-tight uppercase flex items-center gap-2.5 mt-2">
                    <span>Daftar Kegiatan</span>
                    <span id="event-counter" class="text-xs font-bold px-3 py-1 rounded-full bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40">
                        Menampilkan {{ count($events) }} kegiatan
                    </span>
                </h2>
                <p class="text-xs sm:text-sm text-[#2E3D1F]/80 mt-1">Eksplorasi jadwal kegiatan akademik, workshop, dan agenda laboratorium terkini.</p>
            </div>

            <!-- Segmented Control Switcher -->
            <div class="inline-flex p-1 bg-[#F4E6C1]/70 rounded-xl border border-[#7BA68D]/40 shadow-inner" role="group" aria-label="Opsi tampilan daftar kegiatan">
                <button 
                    type="button" 
                    id="view-btn-card" 
                    onclick="toggleEventView('card')" 
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all duration-200 flex items-center gap-2 bg-[#172B4D] text-white shadow-sm"
                    aria-pressed="true"
                >
                    <i class="fa-solid fa-table-cells-large"></i>
                    <span>Kartu</span>
                </button>
                <button 
                    type="button" 
                    id="view-btn-calendar" 
                    onclick="toggleEventView('calendar')" 
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 text-[#2E3D1F] hover:text-[#172B4D] hover:bg-[#FFFDF7]"
                    aria-pressed="false"
                >
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Kalender</span>
                </button>
            </div>
        </div>
    </section>


    <!-- ==========================================
         3. GRID EVENT CARD (Card View)
         Grid 1 (mobile), 2 (md), 3 (xl) kolom
         ========================================== -->
    <section id="card-view-container" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8">
            
            @foreach($events as $event)
                @php
                    // Kategori badge style
                    $categoryStyles = [
                        'Workshop' => 'bg-[#172B4D] text-white',
                        'Praktikum' => 'bg-[#0F1E38] text-[#F4E6C1] border border-[#7BA68D]/40',
                        'Sharing Session' => 'bg-[#F28C28] text-white',
                    ];
                    $eventCategory = $event['category'] ?? 'Workshop';
                    $catClass = $categoryStyles[$eventCategory] ?? 'bg-[#172B4D] text-white';

                    // Status badge style
                    $statusStyles = [
                        'Akan Datang' => 'bg-[#F4E6C1] text-[#172B4D] border-[#7BA68D]/50',
                        'Berlangsung' => 'bg-[#F28C28]/15 text-[#172B4D] border-[#F28C28]/40',
                        'Selesai'     => 'bg-[#7BA68D]/20 text-[#2E3D1F] border-[#7BA68D]/40',
                    ];
                    $eventStatus = $event['status'] ?? 'Akan Datang';
                    $statusClass = $statusStyles[$eventStatus] ?? 'bg-[#F4E6C1]/60 text-[#2E3D1F] border-[#7BA68D]/40';

                    $staggerDelay = ($loop->index % 3) * 100 + 100;
                    $thumbnailUrl = $event['thumbnail'] ?? 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80';
                    $mentorName = $event['mentor']['name'] ?? 'Mentor Lab';
                    $mentorRole = $event['mentor']['role'] ?? 'Asisten Lab';
                    $mentorAvatar = $event['mentor']['avatar'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($mentorName) . '&background=172B4D&color=F4E6C1';
                @endphp

                <article 
                    class="event-card group bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 hover:border-[#172B4D]/50 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col overflow-hidden"
                    data-id="{{ $event['id'] ?? $loop->iteration }}"
                    data-title="{{ strtolower($event['title'] ?? '') }}"
                    data-category="{{ $eventCategory }}"
                    data-status="{{ $eventStatus }}"
                    data-mentor="{{ strtolower($mentorName) }}"
                    data-date="{{ $event['date'] ?? '' }}"
                    data-scrollcraft="fade-up"
                    data-sc="fade-up"
                    data-sc-delay="{{ $staggerDelay }}"
                >
                    <!-- Thumbnail Media -->
                    <div class="relative aspect-video w-full overflow-hidden bg-[#172B4D]">
                        <img 
                            src="{{ $thumbnailUrl }}" 
                            alt="{{ $event['title'] ?? 'Thumbnail Event' }}" 
                            loading="lazy" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80';"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0F1E38]/70 via-transparent to-transparent opacity-70"></div>
                        
                        <!-- Badge Kategori (Kiri Atas) -->
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-lg text-xs font-bold tracking-wide shadow-md {{ $catClass }}">
                            {{ $eventCategory }}
                        </span>

                        <!-- Badge Status Pelaksanaan (Kiri Bawah Thumbnail) -->
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-md text-[11px] font-bold border backdrop-blur-md {{ $statusClass }}">
                            {{ $eventStatus }}
                        </span>
                    </div>

                    <!-- Konten Card Body -->
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-4">
                        
                        <div class="space-y-3">
                            <!-- Meta Info Baris (Tanggal, Waktu, Lokasi) -->
                            <div class="flex flex-wrap items-center gap-y-1.5 gap-x-3 text-xs text-[#2E3D1F]/75 font-medium">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-regular fa-calendar text-[#F28C28]"></i>
                                    <span>{{ $event['date_formatted'] ?? ($event['date'] ?? '-') }}</span>
                                </span>
                                @if(!empty($event['time']))
                                    <span class="text-[#7BA68D]">•</span>
                                    <span class="flex items-center gap-1.5">
                                        <i class="fa-regular fa-clock text-[#F28C28]"></i>
                                        <span>{{ $event['time'] }}</span>
                                    </span>
                                @endif
                            </div>

                            <div class="text-xs text-[#2E3D1F]/75 font-medium flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-[#172B4D] shrink-0"></i>
                                <span class="truncate">{{ $event['location'] ?? 'Laboratorium SI' }}</span>
                            </div>

                            <!-- Judul Event -->
                            <h3 class="text-lg font-bold text-[#172B4D] leading-snug line-clamp-2 group-hover:text-[#F28C28] transition-colors">
                                {{ $event['title'] ?? 'Agenda Laboratorium' }}
                            </h3>

                            <!-- Deskripsi Aktivitas -->
                            @if(!empty($event['description']))
                                <p class="text-sm text-[#2E3D1F]/80 line-clamp-3 leading-relaxed">
                                    {{ $event['description'] }}
                                </p>
                            @endif
                        </div>

                        <!-- Blok Penyelenggara / Mentor -->
                        <div class="pt-3 border-t border-[#7BA68D]/25">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full overflow-hidden border border-white shadow-xs shrink-0 ring-2 ring-[#F4E6C1]">
                                    <img 
                                        src="{{ $mentorAvatar }}" 
                                        alt="{{ $mentorName }}" 
                                        class="w-full h-full object-cover"
                                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($mentorName) }}&background=172B4D&color=F4E6C1';"
                                    >
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-[#172B4D] truncate">{{ $mentorName }}</p>
                                    <p class="text-[11px] text-[#2E3D1F]/70 truncate">{{ $mentorRole }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </article>
            @endforeach

        </div>

        <!-- Empty State (Tampil bila filter tidak menemukan hasil) -->
        <div id="events-empty-state" class="hidden text-center py-16 px-4 bg-[#FFFDF7] rounded-3xl border border-dashed border-[#7BA68D]/60 mt-6 shadow-sm">
            <div class="w-16 h-16 mx-auto bg-[#F4E6C1] rounded-2xl flex items-center justify-center text-[#172B4D] mb-4 text-2xl">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h3 class="text-lg font-bold text-[#172B4D]">Tidak ada kegiatan yang cocok</h3>
            <p class="text-sm text-[#2E3D1F]/70 max-w-md mx-auto mt-1 mb-6">
                Tidak ditemukan agenda laboratorium dengan kata kunci atau filter terpilih. Silakan ubah filter atau lakukan pencarian lain.
            </p>
            <button 
                type="button" 
                id="btn-reset-filters" 
                onclick="resetEventFilters()"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#172B4D] hover:bg-[#0F1E38] text-white font-bold text-xs sm:text-sm rounded-xl shadow-md shadow-[#172B4D]/20 transition-all active:scale-95"
            >
                <i class="fa-solid fa-arrow-rotate-left text-[#F28C28]"></i>
                <span>Reset Filter</span>
            </button>
        </div>
    </section>


    <!-- ==========================================
         4. CALENDAR VIEW
         Kalender bulanan interaktif JS Murni (Single source of truth)
         ========================================== -->
    <section id="calendar-view-container" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-xs p-5 sm:p-6">
            
            <!-- Calendar Navigation Header -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6 pb-5 border-b border-[#7BA68D]/30">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-[#172B4D] text-[#F4E6C1] text-[11px] font-bold uppercase tracking-[0.18em]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Kalender Interaktif
                    </span>
                    <h3 id="cal-month-year" class="text-xl sm:text-2xl font-extrabold text-[#172B4D] tracking-tight uppercase mt-2">
                        <!-- Diisi via JS: misal "November 2026" -->
                    </h3>
                    <p class="text-xs text-[#2E3D1F]/75 mt-1">Pilih tanggal ber-highlight untuk melihat agenda laboratorium pada hari tersebut.</p>
                </div>

                <div class="flex items-center gap-2">
                    <button 
                        type="button" 
                        onclick="calNavMonth(-1)" 
                        class="p-2.5 rounded-xl border border-[#7BA68D]/50 text-[#172B4D] hover:bg-[#F4E6C1]/60 hover:border-[#172B4D] transition focus:outline-none focus:ring-2 focus:ring-[#172B4D]" 
                        aria-label="Bulan Sebelumnya"
                    >
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>
                    <button 
                        type="button" 
                        onclick="calGoToday()" 
                        class="px-4 py-2 rounded-xl border border-[#7BA68D]/50 text-xs font-bold text-[#172B4D] hover:bg-[#F4E6C1]/60 hover:border-[#172B4D] transition focus:outline-none focus:ring-2 focus:ring-[#172B4D]"
                    >
                        Hari Ini
                    </button>
                    <button 
                        type="button" 
                        onclick="calNavMonth(1)" 
                        class="p-2.5 rounded-xl border border-[#7BA68D]/50 text-[#172B4D] hover:bg-[#F4E6C1]/60 hover:border-[#172B4D] transition focus:outline-none focus:ring-2 focus:ring-[#172B4D]" 
                        aria-label="Bulan Berikutnya"
                    >
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Header Nama Hari (Sen - Min) -->
            <div class="grid grid-cols-7 gap-1 sm:gap-2 text-center text-xs font-bold text-[#2E3D1F]/70 uppercase tracking-wider mb-2">
                <div class="py-2">Sen</div>
                <div class="py-2">Sel</div>
                <div class="py-2">Rab</div>
                <div class="py-2">Kam</div>
                <div class="py-2">Jum</div>
                <div class="py-2 text-[#172B4D]">Sab</div>
                <div class="py-2 text-rose-600">Min</div>
            </div>

            <!-- Kalender Grid 7 Kolom (Rendered by JS) -->
            <div id="cal-grid" class="grid grid-cols-7 gap-1 sm:gap-2">
                <!-- Di-generate otomatis oleh initCalendar() -->
            </div>

            <!-- Panel Detail Event Hari Terpilih -->
            <div id="cal-selected-day-panel" class="mt-8 pt-6 border-t border-[#7BA68D]/30">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-[#172B4D] flex items-center gap-2">
                        <i class="fa-solid fa-calendar-check text-[#F28C28]"></i>
                        <span id="cal-selected-date-text">Agenda pada Tanggal Terpilih</span>
                    </h4>
                </div>
                <div id="cal-selected-events-list" class="space-y-3">
                    <!-- Event cards rendered via JS -->
                </div>
            </div>

            <!-- Legenda Warna Kategori -->
            <div class="mt-8 pt-5 border-t border-[#7BA68D]/30 flex flex-wrap items-center justify-between gap-4 text-xs text-[#2E3D1F]/80">
                <span class="font-bold text-[#172B4D]">Keterangan:</span>
                <div class="flex flex-wrap items-center gap-4">
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#172B4D] inline-block"></span>
                        <span>Workshop</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#7BA68D] inline-block"></span>
                        <span>Praktikum</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#F28C28] inline-block"></span>
                        <span>Sharing Session</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full border-2 border-[#172B4D] inline-block"></span>
                        <span>Hari Ini</span>
                    </span>
                </div>
            </div>

        </div>
    </section>


    <!-- ==========================================
         5. TABEL ARSIP & DOKUMENTASI KEGIATAN
         ========================================== -->
    <section class="py-10 md:py-14 bg-[#F4E6C1]/55 border-t border-[#7BA68D]/35">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-xs p-5 sm:p-6">
                
                <div class="mb-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-[#172B4D] text-[#F4E6C1] text-[11px] font-bold uppercase tracking-[0.18em]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Dokumentasi & Modul
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#172B4D] tracking-tight uppercase flex items-center gap-2.5 mt-2">
                                <i class="fa-solid fa-box-archive text-[#F28C28]"></i>
                                <span>Arsip & Dokumentasi Kegiatan</span>
                            </h2>
                            <p class="text-sm sm:text-base text-[#2E3D1F]/80 mt-1">
                                Akses materi presentasi, modul panduan laboratorium.
                            </p>
                        </div>
                        <span id="archive-counter" class="text-xs font-bold px-3 py-1 rounded-full bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40 shrink-0">
                            {{ count($archives) }} Dokumen
                        </span>
                    </div>
                </div>

                <!-- Responsive Wrapper -->
                <div class="overflow-x-auto rounded-2xl border border-[#7BA68D]/40 shadow-xs">
                    <table class="w-full text-left text-sm text-[#2E3D1F] min-w-[760px]" id="archive-table">
                        
                        <!-- Sticky Header -->
                        <thead class="bg-[#172B4D] text-[#F4E6C1] uppercase text-xs font-bold tracking-wider border-b border-[#7BA68D]/30 sticky top-0">
                            <tr>
                                <th scope="col" class="py-3.5 px-4 font-bold">Tanggal</th>
                                <th scope="col" class="py-3.5 px-4 font-bold">Nama Kegiatan</th>
                                <th scope="col" class="py-3.5 px-4 font-bold">Kategori</th>
                                <th scope="col" class="py-3.5 px-4 font-bold">Status</th>
                                <th scope="col" class="py-3.5 px-4 font-bold">Materi</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody class="divide-y divide-[#7BA68D]/25" id="archive-table-body">
                            @forelse($archives as $item)
                                @php
                                    $catBadge = match($item['category']) {
                                        'Workshop' => 'bg-[#F4E6C1] text-[#172B4D] border-[#7BA68D]/50',
                                        'Praktikum' => 'bg-[#7BA68D]/20 text-[#2E3D1F] border-[#7BA68D]/40',
                                        'Sharing Session' => 'bg-[#F28C28]/15 text-[#172B4D] border-[#F28C28]/40',
                                        default => 'bg-[#F4E6C1]/60 text-[#2E3D1F] border-[#7BA68D]/40',
                                    };
                                @endphp
                                <tr 
                                    class="archive-row even:bg-[#FAF6EB]/60 hover:bg-[#F4E6C1]/40 transition-colors"
                                    data-title="{{ strtolower($item['title']) }}"
                                    data-category="{{ $item['category'] }}"
                                    data-date="{{ $item['date'] }}"
                                    data-scrollcraft="fade-up"
                                    data-sc="fade-up"
                                    data-sc-delay="{{ ($loop->index % 4) * 80 + 50 }}"
                                >
                                    <!-- Kolom Tanggal -->
                                    <td class="py-4 px-4 font-medium text-[#172B4D] whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-regular fa-calendar-check text-[#F28C28]"></i>
                                            <span>{{ $item['date_formatted'] }}</span>
                                        </div>
                                    </td>

                                    <!-- Kolom Nama Kegiatan -->
                                    <td class="py-4 px-4 font-bold text-[#172B4D] max-w-xs">
                                        <span class="line-clamp-2 hover:text-[#F28C28] transition-colors">{{ $item['title'] }}</span>
                                    </td>

                                    <!-- Kolom Kategori -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $catBadge }}">
                                            {{ $item['category'] }}
                                        </span>
                                    </td>

                                    <!-- Kolom Status -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-[#7BA68D]/20 text-[#2E3D1F] border border-[#7BA68D]/40">
                                            <i class="fa-solid fa-check text-[10px]"></i>
                                            <span>{{ $item['status'] }}</span>
                                        </span>
                                    </td>

                                    <!-- Kolom Materi (PDF / PPT / Dokumen / Link) -->
                                    <td class="py-4 px-4">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @forelse($item['materials'] as $mat)
                                                @if($mat['type'] === 'pdf')
                                                    <a 
                                                        href="{{ $mat['url'] }}"
                                                        target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition"
                                                        title="Buka {{ $mat['name'] }}"
                                                        aria-label="Buka berkas PDF {{ $mat['name'] }}"
                                                    >
                                                        <i class="fa-solid fa-file-pdf text-rose-500 text-sm"></i>
                                                        <span>{{ \Illuminate\Support\Str::limit($mat['name'], 18) }}</span>
                                                    </a>
                                                @elseif($mat['type'] === 'ppt')
                                                    <a 
                                                        href="{{ $mat['url'] }}"
                                                        target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#F28C28]/15 hover:bg-[#F28C28]/25 text-[#172B4D] border border-[#F28C28]/40 text-xs font-semibold transition"
                                                        title="Buka {{ $mat['name'] }}"
                                                        aria-label="Buka slide presentasi {{ $mat['name'] }}"
                                                    >
                                                        <i class="fa-solid fa-file-powerpoint text-[#F28C28] text-sm"></i>
                                                        <span>{{ \Illuminate\Support\Str::limit($mat['name'], 18) }}</span>
                                                    </a>
                                                @elseif($mat['type'] === 'link')
                                                    <a 
                                                        href="{{ $mat['url'] }}"
                                                        target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#172B4D] border border-blue-200 text-xs font-semibold transition"
                                                        title="Buka {{ $mat['name'] }}"
                                                    >
                                                        <i class="fa-solid fa-link text-blue-600 text-xs"></i>
                                                        <span>{{ \Illuminate\Support\Str::limit($mat['name'], 18) }}</span>
                                                    </a>
                                                @else
                                                    <a 
                                                        href="{{ $mat['url'] }}"
                                                        target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#F4E6C1]/60 hover:bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40 text-xs font-semibold transition"
                                                        title="Buka {{ $mat['name'] }}"
                                                    >
                                                        <i class="fa-solid fa-file-lines text-[#172B4D] text-sm"></i>
                                                        <span>{{ \Illuminate\Support\Str::limit($mat['name'], 18) }}</span>
                                                    </a>
                                                @endif
                                            @empty
                                                <span class="text-xs text-[#2E3D1F]/50 italic">Belum ada file</span>
                                            @endforelse
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-[#2E3D1F]/60">
                                        <i class="fa-solid fa-box-open text-3xl text-[#7BA68D] mb-2 block"></i>
                                        Belum ada arsip &amp; dokumentasi kegiatan yang diunggah.
                                    </td>
                                </tr>
                            @endforelse

                            <!-- Baris kosong saat filter tabel tidak menemukan hasil -->
                            <tr id="archive-empty-row" class="hidden">
                                <td colspan="5" class="py-10 text-center text-[#2E3D1F]/60">
                                    <i class="fa-solid fa-folder-open text-3xl text-[#7BA68D] mb-2 block"></i>
                                    Tidak ada arsip dokumentasi yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </section>


    <!-- ==========================================
         6. TOAST NOTIFIKASI
         Accessible live region toast banner
         ========================================== -->
    <div 
        id="toast-notification" 
        class="fixed bottom-6 right-6 z-50 max-w-md w-full bg-[#172B4D] text-white p-4 rounded-2xl shadow-2xl border border-[#7BA68D]/40 flex items-start gap-3.5 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none"
        role="alert" 
        aria-live="assertive"
    >
        <div class="w-9 h-9 rounded-xl bg-[#7BA68D]/20 text-[#7BA68D] border border-[#7BA68D]/40 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-circle-check text-lg"></i>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="text-sm font-bold text-white">Informasi</h5>
            <p id="toast-message" class="text-xs text-[#F4E6C1]/90 mt-0.5 leading-relaxed">
                Informasi aktivitas Laboratorium Sistem Informasi UTM.
            </p>
        </div>
        <button 
            type="button" 
            onclick="dismissToast()" 
            class="text-[#F4E6C1]/70 hover:text-white p-1 rounded-lg transition" 
            aria-label="Tutup notifikasi"
        >
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>

</main>
@endsection

@push('scripts')
<!-- ScrollCraft Animation Library JS (dengan auto fallback IntersectionObserver) -->
<script src="https://cdn.jsdelivr.net/npm/scrollcraft@1.0.1/dist/scrollcraft.min.js" onerror="this.onerror=null; window.scrollCraftScriptFailed=true;"></script>

<script>
/**
 * =========================================================================
 * LOGIKA JAVASCRIPT VANILLA: HALAMAN AKTIVITAS LABORATORIUM
 * Menangani Filter, Realtime Search, Switcher Tampilan, Kalender Mandiri,
 * Validasi Modal Aksesibel, dan Fallback Animasi ScrollCraft.
 * =========================================================================
 */

// Data Event Global (Single Source of Truth dari Blade PHP)
const ALL_EVENTS = @json($events);

// State Aplikasi
let currentView = 'card'; // 'card' | 'calendar'
let calCurrentDate = new Date(); // Referensi bulan kalender

document.addEventListener('DOMContentLoaded', function () {
    // 1. Inisialisasi Filter & Pencarian Real-Time
    initFiltersAndSearch();

    // 2. Inisialisasi Kalender Interaktif
    initCalendar();

    // 3. Inisialisasi Animasi ScrollCraft (dengan fallback)
    initScrollAnimations();
});


/**
 * -------------------------------------------------------------------------
 * TOGGLE TAMPILAN: KARTU VS KALENDER
 * -------------------------------------------------------------------------
 */
function toggleEventView(view) {
    currentView = view;
    const cardContainer = document.getElementById('card-view-container');
    const calendarContainer = document.getElementById('calendar-view-container');
    const btnCard = document.getElementById('view-btn-card');
    const btnCalendar = document.getElementById('view-btn-calendar');

    if (view === 'card') {
        cardContainer.classList.remove('hidden');
        calendarContainer.classList.add('hidden');

        // Style Tombol Aktif / Nonaktif
        btnCard.className = "px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all duration-200 flex items-center gap-2 bg-[#172B4D] text-white shadow-sm";
        btnCard.setAttribute('aria-pressed', 'true');

        btnCalendar.className = "px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 text-[#2E3D1F] hover:text-[#172B4D] hover:bg-[#FFFDF7]";
        btnCalendar.setAttribute('aria-pressed', 'false');
    } else {
        cardContainer.classList.add('hidden');
        calendarContainer.classList.remove('hidden');

        // Style Tombol Aktif / Nonaktif
        btnCalendar.className = "px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all duration-200 flex items-center gap-2 bg-[#172B4D] text-white shadow-sm";
        btnCalendar.setAttribute('aria-pressed', 'true');

        btnCard.className = "px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 text-[#2E3D1F] hover:text-[#172B4D] hover:bg-[#FFFDF7]";
        btnCard.setAttribute('aria-pressed', 'false');

        // Render ulang kalender saat ditampilkan
        renderCalendar();
    }
}


/**
 * -------------------------------------------------------------------------
 * FILTER & PENCARIAN REAL-TIME
 * Menyaring Card Event & Baris Arsip secara serempak
 * -------------------------------------------------------------------------
 */
function initFiltersAndSearch() {
    const searchInput = document.getElementById('event-search');
    const clearBtn = document.getElementById('search-clear-btn');
    const categorySelect = document.getElementById('filter-category');
    const statusSelect = document.getElementById('filter-status');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            if (this.value.trim().length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }
            applyEventFilters();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            clearBtn.classList.add('hidden');
            searchInput.focus();
            applyEventFilters();
        });
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', applyEventFilters);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', applyEventFilters);
    }
}

function applyEventFilters() {
    const searchVal = (document.getElementById('event-search')?.value || '').toLowerCase().trim();
    const categoryVal = document.getElementById('filter-category')?.value || 'all';
    const statusVal = document.getElementById('filter-status')?.value || 'all';

    // 1. Filter Grid Card
    const cards = document.querySelectorAll('.event-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const title = card.getAttribute('data-title') || '';
        const mentor = card.getAttribute('data-mentor') || '';
        const category = card.getAttribute('data-category') || '';
        const status = card.getAttribute('data-status') || '';

        const matchSearch = (!searchVal || title.includes(searchVal) || mentor.includes(searchVal) || category.toLowerCase().includes(searchVal));
        const matchCategory = (categoryVal === 'all' || category === categoryVal);
        const matchStatus = (statusVal === 'all' || status === statusVal);

        if (matchSearch && matchCategory && matchStatus) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    // Update Counter Event
    const counterEl = document.getElementById('event-counter');
    if (counterEl) {
        counterEl.textContent = `Menampilkan ${visibleCount} kegiatan`;
    }

    // Toggle Empty State Card
    const emptyState = document.getElementById('events-empty-state');
    if (emptyState) {
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    // 2. Filter Tabel Arsip (mengikuti kata kunci dan kategori)
    const archiveRows = document.querySelectorAll('.archive-row');
    let visibleArchiveCount = 0;

    archiveRows.forEach(row => {
        const title = row.getAttribute('data-title') || '';
        const category = row.getAttribute('data-category') || '';

        const matchSearch = (!searchVal || title.includes(searchVal) || category.toLowerCase().includes(searchVal));
        const matchCategory = (categoryVal === 'all' || category === categoryVal);

        if (matchSearch && matchCategory) {
            row.classList.remove('hidden');
            visibleArchiveCount++;
        } else {
            row.classList.add('hidden');
        }
    });

    const archiveEmptyRow = document.getElementById('archive-empty-row');
    if (archiveEmptyRow) {
        if (visibleArchiveCount === 0) {
            archiveEmptyRow.classList.remove('hidden');
        } else {
            archiveEmptyRow.classList.add('hidden');
        }
    }

    const archiveCounter = document.getElementById('archive-counter');
    if (archiveCounter) {
        archiveCounter.textContent = `${visibleArchiveCount} Dokumen`;
    }
}

function resetEventFilters() {
    const searchInput = document.getElementById('event-search');
    const clearBtn = document.getElementById('search-clear-btn');
    const categorySelect = document.getElementById('filter-category');
    const statusSelect = document.getElementById('filter-status');

    if (searchInput) searchInput.value = '';
    if (clearBtn) clearBtn.classList.add('hidden');
    if (categorySelect) categorySelect.value = 'all';
    if (statusSelect) statusSelect.value = 'all';

    applyEventFilters();
}


/**
 * -------------------------------------------------------------------------
 * KALENDER BULANAN INTERAKTIF (VANILLA JS)
 * Single Source of Truth dari array ALL_EVENTS
 * -------------------------------------------------------------------------
 */
const MONTH_NAMES = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

function initCalendar() {
    // Tetapkan bulan default sesuai data event pertama (atau bulan berjalan)
    if (ALL_EVENTS.length > 0 && ALL_EVENTS[0].date) {
        calCurrentDate = new Date(ALL_EVENTS[0].date);
    } else {
        calCurrentDate = new Date();
    }
    renderCalendar();
}

function calNavMonth(offset) {
    calCurrentDate.setMonth(calCurrentDate.getMonth() + offset);
    renderCalendar();
}

function calGoToday() {
    calCurrentDate = new Date();
    renderCalendar();
}

function renderCalendar() {
    const calGrid = document.getElementById('cal-grid');
    const monthYearTitle = document.getElementById('cal-month-year');
    if (!calGrid || !monthYearTitle) return;

    const year = calCurrentDate.getFullYear();
    const month = calCurrentDate.getMonth();

    monthYearTitle.textContent = `${MONTH_NAMES[month]} ${year}`;

    // Tanggal pertama dan jumlah hari bulan ini
    const firstDayIndex = new Date(year, month, 1).getDay(); // 0 = Minggu
    // Konversi ke format Senin = 0, Minggu = 6
    const adjustedFirstDay = (firstDayIndex === 0) ? 6 : firstDayIndex - 1;

    const totalDaysInMonth = new Date(year, month + 1, 0).getDate();
    const prevMonthDays = new Date(year, month, 0).getDate();

    // Map Event berdasarkan tanggal (YYYY-MM-DD)
    const eventMap = {};
    ALL_EVENTS.forEach(ev => {
        if (!eventMap[ev.date]) {
            eventMap[ev.date] = [];
        }
        eventMap[ev.date].push(ev);
    });

    const today = new Date();
    const todayStr = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;

    let html = '';

    // 1. Sel Hari dari Bulan Sebelumnya (Diredupkan)
    for (let i = adjustedFirstDay; i > 0; i--) {
        const prevDateNum = prevMonthDays - i + 1;
        html += `
            <div class="cal-day-cell p-2 rounded-xl bg-[#FAF6EB]/70 text-[#2E3D1F]/30 border border-[#7BA68D]/20 flex flex-col justify-between pointer-events-none select-none">
                <span class="text-xs font-semibold">${prevDateNum}</span>
            </div>
        `;
    }

    // 2. Sel Hari Bulan Berjalan
    let firstEventDateFound = null;

    for (let day = 1; day <= totalDaysInMonth; day++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dayEvents = eventMap[dateStr] || [];
        const isToday = (dateStr === todayStr);
        const hasEvents = dayEvents.length > 0;

        if (hasEvents && !firstEventDateFound) {
            firstEventDateFound = dateStr;
        }

        let cellClasses = "cal-day-cell p-2 rounded-xl border flex flex-col justify-between cursor-pointer transition ";
        if (isToday) {
            cellClasses += "border-[#172B4D] ring-2 ring-[#F28C28]/40 bg-[#F4E6C1]/60 text-[#172B4D] ";
        } else if (hasEvents) {
            cellClasses += "border-[#7BA68D]/60 bg-[#FFFDF7] hover:border-[#172B4D] hover:shadow-md ";
        } else {
            cellClasses += "border-[#7BA68D]/25 bg-[#FFFDF7] hover:bg-[#FAF6EB] ";
        }

        html += `
            <div class="${cellClasses}" onclick="showCalendarDayEvents('${dateStr}')" tabindex="0" role="button" aria-label="Tanggal ${day} ${MONTH_NAMES[month]} ${year}, ${dayEvents.length} kegiatan">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold ${isToday ? 'text-[#172B4D]' : 'text-[#2E3D1F]'}">${day}</span>
                    ${isToday ? '<span class="text-[10px] bg-[#172B4D] text-white px-1.5 py-0.2 rounded font-bold">Hari Ini</span>' : ''}
                </div>

                <!-- Indikator Dot Kategori Event -->
                <div class="mt-1 space-y-1 overflow-hidden">
                    ${dayEvents.map(ev => {
                        let dotColor = 'bg-[#172B4D]';
                        if (ev.category === 'Praktikum') dotColor = 'bg-[#7BA68D]';
                        if (ev.category === 'Sharing Session') dotColor = 'bg-[#F28C28]';
                        return `
                            <div class="flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full ${dotColor} shrink-0"></span>
                                <span class="text-[10px] font-medium text-[#2E3D1F] truncate hidden sm:inline">${ev.title}</span>
                            </div>
                        `;
                    }).join('')}
                </div>
            </div>
        `;
    }

    // 3. Sel Hari Bulan Berikutnya
    const totalCellsSoFar = adjustedFirstDay + totalDaysInMonth;
    const remainingCells = (7 - (totalCellsSoFar % 7)) % 7;

    for (let j = 1; j <= remainingCells; j++) {
        html += `
            <div class="cal-day-cell p-2 rounded-xl bg-[#FAF6EB]/70 text-[#2E3D1F]/30 border border-[#7BA68D]/20 flex flex-col justify-between pointer-events-none select-none">
                <span class="text-xs font-semibold">${j}</span>
            </div>
        `;
    }

    calGrid.innerHTML = html;

    // Tampilkan kegiatan dari tanggal pertama ber-event, atau hari ini
    if (firstEventDateFound) {
        showCalendarDayEvents(firstEventDateFound);
    } else {
        showCalendarDayEvents(todayStr);
    }
}

function showCalendarDayEvents(dateStr) {
    const listEl = document.getElementById('cal-selected-events-list');
    const titleEl = document.getElementById('cal-selected-date-text');
    if (!listEl || !titleEl) return;

    const [y, m, d] = dateStr.split('-');
    const formattedDate = `${parseInt(d, 10)} ${MONTH_NAMES[parseInt(m, 10) - 1]} ${y}`;
    titleEl.textContent = `Agenda Kegiatan pada ${formattedDate}`;

    const matchedEvents = ALL_EVENTS.filter(ev => ev.date === dateStr);

    if (matchedEvents.length === 0) {
        listEl.innerHTML = `
            <div class="p-6 text-center bg-[#FAF6EB] rounded-2xl border border-[#7BA68D]/35 text-[#2E3D1F]/70 text-xs sm:text-sm">
                <i class="fa-regular fa-calendar-xmark text-2xl text-[#7BA68D] mb-1.5 block"></i>
                Tidak ada agenda kegiatan laboratorium pada tanggal ini.
            </div>
        `;
        return;
    }

    let itemsHtml = '';
    matchedEvents.forEach(ev => {
        let catBadge = 'bg-[#172B4D] text-white';
        if (ev.category === 'Praktikum') catBadge = 'bg-[#7BA68D] text-white';
        if (ev.category === 'Sharing Session') catBadge = 'bg-[#F28C28] text-white';

        itemsHtml += `
            <div class="p-4 sm:p-5 bg-[#FAF6EB] rounded-2xl border border-[#7BA68D]/40 flex flex-col gap-2 shadow-xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${catBadge}">${ev.category}</span>
                    ${ev.time ? `
                        <span class="text-xs text-[#2E3D1F]/75 font-medium flex items-center gap-1">
                            <i class="fa-regular fa-clock text-[#F28C28]"></i> ${ev.time}
                        </span>
                    ` : ''}
                    <span class="text-xs text-[#2E3D1F]/75 font-medium flex items-center gap-1">
                        <i class="fa-solid fa-location-dot text-[#172B4D]"></i> ${ev.location}
                    </span>
                </div>
                <h5 class="text-base font-bold text-[#172B4D] leading-snug">${ev.title}</h5>
                ${ev.description ? `<p class="text-xs text-[#2E3D1F]/80 leading-relaxed">${ev.description}</p>` : ''}
                <p class="text-xs text-[#2E3D1F]/75 font-medium">Penyelenggara: ${ev.mentor.name} (${ev.mentor.role})</p>
            </div>
        `;
    });

    listEl.innerHTML = itemsHtml;
}


/**
 * -------------------------------------------------------------------------
 * TOAST NOTIFIKASI
 * -------------------------------------------------------------------------
 */
let toastTimeout = null;

function showToast(message) {
    const toast = document.getElementById('toast-notification');
    const toastMsg = document.getElementById('toast-message');
    if (!toast) return;

    if (toastMsg) toastMsg.textContent = message;

    toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
    toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');

    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        dismissToast();
    }, 5000);
}

function dismissToast() {
    const toast = document.getElementById('toast-notification');
    if (!toast) return;

    toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
    toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
}


/**
 * -------------------------------------------------------------------------
 * ANIMASI SCROLL: SCROLLCRAFT & INTERSECTIONOBSERVER FALLBACK
 * Memastikan konten tetap muncul secara elegan walau library eksternal gagal dimuat.
 * -------------------------------------------------------------------------
 */
function initScrollAnimations() {
    // Hormati preferensi aksesibilitas pengguna: prefers-reduced-motion
    const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = document.querySelectorAll('[data-scrollcraft], [data-sc]');

    if (isReducedMotion) {
        targets.forEach(el => {
            el.classList.add('sc-visible');
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return;
    }

    // Jika ScrollCraft Library berhasil dimuat dari CDN
    if (typeof window.ScrollCraft !== 'undefined' && !window.scrollCraftScriptFailed) {
        try {
            window.ScrollCraft.init({
                offset: 80,
                duration: 700,
                easing: 'cubic-bezier(0.16, 1, 0.3, 1)'
            });
            return;
        } catch (err) {
            console.warn('ScrollCraft inisialisasi gagal, mengalihkan ke IntersectionObserver fallback:', err);
        }
    }

    // Fallback Mandiri: IntersectionObserver Browser API
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.getAttribute('data-sc-delay') || '0', 10);
                    setTimeout(() => {
                        entry.target.classList.add('sc-visible');
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'none';
                    }, delay);
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px'
        });

        targets.forEach(target => observer.observe(target));
    } else {
        // Fallback untuk browser lawas tanpa observer
        targets.forEach(el => {
            el.classList.add('sc-visible');
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
    }
}
</script>
@endpush
