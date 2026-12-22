{{-- ═══════════════════════════════════════════════════════════════════
     KOMPONEN: Kepala Seksi Landing
     Pola seragam: eyebrow + judul kiri, deskripsi/aksi kanan, garis bawah.
     Usage:
       <x-landing.seksi-header
           eyebrow="01 / Standar Pengerjaan"
           title="Mengapa Memilih Kami?"
           desc="..."
           :href="route('galeri.user')"
           link-text="Buka Galeri" />
     Slot opsional:
       <x-slot:action>...</x-slot:action>
═══════════════════════════════════════════════════════════════════ --}}
@props([
    'eyebrow' => null,
    'title' => null,
    'desc' => null,
    'href' => null,
    'linkText' => 'Lihat Semua',
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-slate-200/80 pb-5']) }}>
    <div class="space-y-1.5 max-w-2xl">
        @if($eyebrow)
            <span class="text-[11px] font-black uppercase tracking-widest text-[#ea580c] block">
                {{ $eyebrow }}
            </span>
        @endif

        @if($title)
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                {{ $title }}
            </h2>
        @endif

        @if($desc)
            <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed max-w-xl">
                {{ $desc }}
            </p>
        @endif
    </div>

    @if(isset($action) || $href)
        <div class="flex items-center gap-4 shrink-0 self-start sm:self-end">
            @isset($action)
                {{ $action }}
            @endisset

            @if($href)
                <a href="{{ $href }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-[#ea580c] transition-colors group/link">
                    <span>{{ $linkText }}</span>
                    <i class="ph-bold ph-caret-right text-[10px] transition-transform group-hover/link:translate-x-0.5"></i>
                </a>
            @endif
        </div>
    @endif
</div>
