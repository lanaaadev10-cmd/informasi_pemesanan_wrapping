@extends('layouts.dashboard-customer')

@php
    $statusVal = $pesanan->status instanceof \App\Enums\OrderStatus ? $pesanan->status->value : $pesanan->status;
    $isPaymentPending = $statusVal === 'menunggu_pembayaran';
    $pageHeading = $isPaymentPending
        ? ($profil->status_verifikasi_pembayaran ?? 'Verifikasi Pembayaran')
        : 'Detail Pesanan';
@endphp

@section('title', $pageHeading . ' - ' . $pesanan->kode_pesanan)

@section('content')
<div class="max-w-6xl mx-auto py-8 text-slate-900 space-y-8 relative overflow-hidden">
    <div class="absolute top-0 right-10 w-[500px] h-[400px] bg-[#FF6B00]/5 rounded-full blur-[130px] pointer-events-none z-0"></div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 z-10 relative border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold tracking-tight text-slate-900">{{ $pageHeading }}</h1>
        </div>
        
        <div class="flex items-center gap-4">
            @if ($isPaymentPending)
                <span class="text-[10px] text-slate-400 font-montserrat font-bold">Langkah 4 dari 4</span>
                <div class="flex gap-1.5">
                    <div class="w-8 h-1 bg-[#FF6B00] rounded-full"></div>
                    <div class="w-8 h-1 bg-[#FF6B00] rounded-full"></div>
                    <div class="w-8 h-1 bg-[#FF6B00] rounded-full"></div>
                    <div class="w-12 h-1 bg-[#FF6B00] rounded-full shadow-[0_0_8px_rgba(255,107,0,0.6)]"></div>
                </div>
                <span class="text-[10px] text-[#FF6B00] font-montserrat font-bold">Pembayaran Manual</span>
            @else
                <span class="inline-flex items-center gap-2 text-[10px] font-montserrat font-bold uppercase tracking-widest px-3 py-1.5 rounded-full border border-slate-200 bg-slate-50 text-slate-600">
                    {{ $pesanan->label_status }}
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 z-10 relative">
        {{-- Kolom Kiri: Detail Transfer Bank & Ringkasan --}}
        @include('dashboard.customer.pesanan.partials._detail_transfer')

        {{-- Kolom Kanan: Form Upload Bukti atau Status Terkini --}}
        @include('dashboard.customer.pesanan.partials._aksi_status')
    </div>
</div>

{{-- Skrip Interaktif, Preview Upload, dan Notifikasi Toast --}}
@include('dashboard.customer.pesanan.partials._skrip_detail_pesanan')
@endsection
