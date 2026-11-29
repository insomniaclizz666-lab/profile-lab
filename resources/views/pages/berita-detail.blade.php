@extends('layouts.app')

@section('content')
<div class="bg-[#FAF6EB] min-height-[100vh] min-h-screen text-[#2E3D1F]">

    {{-- Article Header --}}
    <div style="background: linear-gradient(135deg, #172B4D 0%, #172B4D 55%, #0F1E38 100%);" class="pt-32 pb-16 px-6 border-b border-[#7BA68D]/30">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-3 mb-5">
                <a href="/" class="text-[#F4E6C1] hover:text-[#F28C28] text-sm font-medium transition">← Beranda</a>
                <span class="text-[#7BA68D]">/</span>
                <span class="text-[#F4E6C1]/85 text-sm">{{ $berita->kategori }}</span>
            </div>

            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4
                {{ $berita->kategori === 'Pengumuman' ? 'bg-[#F28C28] text-white border border-[#F28C28]' : 'bg-[#0F1E38] text-[#F4E6C1] border border-[#7BA68D]/40' }}">
                {{ $berita->kategori }}
            </span>

            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-tight mb-5">
                {{ $berita->judul }}
            </h1>

            <div class="flex flex-wrap items-center gap-4 text-sm text-[#F4E6C1]/90">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>{{ $berita->penulis }}</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $berita->published_at ? $berita->published_at->format('d F Y') : $berita->created_at->format('d F Y') }}</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>{{ number_format($berita->views) }} dilihat</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Article Body --}}
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-sm p-6 sm:p-10 md:p-12">

            @php
                $detailImg = null;
                if (!empty($berita->foto_path)) {
                    $detailImg = str_starts_with($berita->foto_path, 'http') ? $berita->foto_path : asset('storage/' . $berita->foto_path);
                } else {
                    $detailImg = $berita->kategori === 'Pengumuman'
                        ? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80'
                        : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80';
                }
            @endphp

            @if($detailImg)
                <div class="mb-8 rounded-2xl overflow-hidden border border-[#7BA68D]/35 shadow-sm max-h-[460px] bg-[#F4E6C1]/40 flex items-center justify-center">
                    <img src="{{ $detailImg }}"
                         alt="{{ $berita->judul }}"
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.parentElement.classList.add('hidden');">
                </div>
            @endif

            @if($berita->ringkasan)
                <div class="border-l-4 pl-5 py-3.5 mb-8 rounded-r-xl border-[#F28C28] bg-[#F4E6C1]/60">
                    <p class="text-xs font-bold text-[#172B4D] mb-1 uppercase tracking-wider">Ringkasan Informasi</p>
                    <p class="text-[#2E3D1F]/90 leading-relaxed text-sm">{{ $berita->ringkasan }}</p>
                </div>
            @endif

            <div class="prose max-w-none text-[#2E3D1F]/90 leading-relaxed text-base space-y-4">
                @foreach(explode("\n\n", $berita->isi) as $paragraph)
                    @if(trim($paragraph))
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>

            <div class="mt-10 pt-6 border-t border-[#7BA68D]/30 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-[#2E3D1F]/60">Bagikan:</span>
                    <a href="https://wa.me/?text={{ urlencode($berita->judul . ' — ' . url('/berita/' . $berita->slug)) }}" target="_blank" class="p-2 rounded-lg bg-[#7BA68D]/20 text-[#2E3D1F] hover:bg-[#7BA68D]/35 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M11.968 0C5.335 0 0 5.335 0 11.968c0 2.102.549 4.071 1.502 5.785L0 24l6.457-1.479A11.918 11.918 0 0011.968 24C18.601 24 24 18.601 24 11.968 24 5.335 18.601 0 11.968 0zm0 21.818a9.85 9.85 0 01-5.023-1.374l-.36-.214-3.733.855.87-3.642-.234-.374a9.846 9.846 0 01-1.52-5.101c0-5.44 4.427-9.868 9.868-9.868 2.635 0 5.112 1.027 6.973 2.892a9.818 9.818 0 012.895 6.973c-.003 5.44-4.43 9.853-9.736 9.853z"/></svg>
                    </a>
                </div>
                <a href="/" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-[#172B4D] hover:bg-[#0F1E38] text-white transition">
                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        {{-- Artikel Terkait --}}
        @if($beritaTerkait->count() > 0)
            <div class="mt-12">
                <h3 class="text-lg font-bold mb-6 text-[#172B4D]">Berita & Pengumuman Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($beritaTerkait as $b)
                        @php
                            $relatedImg = null;
                            if (!empty($b->foto_path)) {
                                $relatedImg = str_starts_with($b->foto_path, 'http') ? $b->foto_path : asset('storage/' . $b->foto_path);
                            } else {
                                $relatedImg = $b->kategori === 'Pengumuman'
                                    ? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80'
                                    : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80';
                            }
                        @endphp
                        <a href="/berita/{{ $b->slug }}" class="block bg-[#FFFDF7] rounded-xl border border-[#7BA68D]/40 overflow-hidden hover:shadow-md hover:border-[#172B4D]/50 transition group flex flex-col">
                            @if($relatedImg)
                                <div class="w-full h-36 overflow-hidden bg-[#F4E6C1]/40 shrink-0">
                                    <img src="{{ $relatedImg }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                            @endif
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-2 inline-block
                                        {{ $b->kategori === 'Pengumuman' ? 'bg-[#F28C28]/15 text-[#172B4D] border border-[#F28C28]/40' : 'bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40' }}">
                                        {{ $b->kategori }}
                                    </span>
                                    <p class="font-bold text-sm text-[#172B4D] leading-tight group-hover:text-[#F28C28] transition line-clamp-2 mt-1">{{ $b->judul }}</p>
                                </div>
                                <p class="text-xs text-[#2E3D1F]/60 mt-3">{{ $b->published_at ? $b->published_at->format('d M Y') : $b->created_at->format('d M Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

