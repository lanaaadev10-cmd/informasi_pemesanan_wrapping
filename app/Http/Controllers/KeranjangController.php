<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\Layanan;

use App\Services\KeranjangLimitService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    /**
     * Tampilkan isi keranjang milik user yang sedang login
     */
    public function index()
    {
        $keranjang = Keranjang::where('id_user', Auth::id())
            ->where('status', 'active')
            ->with('details.layanan')
            ->first();

        $allItemIds = $keranjang ? $keranjang->details->pluck('id_detail')->toArray() : [];
        $sessionKey = 'selected_cart_' . Auth::id();

        if (session()->has($sessionKey)) {
            // Ambil ID yang tersimpan di sesi dan pastikan masih ada dalam keranjang
            $storedIds = (array) session($sessionKey, []);
            $selectedIds = array_values(array_intersect($storedIds, $allItemIds));
        } else {
            // Default: seluruh barang di keranjang terpilih secara otomatis
            $selectedIds = $allItemIds;
            session([$sessionKey => $selectedIds]);
        }

        return view('dashboard.customer.keranjang.index', compact('keranjang', 'selectedIds'));
    }

    /**
     * Simpan status pemilihan barang per-user (AJAX) ke dalam sesi terisolasi
     */
    public function simpanPilihan(Request $request)
    {
        $request->validate([
            'selected_ids'   => 'nullable|array',
            'selected_ids.*' => 'integer',
        ]);

        $keranjang = Keranjang::where('id_user', Auth::id())
            ->where('status', 'active')
            ->with('details')
            ->first();

        if (!$keranjang) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang aktif tidak ditemukan.',
            ], 404);
        }

        $allItemIds = $keranjang->details->pluck('id_detail')->toArray();
        $rawSelected = (array) $request->input('selected_ids', []);

        // Validasi kepemilikan ketat: hanya id_detail yang benar-benar milik keranjang user ini
        $validSelectedIds = array_values(array_intersect($rawSelected, $allItemIds));

        // Simpan dalam sesi terisolasi berdasarkan id user
        $sessionKey = 'selected_cart_' . Auth::id();
        session([$sessionKey => $validSelectedIds]);

        $selectedDetails = $keranjang->details->whereIn('id_detail', $validSelectedIds);
        $selectedSubtotal = $selectedDetails->sum(fn ($item) => (float) $item->subtotal);

        return response()->json([
            'success'            => true,
            'selected_ids'       => $validSelectedIds,
            'selected_count'     => $selectedDetails->count(),
            'total_cart_count'   => $keranjang->details->count(),
            'subtotal_raw'       => $selectedSubtotal,
            'subtotal_formatted' => 'Rp ' . number_format($selectedSubtotal, 0, ',', '.'),
        ]);
    }

    /**
     * Tambahkan paket layanan ke keranjang dengan validasi max 3 paket
     */
    public function tambah(Request $request)
    {
        $request->validate([
            'id_paket'       => 'required|exists:layanans,id_layanan',
            'jumlah'         => 'required|integer|min:1',
            'catatan_custom' => 'nullable|string|max:500',
        ]);

        $layanan = Layanan::findOrFail($request->id_paket);

        // Cari atau buat keranjang aktif milik user
        $keranjang = Keranjang::firstOrCreate(
            ['id_user' => Auth::id(), 'status' => 'active']
        );

        // Cek jumlah unique items (max 3)
        $itemCount = $keranjang->details()->count();

        // Cek apakah item sudah ada di keranjang
        $existingDetail = DetailKeranjang::where('id_keranjang', $keranjang->id_keranjang)
            ->where('id_paket', $request->id_paket)
            ->first();

        // Jika item belum ada dan sudah 3 item, tolak
        if (!$existingDetail && $itemCount >= 3) {
            return redirect()->route('keranjang.index')
                ->with('toast_error', 'Maksimal hanya 3 paket dalam keranjang. Silakan hapus paket lain terlebih dahulu.');
        }

        $hargaSatuan = $layanan->harga ?? 0;
        $subtotal    = $hargaSatuan * $request->jumlah;

        if ($existingDetail) {
            $existingDetail->update([
                'jumlah'   => $existingDetail->jumlah + $request->jumlah,
                'subtotal' => ($existingDetail->jumlah + $request->jumlah) * $hargaSatuan
            ]);
        } else {
            // Tambahkan item ke detail keranjang
            DetailKeranjang::create([
                'id_keranjang'   => $keranjang->id_keranjang,
                'id_paket'       => $request->id_paket,
                'jumlah'         => $request->jumlah,
                'catatan_custom' => $request->catatan_custom,
                'harga_satuan'   => $hargaSatuan,
                'subtotal'       => $subtotal,
            ]);
        }

        // Jika request datang dari tombol "Pesan / Booking Sekarang", langsung ke booking
        if ($request->has('direct_checkout')) {
            return redirect()->route('booking.create', ['layanan_id' => $request->id_paket]);
        }

        return redirect()->route('keranjang.index')
            ->with('toast_success', 'Paket berhasil ditambahkan ke keranjang!');
    }

    /**
     * Hapus satu item dari keranjang
     */
    public function hapus($id_detail)
    {
        $detail = DetailKeranjang::findOrFail($id_detail);

        // Pastikan item ini milik user yang sedang login
        if ($detail->keranjang->id_user !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $detail->delete();

        // Bersihkan ID yang terhapus dari pilihan sesi user
        $sessionKey = 'selected_cart_' . Auth::id();
        if (session()->has($sessionKey)) {
            $storedIds = (array) session($sessionKey, []);
            session([$sessionKey => array_values(array_diff($storedIds, [(int) $id_detail]))]);
        }

        return redirect()->route('keranjang.index')
            ->with('toast_success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh isi keranjang
     */
    public function kosongkan()
    {
        $keranjang = Keranjang::where('id_user', Auth::id())
            ->where('status', 'active')
            ->first();

        if ($keranjang) {
            $keranjang->details()->delete();
        }

        session()->forget('selected_cart_' . Auth::id());

        return redirect()->route('keranjang.index')
            ->with('toast_success', 'Keranjang berhasil dikosongkan.');
    }

    /**
     * Update jumlah unit layanan di keranjang
     */
    public function update(Request $request, $id_detail)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $detail = DetailKeranjang::findOrFail($id_detail);

        if ($detail->keranjang->id_user !== Auth::id()) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }
            abort(403, 'Akses ditolak.');
        }

        $hargaSatuan = $detail->harga_satuan;
        $subtotal = $request->jumlah * $hargaSatuan;

        $detail->update([
            'jumlah' => $request->jumlah,
            'subtotal' => $subtotal
        ]);

        if ($request->wantsJson() || $request->header('Accept') === 'application/json') {
            $keranjang = Keranjang::where('id_user', Auth::id())
                ->where('status', 'active')
                ->with('details')
                ->first();

            $total_payment = $keranjang->details->sum('subtotal');

            return response()->json([
                'success' => true,
                'jumlah' => $request->jumlah,
                'subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                'total_payment' => 'Rp ' . number_format($total_payment, 0, ',', '.')
            ]);
        }

        return redirect()->route('keranjang.index')
            ->with('toast_success', 'Jumlah unit berhasil diperbarui!');
    }
}
