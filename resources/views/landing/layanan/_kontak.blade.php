{{-- ═══════════════════════════════════════════════════════════════════
     KONTAK & KONSULTASI WORKSHOP
     Wireframe: info workshop + peta di kiri (7 kolom), form di kanan (5 kolom).
     Daftar tautan sempit di wireframe dipindah ke footer/kanal ikon.
═══════════════════════════════════════════════════════════════════ --}}
@php
    $profil = $profil ?? null;
    $alamatWorkshop = $profil->alamat_perusahaan ?? ($profil->alamat ?? \App\Helpers\StaticContent::COMPANY_ADDRESS);
    $mapsEmbed = !empty($profil->maps_url)
        ? $profil->maps_url
        : 'https://maps.google.com/maps?q=' . urlencode($alamatWorkshop) . '&z=15&output=embed';
    $mapsLink = 'https://maps.google.com/?q=' . urlencode($alamatWorkshop);
@endphp

<div class="space-y-6 sm:space-y-8" id="layanan-kontak-section">

    <x-landing.seksi-header
        eyebrow="03 / Hubungi Workshop"
        title="Hubungi Kami"
        desc="Konsultasikan desain striping, pilihan warna bahan, atau jadwalkan kedatangan langsung ke workshop kami." />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-stretch">

        {{-- ─── Kiri: Info Workshop + Peta ─── --}}
        <div class="lg:col-span-7 bg-slate-900 text-white rounded-3xl p-5 sm:p-7 border border-slate-800 shadow-sm flex flex-col gap-5">

            <div class="space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-bold text-emerald-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Workshop Buka Setiap Hari</span>
                </div>

                <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                    {{ \App\Helpers\StaticContent::APP_NAME }}
                </h3>

                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-normal">
                    {{ \App\Helpers\StaticContent::COMPANY_DESCRIPTION }}
                </p>
            </div>

            {{-- Peta --}}
            <div class="rounded-2xl overflow-hidden border border-white/10 bg-slate-800 aspect-[16/10] sm:aspect-[16/9]">
                <iframe
                    src="{{ $mapsEmbed }}"
                    title="Lokasi workshop {{ \App\Helpers\StaticContent::APP_NAME }}"
                    width="100%"
                    height="100%"
                    loading="lazy"
                    allowfullscreen=""
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full h-full border-0"></iframe>
            </div>

            <div class="space-y-2 text-xs text-slate-300 font-normal">
                <div class="flex items-start gap-2.5">
                    <i class="ph-bold ph-map-pin text-sm text-[#ea580c] shrink-0 mt-0.5"></i>
                    <span>{{ $alamatWorkshop }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="ph-bold ph-clock text-sm text-[#ea580c] shrink-0"></i>
                    <span>Senin - Sabtu: 09.00 - 18.00 WIB</span>
                </div>
                <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 pt-1 text-[11px] font-bold text-[#ea580c] hover:text-orange-400 transition-colors">
                    <i class="ph-bold ph-navigation-arrow"></i>
                    <span>Petunjuk arah ke workshop</span>
                </a>
            </div>

            {{-- Kanal Resmi --}}
            <div class="pt-4 border-t border-white/10 space-y-2.5">
                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                    Kanal Resmi Workshop:
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <a href="{{ \App\Helpers\StaticContent::COMPANY_WHATSAPP }}"
                       target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-white/10 hover:bg-emerald-600 text-white text-[11px] font-bold transition-all border border-white/10 active:scale-95">
                        <i class="ph-bold ph-whatsapp-logo text-sm text-emerald-400"></i>
                        <span>WhatsApp</span>
                    </a>

                    <a href="{{ \App\Helpers\StaticContent::INSTAGRAM_URL }}"
                       target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-white/10 hover:bg-pink-600 text-white text-[11px] font-bold transition-all border border-white/10 active:scale-95">
                        <i class="ph-bold ph-instagram-logo text-sm text-pink-400"></i>
                        <span>Instagram</span>
                    </a>

                    <a href="{{ \App\Helpers\StaticContent::TIKTOK_URL }}"
                       target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-white/10 hover:bg-slate-700 text-white text-[11px] font-bold transition-all border border-white/10 active:scale-95">
                        <i class="ph-bold ph-tiktok-logo text-sm"></i>
                        <span>TikTok</span>
                    </a>

                    <a href="{{ $mapsLink }}"
                       target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-white/10 hover:bg-blue-600 text-white text-[11px] font-bold transition-all border border-white/10 active:scale-95">
                        <i class="ph-bold ph-compass text-sm text-blue-400"></i>
                        <span>Maps</span>
                    </a>
                </div>
            </div>

        </div>

        {{-- ─── Kanan: Form Konsultasi ─── --}}
        <div class="lg:col-span-5 bg-slate-50 border border-slate-200/90 rounded-3xl p-5 sm:p-7 flex flex-col justify-between shadow-sm">
            <div class="space-y-4">
                <div>
                    <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                        Tanya Konsultasi / Estimasi Pengerjaan
                    </h3>
                    <p class="text-xs text-slate-500 font-normal leading-relaxed mt-1">
                        Tuliskan kebutuhan modifikasi kendaraan Anda. Tombol di bawah langsung menghubungkan pesan ke WhatsApp teknisi.
                    </p>
                </div>

                <div class="space-y-3 pt-1">
                    <div>
                        <label for="consult-name" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Nama Anda:
                        </label>
                        <input type="text" id="consult-name" name="nama" required autocomplete="name"
                               placeholder="Contoh: Budi Santoso"
                               class="w-full bg-white border border-slate-200 focus:border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label for="consult-vehicle" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Tipe Kendaraan / Motor / Mobil:
                        </label>
                        <input type="text" id="consult-vehicle" name="kendaraan" required
                               placeholder="Contoh: Honda Vario 160 / Toyota Innova Reborn"
                               class="w-full bg-white border border-slate-200 focus:border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label for="consult-message" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Kebutuhan / Rencana Pengerjaan:
                        </label>
                        <textarea id="consult-message" name="kebutuhan" rows="4"
                                  placeholder="Contoh: Mau tanya estimasi pasang full body wrap Oracal hitam doff dan durasi pengerjaan..."
                                  class="w-full bg-white border border-slate-200 focus:border-slate-800 rounded-xl p-3.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none transition-all resize-none"></textarea>
                    </div>
                </div>
            </div>

            <div class="pt-5 mt-4 border-t border-slate-200/80">
                <button type="button" onclick="sendQuickWhatsAppConsultation()"
                        class="w-full py-3.5 px-6 rounded-full bg-gradient-to-r from-[#ea580c] to-[#f97316] hover:brightness-105 text-white font-montserrat font-medium text-xs sm:text-sm tracking-wide transition-all shadow-md shadow-orange-500/20 flex items-center justify-center gap-2 hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <i class="ph-bold ph-paper-plane-tilt text-sm text-white"></i>
                    <span>Kirim Pesan ke WhatsApp Workshop</span>
                </button>
                <p class="text-[10px] text-slate-400 text-center mt-2">
                    Pesan dibuka di WhatsApp, belum terkirim otomatis.
                </p>
            </div>
        </div>

    </div>

</div>

<script>
    function sendQuickWhatsAppConsultation() {
        const name = (document.getElementById('consult-name')?.value || '').trim();
        const vehicle = (document.getElementById('consult-vehicle')?.value || '').trim();
        const msg = (document.getElementById('consult-message')?.value || '').trim();

        if (name === '') {
            document.getElementById('consult-name')?.focus();
            return;
        }
        if (vehicle === '') {
            document.getElementById('consult-vehicle')?.focus();
            return;
        }

        let text = 'Halo {{ \App\Helpers\StaticContent::APP_NAME }}, saya ingin konsultasi layanan wrapping:\n';
        if (name) text += '- Nama: ' + name + '\n';
        if (vehicle) text += '- Kendaraan: ' + vehicle + '\n';
        if (msg) text += '- Kebutuhan: ' + msg + '\n';

        const phone = '{{ \App\Helpers\StaticContent::COMPANY_PHONE }}';
        const url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(text);
        window.open(url, '_blank');
    }
</script>
