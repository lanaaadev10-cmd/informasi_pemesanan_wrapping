{{-- ═══════════════════════════════════════════════════════════════════
     KOMPONEN: Kartu Lebar (gambar kiri / teks kanan)
     Dipakai untuk layanan khusus (Jasa Pasang & Custom) yang dialihkan
     ke WhatsApp, mengikuti blok kartu horizontal pada wireframe.
     Usage:
       <x-landing.kartu-lebar
           image="..."
           badge="Hemat Jasa"
           title="Jasa Pasang Stiker"
           desc="..."
           :href="\App\Helpers\WhatsAppHelper::getJasaUrl()"
           cta="Konsultasi WhatsApp"
           icon="ph-whatsapp-logo" />
═══════════════════════════════════════════════════════════════════ --}}
@props([
    'image' => null,
    'imageAlt' => null,
    'badge' => null,
    'title' => null,
    'desc' => null,
    'href' => null,
    'cta' => 'Konsultasi',
    'icon' => 'ph-arrow-up-right',
    'tone' => 'emerald',
])

@php
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'orange' => 'bg-orange-50 text-[#ea580c] border-orange-200',
        'slate' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
    $badgeClass = $tones[$tone] ?? $tones['emerald'];
@endphp

<div class="group h-full bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:border-slate-400/70 transition-all flex flex-col sm:flex-row">

    {{-- Media --}}
    <div class="relative w-full sm:w-40 lg:w-44 shrink-0 overflow-hidden bg-slate-100 aspect-[16/9] sm:aspect-auto">
        <img src="{{ $image ?: asset('images/layanan/wrapping-mobil.webp') }}"
             alt="{{ $imageAlt ?: ($title ?? 'Layanan') }}"
             class="w-full h-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105"
             loading="lazy">
    </div>

    {{-- Konten --}}
    <div class="flex-1 min-w-0 p-4 sm:p-5 flex flex-col justify-between gap-3">
        <div class="space-y-1.5">
            @if($badge)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full border {{ $badgeClass }} text-[10px] font-bold uppercase tracking-wider">
                    {{ $badge }}
                </span>
            @endif

            @if($title)
                <h3 class="text-sm sm:text-base font-black text-slate-900 group-hover:text-[#ea580c] transition-colors leading-snug">
                    {{ $title }}
                </h3>
            @endif

            @if($desc)
                <p class="text-xs text-slate-500 leading-relaxed font-normal line-clamp-2">
                    {{ $desc }}
                </p>
            @endif
        </div>

        @if($href)
            <div class="flex justify-end">
                <a href="{{ $href }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition-all active:scale-95 shadow-sm">
                    <i class="ph-bold {{ $icon }} text-sm"></i>
                    <span>{{ $cta }}</span>
                </a>
            </div>
        @endif
    </div>
</div>
