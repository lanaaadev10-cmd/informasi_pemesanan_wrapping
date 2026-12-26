<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pesanan;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk Hub Transaksi Terpadu Customer Dashboard (Fase 1).
 * Menggabungkan riwayat jadwal Booking dan Pesanan dalam satu antarmuka terintegrasi.
 */
class TransaksiController extends Controller
{
    public function __construct(protected BookingService $bookingService) {}

    /**
     * Menampilkan daftar transaksi terpadu (Jadwal Booking & Pesanan).
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $type = $request->query('type', 'booking');
        if (!in_array($type, ['booking', 'pesanan'])) {
            $type = 'booking';
        }

        // Hitung notifikasi count / badge count untuk setiap tab
        $activeBookingsCount = Booking::where('user_id', $userId)
            ->whereNotIn('status', ['completed', 'rejected', 'cancelled'])
            ->count();

        $activePesanansCount = Pesanan::where('id_user', $userId)
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->count();

        // 1. Data Booking
        $bookingStatus = $request->query('booking_status');
        $bookingTab = $request->query('booking_tab', $bookingStatus ? null : 'all');

        $bookings = $this->bookingService->getUserBookings(
            userId: $userId,
            perPage: 8,
            status: $bookingStatus,
            tab: $bookingTab,
        );

        $bookingStats = $this->bookingService->getUserBookingStats($userId);

        // 2. Data Pesanan (Eager loading anti N+1)
        $pesananStatus = $request->query('pesanan_status');
        $pesananQuery = Pesanan::where('id_user', $userId)
            ->with(['form', 'pembayaran', 'details.layanan'])
            ->latest();

        if ($pesananStatus === 'menunggu_pembayaran') {
            $pesananQuery->whereIn('status', [
                Pesanan::STATUS_MENUNGGU_KONFIRMASI_ADMIN,
                Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
                Pesanan::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN,
            ]);
        } elseif ($pesananStatus === 'berjalan') {
            $pesananQuery->whereIn('status', [
                Pesanan::STATUS_DIKONFIRMASI,
                Pesanan::STATUS_SEDANG_DIPROSES,
            ]);
        } elseif ($pesananStatus === 'selesai') {
            $pesananQuery->where('status', Pesanan::STATUS_SELESAI);
        }

        $pesanans = $pesananQuery->paginate(8, ['*'], 'pesanan_page')->withQueryString();

        return view('dashboard.customer.transaksi.index', compact(
            'type',
            'bookings',
            'bookingStats',
            'bookingTab',
            'bookingStatus',
            'pesanans',
            'pesananStatus',
            'activeBookingsCount',
            'activePesanansCount'
        ));
    }

    /**
     * Halaman Pusat Tagihan & Pembayaran (Payment Center).
     * Mengumpulkan semua booking dan pesanan yang membutuhkan pembayaran / verifikasi transfer.
     */
    public function tagihan(Request $request)
    {
        $userId = Auth::id();

        // 1. Booking yang menunggu pembayaran atau bukti diunggah
        $unpaidBookings = Booking::where('user_id', $userId)
            ->whereIn('status', [
                \App\Enums\BookingStatus::AWAITING_PAYMENT->value,
                \App\Enums\BookingStatus::PAYMENT_UPLOADED->value,
            ])
            ->with(['layanan', 'payment'])
            ->latest()
            ->get();

        // 2. Pesanan yang menunggu pembayaran
        $unpaidPesanans = Pesanan::where('id_user', $userId)
            ->whereIn('status', [
                Pesanan::STATUS_MENUNGGU_KONFIRMASI_ADMIN,
                Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
                Pesanan::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN,
            ])
            ->with(['form', 'pembayaran', 'details.layanan'])
            ->latest()
            ->get();

        $totalUnpaidCount = $unpaidBookings->count() + $unpaidPesanans->count();

        // 3. Transaksi lunas terbaru (Booking / Pesanan) untuk akses unduh invoice instan saat status lunas
        $latestPaidBooking = Booking::where('user_id', $userId)
            ->whereIn('status', [
                \App\Enums\BookingStatus::APPROVED->value,
                \App\Enums\BookingStatus::IN_PROGRESS->value,
                \App\Enums\BookingStatus::COMPLETED->value,
            ])
            ->with('layanan')
            ->latest()
            ->first();

        $latestPaidPesanan = Pesanan::where('id_user', $userId)
            ->whereIn('status', [
                Pesanan::STATUS_DIKONFIRMASI,
                Pesanan::STATUS_SEDANG_DIPROSES,
                Pesanan::STATUS_SELESAI,
            ])
            ->with(['details.layanan', 'form'])
            ->latest()
            ->first();

        return view('dashboard.customer.transaksi.tagihan', compact(
            'unpaidBookings',
            'unpaidPesanans',
            'totalUnpaidCount',
            'latestPaidBooking',
            'latestPaidPesanan'
        ));
    }
}
