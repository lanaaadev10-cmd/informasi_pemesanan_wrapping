{{-- ═══════════════════════════════════════════════════════════════════
     HERO SECTION — LAYANAN
     Wireframe: teks editorial di kiri, media besar di kanan.
     Dual CTA + trust strip dipertahankan agar jalur konversi tidak hilang.
═══════════════════════════════════════════════════════════════════ --}}
@php
    $heroImage = !empty($services[0]['gambar'])
        ? \App\Helpers\StaticContent::fotoUrl($services[0]['gambar'])
        : asset('images/layanan/wrapping-mobil.webp');
@endphp

<div class="space-y-10 sm:space-y-14">

    {{-- ─── 1. DUAL COLUMN HERO ─── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

        {{-- Sisi Kiri: Headline & Deskripsi --}}
        <div class="order-1 lg:col-span-6 space-y-4 sm:space-y-5 text-left">

            <span class="text-xs sm:text-sm font-black uppercase tracking-widest text-[#ea580c] block">
                Katalog Lengkap Biaya &amp; Jasa
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-[1.15]">
                {{ \App\Helpers\StaticContent::LAYANAN_HERO_TITLE }}
            </h1>

            <p class="text-sm sm:text-base lg:text-lg leading-relaxed text-slate-600 font-normal max-w-2xl">
                {{ \App\Helpers\StaticContent::LAYANAN_HERO_DESC }}
            </p>

            {{-- Dual CTA Pill Buttons --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                <a href="#layanan-filter-section"
                   class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-[#ea580c] to-[#f97316] hover:brightness-105 text-white font-montserrat font-medium text-xs sm:text-sm tracking-wide transition-all shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95">
                    <i class="ph-bold ph-arrow-down text-sm text-white"></i>
                    <span>Jelajahi Paket Layanan</span>
                </a>

                <a href="#layanan-portfolio-section"
                   class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-white hover:bg-slate-100 text-slate-800 font-montserrat font-medium text-xs sm:text-sm border border-slate-300 hover:border-[#ea580c] transition-all shadow-sm active:scale-95">
                    <i class="ph-bold ph-images-square text-sm text-[#ea580c]"></i>
                    <span>Lihat Portfolio</span>
                </a>
            </div>

            {{-- Mini trust strip (pengganti trust signal yang tidak ada di wireframe) --}}
            <ul class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-1 text-[11px] sm:text-xs font-semibold text-slate-500">
                <li class="inline-flex items-center gap-1.5">
                    <i class="ph-bold ph-shield-check text-emerald-600"></i>
                    <span>Garansi Resmi</span>
                </li>
                <li class="inline-flex items-center gap-1.5">
                    <i class="ph-bold ph-certificate text-[#ea580c]"></i>
                    <span>Teknisi Bersertifikat</span>
                </li>
                <li class="inline-flex items-center gap-1.5">
                    <i class="ph-bold ph-check-circle text-sky-600"></i>
                    <span>Material Grade Premium</span>
                </li>
            </ul>

        </div>

        {{-- Sisi Kanan: Media Showcase --}}
        <div class="order-2 lg:col-span-6">
            <div class="relative rounded-3xl overflow-hidden bg-slate-100 border border-slate-200/90 shadow-sm group aspect-[4/3] lg:aspect-[16/11]">
                <img src="{{ $heroImage ?: asset('images/layanan/default.webp') }}"
                     alt="Dantie Stiker Workshop Layanan"
                     class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105"
                     loading="eager"
                     fetchpriority="high"
                     decoding="async">

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 via-transparent to-transparent"></div>
            </div>
        </div>

    </div>

    {{-- ─── 2. MATERIAL TRUST BAR ─── --}}
    <div class="border-y border-slate-100 py-5 sm:py-6 text-center space-y-3">
        <p class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest text-slate-400">
            MATERIAL KELAS DUNIA &amp; STANDAR GARANSI RESMI
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-8 text-slate-400 font-extrabold text-[11px] sm:text-xs tracking-wider">
            <span class="hover:text-slate-900 transition-colors">ORACAL 651 / 970</span>
            <span class="text-slate-300 hidden sm:inline">•</span>
            <span class="hover:text-slate-900 transition-colors">TECKWRAP USA</span>
            <span class="text-slate-300 hidden sm:inline">•</span>
            <span class="hover:text-slate-900 transition-colors">3M AUTOMOTIVE</span>
            <span class="text-slate-300 hidden sm:inline">•</span>
            <span class="hover:text-slate-900 transition-colors">AVERY DENNISON</span>
            <span class="text-slate-300 hidden sm:inline">•</span>
            <span class="hover:text-slate-900 transition-colors">MAXDECAL 7500</span>
        </div>
    </div>

</div>

