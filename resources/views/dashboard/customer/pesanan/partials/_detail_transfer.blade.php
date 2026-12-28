{{-- Detail Transfer dan Ringkasan Pesanan --}}
@php
    $statusVal = $statusVal ?? ($pesanan->status instanceof \App\Enums\OrderStatus ? $pesanan->status->value : $pesanan->status);
    $isPaymentPending = $statusVal === 'menunggu_pembayaran';
    $paymentBanks = config('payment.banks', []);
    $activeBankKey = config('payment.active_bank', 'BNI');
    $activeBank = $paymentBanks[$activeBankKey] ?? reset($paymentBanks) ?: [];
    $isActiveBank = (bool) ($activeBank['is_active'] ?? false);
    $copyValue = $activeBank['account_number_copy'] ?? '';
    $copyTitle = $profil->cta_salin_rekening ?? 'Salin Nomor Rekening';
    $paymentDisclaimer = config('payment.disclaimer');
@endphp
<div class="lg:col-span-7 space-y-6">
    @if ($isPaymentPending)
    <div class="bg-white border border-slate-200/80 rounded-3xl p-8 shadow-sm">
        <div class="flex items-center gap-3 mb-6">
            <i class="ph ph-bank text-[#FF6B00] text-2xl"></i>
            <h2 class="text-xl font-heading font-bold text-slate-900">Detail Transfer</h2>
        </div>

        <p class="text-xs font-sans text-slate-500 mb-8 leading-relaxed">
            Silakan selesaikan pembayaran Anda dengan mentransfer jumlah yang sesuai ke rekening bank resmi kami di bawah ini.
        </p>

        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 relative overflow-hidden mb-6">
            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-white/5 rounded-full blur-2xl"></div>

            <div class="grid grid-cols-3 gap-y-6 relative z-10">
                <div class="col-span-1 text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest">{{ $profil->label_nama_bank ?? 'Nama Bank' }}</div>
                <div class="col-span-2 text-right text-xs font-montserrat font-bold text-slate-900">
                    {{ $activeBank['name'] ?? 'Bank Negara Indonesia (BNI)' }}
                    @unless ($isActiveBank)
                        <span class="ml-1.5 text-[9px] px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 uppercase">
                            {{ $activeBank['status_label'] ?? 'Belum tersedia' }}
                        </span>
                    @endunless
                </div>

                <div class="col-span-1 text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest flex items-center">{{ $profil->label_no_rekening ?? 'No. Rekening' }}</div>
                <div class="col-span-2 text-right flex items-center justify-end gap-3">
                    <span class="text-xl md:text-2xl font-mono font-black text-slate-900 tracking-widest">
                        {{ $isActiveBank ? ($activeBank['account_number_display'] ?? '-') : ($activeBank['status_label'] ?? 'Belum tersedia') }}
                    </span>
                    @if ($isActiveBank && $copyValue !== '')
                        <button type="button"
                                data-copy="{{ $copyValue }}"
                                onclick="copyToClipboard(this.dataset.copy)"
                                class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 shadow-sm flex items-center justify-center transition-colors text-slate-600 hover:text-slate-900"
                                title="{{ $copyTitle }}">
                            <i class="ph ph-copy text-sm"></i>
                        </button>
                    @endif
                </div>

                <div class="col-span-1 text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest">{{ $profil->label_atas_nama ?? 'Atas Nama' }}</div>
                <div class="col-span-2 text-right text-xs font-montserrat font-bold text-slate-900">
                    {{ $isActiveBank ? ($activeBank['account_holder'] ?? '-') : '-' }}
                </div>
            </div>
        </div>

        @if (!empty($paymentDisclaimer))
            <div class="flex gap-3 text-[10px] text-amber-700 bg-amber-50 rounded-xl p-3.5 border border-amber-200/80 mb-6">
                <i class="ph-fill ph-warning text-amber-600 text-base shrink-0"></i>
                <p class="leading-relaxed">{{ $paymentDisclaimer }}</p>
            </div>
        @endif

        <div class="bg-orange-50/80 border border-orange-200 rounded-2xl p-6 flex justify-between items-center mb-6">
            <div>
                <span class="text-[9px] font-montserrat font-bold text-[#FF6B00] uppercase tracking-widest block mb-1">{{ $profil->label_total_bayar ?? 'Total yang Harus Dibayar' }}</span>
                <span class="text-2xl font-heading font-bold text-[#FF6B00]">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-[#FF6B00]">
                <i class="ph ph-wallet text-2xl"></i>
            </div>
        </div>

        <div class="flex gap-3 text-[10px] text-slate-500 bg-slate-50 rounded-xl p-4 border border-slate-200">
            <i class="ph-fill ph-info text-[#FF6B00] text-lg shrink-0"></i>
            <p class="leading-relaxed">
                <strong class="text-slate-700">Penting:</strong> Pastikan Anda mentransfer jumlah yang sesuai. Pembayaran biasanya diverifikasi dalam 30 menit setelah upload bukti selama jam kerja (09:00 - 18:00).
            </p>
        </div>
    </div>
    @endif

    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm">
        <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest block mb-4">{{ $profil->section_ringkasan_pesanan ?? 'Ringkasan Pesanan' }}</span>

        @php
            $firstItem = $pesanan->details->first();
            $thumbnail = $firstItem?->layanan->foto_contoh;
            $imageUrl = \App\Helpers\StaticContent::fotoUrlAtauNull($thumbnail ?? '');
        @endphp

        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $pesanan->form->model_kendaraan ?? 'Kendaraan Wrapping' }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center gap-0.5 bg-slate-100 text-slate-400 text-center px-1">
                            <i class="ph ph-image text-lg"></i>
                            <span class="text-[7px] leading-tight font-montserrat font-bold">Foto belum dimuat</span>
                        </div>
                    @endif
                </div>
                <div>
                    <h4 class="text-sm font-montserrat font-bold text-slate-900 leading-tight mb-1">
                        {{ $pesanan->form->model_kendaraan ?? 'Kendaraan Wrapping' }} - {{ $firstItem?->layanan->nama_layanan ?? 'Custom Wrap' }}
                    </h4>
                    <span class="text-[10px] text-slate-400 font-mono">Project ID: #{{ $pesanan->kode_pesanan }}</span>
                </div>
            </div>

            <div class="shrink-0 hidden sm:block">
                @if ($isPaymentPending)
                    <span class="bg-orange-50 border border-orange-200 text-[#FF6B00] text-[9px] font-montserrat font-bold uppercase tracking-widest px-3 py-1.5 rounded-full">
                        {{ $profil->status_menunggu_pembayaran ?? 'Menunggu Pembayaran' }}
                    </span>
                @else
                    <span class="bg-slate-50 border border-slate-200 text-slate-600 text-[9px] font-montserrat font-bold uppercase tracking-widest px-3 py-1.5 rounded-full">
                        {{ $pesanan->label_status }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>