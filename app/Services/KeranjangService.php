<?php

namespace App\Services;

use App\Exceptions\Keranjang\KeranjangPenuhException;
use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\Layanan;
use Illuminate\Support\Facades\DB;

/**
 * Service untuk manage shopping cart operations
 *
 * Handles:
 * - Get or create cart for user
 * - Add/update/remove items
 * - Calculate totals
 * - Clear cart
 */
class KeranjangService
{
    /**
     * Get atau create cart untuk user
     */
    public function getOrCreateCart(int|string $userId): Keranjang
    {
        return Keranjang::firstOrCreate(
            ['id_user' => (int) $userId, 'status' => 'active']
        );
    }

    /**
     * Add item ke cart dengan cek duplikasi & max 3 unique items
     *
     * @throws KeranjangPenuhException jika sudah 3 paket unik dan mencoba tambah paket baru
     */
    public function addItem(int|string $userId, int|string $idLayanan, int $quantity, mixed $customData = null): Keranjang
    {
        $keranjang = $this->getOrCreateCart($userId);
        $layanan   = Layanan::findOrFail($idLayanan);

        $existingItem = $keranjang->details()
            ->where('id_paket', $idLayanan)
            ->first();

        $itemCount = $keranjang->details()->count();
        if (!$existingItem && $itemCount >= $this->getMaxItems()) {
            throw new KeranjangPenuhException($this->getMaxItems());
        }

        DB::transaction(function () use ($keranjang, $layanan, $idLayanan, $quantity, $existingItem) {
            if ($existingItem) {
                $newQuantity = $existingItem->jumlah + $quantity;
                $existingItem->update([
                    'jumlah'   => $newQuantity,
                    'subtotal' => $newQuantity * $existingItem->harga_satuan,
                ]);
            } else {
                DetailKeranjang::create([
                    'id_keranjang' => $keranjang->id_keranjang,
                    'id_paket'     => $idLayanan,
                    'jumlah'       => $quantity,
                    'harga_satuan' => $layanan->harga,
                    'subtotal'     => $quantity * $layanan->harga,
                ]);
            }
        });

        return $keranjang->fresh()->load('details.layanan');
    }

    /**
     * Update quantity item di cart
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function updateItem(int|string $userId, int|string $idDetailKeranjang, int $quantity): Keranjang
    {
        $keranjang = $this->getOrCreateCart($userId);

        $item = $keranjang->details()
            ->findOrFail($idDetailKeranjang);

        $item->update([
            'jumlah'   => $quantity,
            'subtotal' => $quantity * $item->harga_satuan,
        ]);

        return $keranjang->fresh()->load('details.layanan');
    }

    /**
     * Remove item dari cart
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function removeItem(int|string $userId, int|string $idDetailKeranjang): Keranjang
    {
        $keranjang = $this->getOrCreateCart($userId);

        $keranjang->details()
            ->findOrFail($idDetailKeranjang)
            ->delete();

        return $keranjang->fresh()->load('details.layanan');
    }

    /**
     * Clear semua item di cart
     */
    public function clearCart(int|string $userId): Keranjang
    {
        $keranjang = $this->getOrCreateCart($userId);
        $keranjang->details()->delete();

        return $keranjang->fresh()->load('details.layanan');
    }

    /**
     * Get cart summary (total items & total harga)
     *
     * @return array{total_items: int, total_harga: float, details: \Illuminate\Database\Eloquent\Collection}
     */
    public function getCartSummary(int|string $userId): array
    {
        $keranjang  = $this->getOrCreateCart($userId);
        $details    = $keranjang->load('details');

        return [
            'total_items' => $details->details->count(),
            'total_harga' => (float) $details->details->sum('subtotal'),
            'details'     => $details->details,
        ];
    }

    /**
     * Check apakah cart empty
     */
    public function isCartEmpty(int|string $userId): bool
    {
        $keranjang = $this->getOrCreateCart($userId);
        return $keranjang->details()->count() === 0;
    }

    /**
     * Check apakah paket sudah ada di cart
     */
    public function isItemInCart(int|string $userId, int|string $idLayanan): bool
    {
        $keranjang = $this->getOrCreateCart($userId);
        return $keranjang->details()
            ->where('id_paket', $idLayanan)
            ->exists();
    }

    /**
     * Get cart item count (unique items)
     */
    public function getCartItemCount(int|string $userId): int
    {
        $keranjang = $this->getOrCreateCart($userId);
        return $keranjang->details()->count();
    }

    /**
     * Get max items allowed dari config
     */
    public function getMaxItems(): int
    {
        return (int) config('app_settings.cart.max_items', 5);
    }

    /**
     * Check apakah bisa menambah item baru
     */
    public function canAddMoreItems(int|string $userId): bool
    {
        return $this->getCartItemCount($userId) < $this->getMaxItems();
    }
}
