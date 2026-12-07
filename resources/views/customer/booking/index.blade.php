@extends('layouts.dashboard-customer')

@php
    $accentColor = '#ff6b00';

    // Tanggal relatif (hari ini / besok / H-1) — dipakai di kartu.
    $dateInfo = function (?string $date) {
        if (!$date) return null;
        $d = \Carbon\Carbon::parse($date)->startOfDay();
        $today = now()->startOfDay();
        $diff = $today->diffInDays($d, false);
        $label = match (true) {
            $diff === 0 => ['text-[#ff6b00]', 'Hari Ini'],
            $diff === 1 => ['text-[#ff6b00]', 'Besok'],
            $diff === -1 => ['text-gray-500', 'Kemarin'],
            $diff < 0 => ['text-gray-500', 'Lewat'],
            $diff <= 3 => ['text-sky-400', 'Segera'],
            default => ['text-gray-500', null],
        };
        return $label;
    };
@endphp

@section('title', 'Booking Saya')

@section('content')
<div class="max-w-6xl mx-auto text-slate-900 space-y-8 relative overflow-hidden">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 z-10 relative border-b border-slate-200 pb-6">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[#ff6b00] text-[10px] font-montserrat font-bold uppercase tracking-widest mb-2.5">
                Sistem Informasi Wrapping
            </div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-heading font-black tracking-tight text-slate-900">Booking Saya</h1>
            <p class="text-xs sm:text-sm font-sans text-slate-500 mt-1">Kelola jadwal pengerjaan wrapping kendaraan Anda dalam satu panel terpadu.</p>
        </div>
        <a href="{{ route('booking.create') }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#ff6b00] hover:bg-[#ea580c] text-white font-montserrat font-bold text-xs uppercase tracking-wider rounded-2xl transition-all shadow-md shadow-orange-500/20 hover:scale-[1.02] active:scale-95 shrink-0 w-full sm:w-auto">
            <i class="ph-bold ph-calendar-plus text-base"></i> Booking Jadwal Baru
        </a>
    </div>

    {{-- Statistik ringkas (Sekaligus Filter Cepat) --}}
    @php
        $currentTab = $tab ?? request('tab', 'all');
        if (request('status') && !request('tab')) {
            $currentTab = match(request('status')) {
                'awaiting_payment' => 'unpaid',
                'pending', 'confirmed', 'payment_uploaded', 'approved', 'in_progress' => 'processing',
                'completed' => 'completed',
                'cancelled', 'rejected' => 'cancelled',
                default => 'all',
            };
        }

        $statCards = [
            [
                'key' => 'all',
                'label' => 'Total Booking',
                'value' => $stats['tab_all'] ?? $stats['total'] ?? 0,
                'icon' => 'ph-calendar-check',
                'color' => 'text-[#FF6B00]',
                'activeBorder' => 'border-orange-500',
                'url' => route('booking.index'),
            ],
            [
                'key' => 'unpaid',
                'label' => 'Menunggu Pembayaran',
                'value' => $stats['tab_unpaid'] ?? 0,
                'icon' => 'ph-credit-card',
                'color' => 'text-[#FF6B00]',
                'activeBorder' => 'border-orange-500',
                'url' => route('booking.index', ['tab' => 'unpaid']),
            ],
            [
                'key' => 'processing',
                'label' => 'Sedang Diproses',
                'value' => $stats['tab_processing'] ?? 0,
                'icon' => 'ph-gear-six',
                'color' => 'text-slate-700',
                'activeBorder' => 'border-orange-500',
                'url' => route('booking.index', ['tab' => 'processing']),
            ],
            [
                'key' => 'completed',
                'label' => 'Selesai',
                'value' => $stats['tab_completed'] ?? 0,
                'icon' => 'ph-check-circle',
                'color' => 'text-slate-700',
                'activeBorder' => 'border-orange-500',
                'url' => route('booking.index', ['tab' => 'completed']),
            ],
        ];

        $emptyMessage = match($currentTab) {
            'unpaid' => 'Tidak Ada Booking yang Menunggu Pembayaran',
            'processing' => 'Tidak Ada Booking yang Sedang Diproses',
            'completed' => 'Belum Ada Booking yang Berstatus Selesai',
            'cancelled' => 'Tidak Ada Booking yang Dibatalkan atau Ditolak',
            default => 'Belum Ada Jadwal Booking',
        };

        $emptySubtext = match($currentTab) {
            'unpaid' => 'Semua tagihan pesanan Anda sudah dibayar atau dalam proses verifikasi tim kami.',
            'processing' => 'Saat ini belum ada pesanan wrapping yang sedang dalam tahap konfirmasi maupun pengerjaan.',
            'completed' => 'Riwayat pengerjaan wrapping yang telah selesai akan tercatat rapi di sini.',
            'cancelled' => 'Tidak ada booking yang dibatalkan atau ditolak.',
            default => 'Amankan slot kuota harian kendaraan Anda untuk garansi pengerjaan wrapping terbaik dari tim teknisi kami.',
        };
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 z-10 relative">
        @foreach($statCards as $card)
            @php
                $isCardActive = ($currentTab === $card['key']);
            @endphp
            <a href="{{ $card['url'] }}"
               class="bg-white border {{ $isCardActive ? $card['activeBorder'] . ' ring-2 ring-orange-200 shadow-md' : 'border-slate-200/80 hover:border-orange-300' }} rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 transition-all shadow-sm group hover:scale-[1.01] active:scale-[0.99]">
                <div class="min-w-0">
                    <p class="text-xl sm:text-2xl md:text-3xl font-heading font-black tracking-tight text-slate-900">{{ number_format($card['value']) }}</p>
                    <p class="text-[9px] sm:text-[10px] font-montserrat font-bold uppercase tracking-wider text-slate-500 mt-1 truncate">{{ $card['label'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center {{ $card['color'] }} shrink-0 transition-colors">
                    <i class="ph-bold {{ $card['icon'] }} text-lg"></i>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Daftar booking --}}
    @if($bookings->isEmpty())
        <div class="text-center py-16 sm:py-20 z-10 relative bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center text-[#FF6B00] text-2xl mx-auto mb-4">
                <i class="ph-bold ph-calendar-blank"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-heading font-bold text-slate-900 mb-2">
                {{ $emptyMessage }}
            </h3>
            <p class="text-xs sm:text-sm font-sans text-slate-500 max-w-md mx-auto mb-6 leading-relaxed">
                {{ $emptySubtext }}
            </p>
            <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 px-6 py-3.5 min-h-[44px] bg-[#FF6B00] hover:bg-[#ea580c] text-white font-montserrat font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-orange-500/20 transition-all active:scale-95">
                <i class="ph-bold ph-plus-circle text-base"></i> Buat Booking Sekarang
            </a>
        </div>
    @else
        <div class="space-y-4 z-10 relative">
            @foreach($bookings as $booking)
                @php
                    $statusValue = $booking->status instanceof \App\Enums\BookingStatus ? $booking->status->value : $booking->status;
                    $info = $dateInfo($booking->booking_date?->toDateString());
                    $isPast = $booking->booking_date?->isPast();
                @endphp
                <div class="group bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 md:p-6 hover:border-orange-300 transition-all shadow-sm relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start sm:items-center gap-4 min-w-0">
                            {{-- Chip tanggal --}}
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl border flex flex-col items-center justify-center shrink-0 shadow-sm {{ $isPast ? 'bg-slate-100 border-slate-200 text-slate-400' : 'bg-orange-50 border-orange-200 text-[#ff6b00]' }}">
                                <span class="text-xl sm:text-2xl font-heading font-black leading-none">{{ $booking->booking_date?->format('d') }}</span>
                                <span class="text-[8px] sm:text-[9px] font-montserrat font-bold uppercase tracking-widest mt-1 {{ $isPast ? 'text-slate-400' : 'text-slate-500' }}">{{ $booking->booking_date?->translatedFormat('M Y') }}</span>
                            </div>

                            {{-- Info utama --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="font-mono font-bold text-slate-900 text-sm sm:text-base tracking-wide">{{ $booking->booking_code }}</span>
                                    @include('customer.booking.partials._lencana_status', ['statusValue' => $statusValue])
                                </div>
                                <p class="text-xs sm:text-sm font-montserrat font-bold text-slate-700 mt-1 flex items-center gap-2 flex-wrap">
                                    <span class="truncate max-w-[200px] sm:max-w-none">{{ $booking->service_name_snapshot ?? ($booking->layanan?->nama_layanan ?? 'Proyek Custom Wrapping') }}</span>
                                    @if($booking->vehicle_name)
                                        <span class="text-slate-300 hidden sm:inline">&bull;</span>
                                        <span class="text-[#ff6b00] truncate max-w-[160px] sm:max-w-none">{{ $booking->vehicle_name }}</span>
                                    @endif
                                </p>
                                <div class="flex items-center gap-3 mt-1.5 flex-wrap font-sans text-xs text-slate-500">
                                    <span>{{ $booking->booking_date?->translatedFormat('l, d F Y') }}</span>
                                    @if($info && $info[1])
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="text-[#ff6b00] font-montserrat font-bold uppercase tracking-wider text-[10px]">{{ $info[1] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Aksi --}}
                        <div class="flex items-center justify-between sm:justify-end gap-2.5 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0 flex-wrap">
                            <div class="inline-flex">
                                @include('customer.booking.partials._lencana_pembayaran', ['paymentType' => $booking->payment_type])
                            </div>
                            @if($statusValue === 'completed')
                                @if($booking->rating)
                                    <span class="inline-flex items-center gap-1 px-3 py-2 text-[10px] font-montserrat font-bold text-amber-600 bg-amber-50 border border-amber-200 rounded-xl">
                                        <i class="ph-fill ph-star"></i> Telah Diulas
                                    </span>
                                @else
                                    <button type="button"
                                            onclick="window.openRatingModal({
                                                bookingId: {{ $booking->id }},
                                                serviceName: '{{ addslashes($booking->service_name_snapshot ?? ($booking->layanan?->nama_layanan ?? 'Layanan Wrapping')) }}',
                                                orderCode: '{{ $booking->booking_code }}'
                                            })"
                                            class="inline-flex items-center justify-center gap-1 px-3.5 py-2 text-xs font-montserrat font-bold uppercase tracking-wider text-white bg-[#FF6B00] hover:bg-[#ea580c] rounded-xl transition-all shadow-md shadow-orange-500/20 active:scale-95">
                                        <i class="ph-bold ph-star text-xs"></i> Ulas
                                    </button>
                                @endif
                            @endif
                            <a href="{{ route('booking.show', $booking->id) }}"
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-montserrat font-bold uppercase tracking-wider text-slate-700 bg-slate-50 hover:bg-[#ff6b00] hover:text-white border border-slate-200 hover:border-[#ff6b00] rounded-xl transition-all shadow-sm active:scale-95">
                                Detail <i class="ph-bold ph-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="z-10 relative pt-4">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection