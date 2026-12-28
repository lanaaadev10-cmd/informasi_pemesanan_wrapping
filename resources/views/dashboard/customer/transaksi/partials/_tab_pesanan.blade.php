{{-- Konten Tab: Pesanan & Pembayaran --}}
<div class="space-y-6 z-10 relative" role="tabpanel" aria-labelledby="tab-pesanan">
    {{-- Filter Sub-Tabs Pesanan --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar">
        @php
            $pesananFilters = [
                '' => 'Semua Pesanan',
                'menunggu_pembayaran' => 'Tagihan / Menunggu Bayar',
                'berjalan' => 'Sedang Dikerjakan',
                'selesai' => 'Selesai',
            ];
        @endphp
        @foreach($pesananFilters as $fKey => $fLabel)
            @php
                $isActive = ((string) $pesananStatus === (string) $fKey);
            @endphp
            <a href="{{ route('transaksi.index', ['type' => 'pesanan', 'pesanan_status' => $fKey]) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[42px] rounded-xl text-xs font-montserrat font-bold uppercase tracking-wider whitespace-nowrap transition-all {{ $isActive ? 'bg-[#FF6B00] text-white shadow-sm font-bold' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border border-slate-200' }}">
                <span>{{ $fLabel }}</span>
            </a>
        @endforeach
    </div>

    {{-- Daftar Kartu Pesanan --}}
    @if($pesanans->isEmpty())
        <div class="bg-white border border-slate-200/80 rounded-[28px] p-12 sm:p-16 text-center shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center text-[#FF6B00] text-2xl mx-auto mb-4">
                <i class="ph-bold ph-receipt"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-heading font-bold text-slate-900 mb-2">
                Tidak Ada Pesanan Layanan
            </h3>
            <p class="text-xs sm:text-sm font-sans text-slate-500 max-w-md mx-auto mb-6">
                Belum ada pesanan pada kategori ini. Anda dapat menjelajahi paket layanan dan melakukan pemesanan langsung.
            </p>
            <a href="{{ route('katalog.user') }}"
               class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#FF6B00] hover:bg-[#E05D00] text-white font-montserrat font-extrabold rounded-xl text-xs uppercase tracking-wider shadow-md active:scale-95 transition-all">
                <i class="ph-bold ph-storefront text-base"></i> Jelajahi Layanan
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($pesanans as $ps)
                @php
                    $stVal = $ps->status instanceof \App\Enums\OrderStatus ? $ps->status->value : $ps->status;
                    $isWaitingPay = in_array($stVal, ['menunggu_pembayaran', 'menunggu_konfirmasi_admin', 'menunggu_verifikasi_pembayaran']);
                    $isDone = ($stVal === 'selesai');
                    $isWork = in_array($stVal, ['sedang_diproses', 'dikonfirmasi']);
                    $thumbnail = $ps->details->first()?->layanan?->foto_contoh;
                    $imageUrl = \App\Helpers\StaticContent::fotoUrlAtauNull($thumbnail ?? '');
                @endphp
                <div class="bg-white border border-slate-200/80 hover:border-[#FF6B00]/60 rounded-[24px] overflow-hidden flex flex-col md:flex-row group transition-all shadow-sm hover:shadow-md">
                    
                    <!-- Thumbnail Visual -->
                    <div class="md:w-56 h-40 md:h-auto relative shrink-0 bg-slate-100 overflow-hidden">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $ps->form?->model_kendaraan ?? 'Mobil' }}" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-black/40 via-transparent to-transparent"></div>
                        @else
                            <div class="w-full h-full min-h-40 flex flex-col items-center justify-center gap-1.5 bg-slate-100 text-slate-400 px-4 text-center">
                                <i class="ph ph-image text-3xl"></i>
                                <span class="text-[11px] font-montserrat font-bold">Foto belum dimuat</span>
                            </div>
                        @endif
                    </div>

                    <!-- Detail Content -->
                    <div class="p-5 sm:p-6 flex flex-col justify-between flex-grow gap-4">
                        <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                            <div class="space-y-1">
                                <!-- Header & Clean Text Status -->
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-widest">
                                        #{{ $ps->kode_pesanan }}
                                    </span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-montserrat font-bold uppercase tracking-wider {{ $isWork || $isWaitingPay ? 'text-[#FF6B00]' : ($isDone ? 'text-emerald-600' : 'text-slate-500') }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $isWork || $isWaitingPay ? 'bg-[#FF6B00] animate-pulse' : ($isDone ? 'bg-emerald-500' : 'bg-slate-400') }}"></span>
                                        {{ $ps->label_status }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-heading font-bold text-slate-900 leading-tight">
                                    {{ $ps->form?->model_kendaraan ?? 'Kendaraan Customer' }}
                                </h3>
                                <p class="text-xs font-sans text-slate-500">
                                    {{ $ps->details->first()?->layanan?->nama_layanan ?? 'Full Wrapping' }}
                                    @if($ps->form?->warna_kendaraan)
                                        &bull; Warna: {{ $ps->form->warna_kendaraan }}
                                    @endif
                                </p>
                            </div>

                            <div class="text-left sm:text-right">
                                <span class="text-[9px] font-montserrat font-bold text-slate-400 uppercase tracking-widest block mb-0.5">Total Tagihan</span>
                                <span class="text-[#FF6B00] font-heading font-bold text-xl sm:text-2xl">
                                    Rp {{ number_format($ps->total_harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Actions Bar -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-4 text-xs font-montserrat font-bold text-slate-500">
                                <span>Dipesan: {{ \Carbon\Carbon::parse($ps->tanggal_pesan)->translatedFormat('d M Y') }}</span>
                            </div>

                            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                                @if($isWaitingPay)
                                    <a href="{{ route('pesanan.show', $ps->id_pesanan) }}"
                                       class="w-full sm:w-auto text-center px-5 py-2.5 min-h-[44px] bg-[#FF6B00] hover:bg-[#E05D00] text-white font-montserrat font-extrabold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md flex items-center justify-center gap-1.5 active:scale-95">
                                        <span>Bayar Tagihan</span>
                                        <i class="ph-bold ph-arrow-right text-xs"></i>
                                    </a>
                                @else
                                    <a href="{{ route('pesanan.show', $ps->id_pesanan) }}"
                                       class="w-full sm:w-auto text-center px-5 py-2.5 min-h-[44px] bg-white hover:bg-slate-900 hover:text-white border border-slate-200 hover:border-slate-900 text-slate-800 font-montserrat font-bold text-xs uppercase tracking-wider rounded-xl transition-all flex items-center justify-center gap-1.5 active:scale-95 shadow-sm">
                                        <span>Lihat Rincian</span>
                                        <i class="ph-bold ph-arrow-right text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $pesanans->appends(['type' => 'pesanan', 'pesanan_status' => $pesananStatus])->links() }}
        </div>
    @endif
</div>
