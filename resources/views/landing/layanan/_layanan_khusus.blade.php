{{-- ═══════════════════════════════════════════════════════════════════
     LAYANAN KHUSUS — JASA PASANG & CUSTOM
     Wireframe: dua kartu horizontal (gambar kiri, teks kanan, CTA kecil).
     Dua jenis layanan ini tidak ditampilkan sebagai kartu katalog karena
     prosesnya dialihkan langsung ke WhatsApp (lihat index.blade.php).
═══════════════════════════════════════════════════════════════════ --}}
<div class="space-y-5 sm:space-y-6" id="layanan-khusus-section">

    <x-landing.seksi-header
        eyebrow="Konsultasi Langsung"
        title="Jasa Pasang & Custom Wrap"
        desc="Dua layanan dengan spesifikasi khusus yang dihitung setelah konsultasi bersama teknisi kami.">
        <x-slot:action>
            <a href="{{ \App\Helpers\WhatsAppHelper::getJasaUrl() }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-[#ea580c] transition-colors">
                <i class="ph-bold ph-whatsapp-logo text-emerald-600"></i>
                <span>Chat Admin</span>
            </a>
        </x-slot:action>
    </x-landing.seksi-header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <x-landing.kartu-lebar
            image="{{ asset('images/layanan/jasa-pasang-mobil.webp') }}"
            image-alt="Jasa pasang stiker kendaraan"
            badge="Hemat Jasa"
            tone="emerald"
            title="Jasa Pasang Stiker & Decal"
            desc="Bawa bahan stiker pilihan Anda sendiri, teknisi kami menangani pemasangan presisi di booth steril."
            :href="\App\Helpers\WhatsAppHelper::getJasaUrl()"
            cta="Konsultasi Jasa Pasang" />

        <x-landing.kartu-lebar
            image="{{ asset('images/layanan/layanan-striping.webp') }}"
            image-alt="Custom wrap dan striping kendaraan"
            badge="Full Custom"
            tone="orange"
            title="Custom Wrap & Desain Khusus"
            desc="Warna, motif, dan striping dibuat sesuai kebutuhan kendaraan Anda, mulai dari atap karbon hingga full custom."
            :href="\App\Helpers\WhatsAppHelper::getCustomUrl()"
            cta="Konsultasi Custom" />
    </div>

</div>
