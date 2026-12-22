{{-- ═══════════════════════════════════════════════════════════════════
     KOMPONEN: Kartu Fitur (grid 2×2 pada seksi standar pengerjaan)
     Usage:
       <x-landing.kartu-fitur
           icon="ph-shield-check"
           tone="orange"
           title="Perlindungan Cat Pabrik 100%"
           desc="..." />
     Tone: orange | emerald | sky | slate
═══════════════════════════════════════════════════════════════════ --}}
@props([
    'icon' => 'ph-check',
    'title' => null,
    'desc' => null,
    'tone' => 'orange',
    'meta' => null,
])

@php
    $tones = [
        'orange' => ['bg-orange-50', 'border-orange-100', 'text-[#ea580c]'],
        'emerald' => ['bg-emerald-50', 'border-emerald-100', 'text-emerald-600'],
        'sky' => ['bg-sky-50', 'border-sky-100', 'text-sky-600'],
        'slate' => ['bg-slate-50', 'border-slate-200', 'text-slate-600'],
    ];
    [$bg, $border, $text] = $tones[$tone] ?? $tones['orange'];
@endphp

<div class="h-full bg-white border border-slate-200/90 rounded-2xl p-4 sm:p-5 shadow-sm space-y-2.5 hover:border-[#ea580c]/40 hover:shadow-md transition-all">
    <div class="flex items-center justify-between gap-3">
        <span class="w-10 h-10 rounded-xl {{ $bg }} border {{ $border }} {{ $text }} flex items-center justify-center shrink-0">
            <i class="ph-bold {{ $icon }} text-lg"></i>
        </span>

        @if($meta)
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 text-right">
                {{ $meta }}
            </span>
        @endif
    </div>

    @if($title)
        <h4 class="text-sm sm:text-base font-black font-montserrat text-slate-900 leading-snug">
            {{ $title }}
        </h4>
    @endif

    @if($desc)
        <p class="text-xs text-slate-500 leading-relaxed font-normal">
            {{ $desc }}
        </p>
    @endif
</div>
