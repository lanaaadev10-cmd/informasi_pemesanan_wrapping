{{-- ═══════════════════════════════════════════════════════════════════
     STANDAR WORKSHOP & GARANSI RESMI
     Wireframe: narasi di kiri + grid 2×2 kartu fitur di kanan.
═══════════════════════════════════════════════════════════════════ --}}
<div class="space-y-6 sm:space-y-8 w-full">

    <x-landing.seksi-header
        eyebrow="01 / Standar Pengerjaan"
        title="{{ \App\Helpers\StaticContent::LAYANAN_MENGAPA_TITLE }}"
        desc="Garansi resmi pengerjaan, presisi sambungan bodi, dan proteksi maksimal terhadap cat orisinil kendaraan Anda." />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start w-full">

        {{-- Kolom Kiri: Paragraf Filosofi & Keunggulan --}}
        <div class="w-full space-y-5 text-left">
            <h3 class="text-xl sm:text-2xl font-bold font-montserrat text-slate-900 tracking-tight leading-snug">
                Proteksi Cat Orisinil &amp; Presisi Lipatan Tanpa Cacat
            </h3>

            <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-normal">
                {{ \App\Helpers\StaticContent::LAYANAN_MENGAPA_DESC }}
            </p>

            {{-- 3 Tag Manfaat Utama --}}
            <div class="pt-1 space-y-2.5">
                @foreach([
                    \App\Helpers\StaticContent::LAYANAN_BENEFIT_1,
                    \App\Helpers\StaticContent::LAYANAN_BENEFIT_2,
                    \App\Helpers\StaticContent::LAYANAN_BENEFIT_3,
                ] as $benefit)
                    <div class="flex items-center gap-3 text-xs sm:text-sm font-bold text-slate-800">
                        <span class="w-6 h-6 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                            <i class="ph-bold ph-check text-xs"></i>
                        </span>
                        <span>{{ $benefit }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-2">
                <a href="#layanan-kontak-section"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white hover:bg-slate-100 text-slate-800 font-montserrat font-medium text-xs border border-slate-300 hover:border-[#ea580c] transition-all shadow-sm active:scale-95">
                    <i class="ph-bold ph-chat-circle-dots text-sm text-[#ea580c]"></i>
                    <span>Konsultasi Standar Pengerjaan</span>
                </a>
            </div>
        </div>

        {{-- Kolom Kanan: Grid 2×2 Standar Pengerjaan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
            <x-landing.kartu-fitur
                icon="ph-shield-check"
                tone="orange"
                meta="100% Orisinil"
                title="Perlindungan Cat Pabrik"
                desc="Melindungi lapisan pernis pabrik dari baret kerikil jalanan, kusam akibat sinar UV, dan bercak jamur air." />

            <x-landing.kartu-fitur
                icon="ph-paint-brush-broad"
                tone="emerald"
                meta="Presisi Panel"
                title="Teknisi Khusus Bodi & Panel"
                desc="Pelepasan handle & lampu menggunakan alat nilon tanpa merusak klip atau body orisinil." />

            <x-landing.kartu-fitur
                icon="ph-seal-check"
                tone="sky"
                meta="Garansi Pemasangan"
                title="{{ \App\Helpers\StaticContent::LAYANAN_GARANSI_TITLE }}"
                desc="{{ \App\Helpers\StaticContent::LAYANAN_GARANSI_DESC }}" />

            <x-landing.kartu-fitur
                icon="ph-wind"
                tone="slate"
                meta="Booth Steril"
                title="Ruangan Steril & Kontrol Suhu"
                desc="Pengerjaan indoor dengan kontrol suhu dan filtrasi debu agar hasil bebas gelembung udara." />
        </div>

    </div>

</div>
