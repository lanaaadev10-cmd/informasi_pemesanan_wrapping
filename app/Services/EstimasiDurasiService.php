<?php

namespace App\Services;

use App\Models\Layanan;
use Illuminate\Support\Collection;

class EstimasiDurasiService
{
    public const DEFAULT_HARI = 5;

    public const DEFAULT_LABEL = '4 - 5 Hari Kerja';

    /**
     * Ambil jumlah hari dari teks estimasi layanan.
     * Rentang seperti "4 - 5 Hari Kerja" memakai batas atas (5 hari).
     */
    public function parseHari(?string $teks): int
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return self::DEFAULT_HARI;
        }

        // Layanan berdurasi jam (di bawah 24 jam) tidak boleh dihitung sebagai hari penuh.
        if (stripos($teks, 'jam') !== false && stripos($teks, 'hari') === false) {
            if (preg_match_all('/\d+/', $teks, $matches) && ! empty($matches[0])) {
                $jam = max(array_map('intval', $matches[0]));

                return $jam > 0 ? max(1, (int) ceil($jam / 24)) : self::DEFAULT_HARI;
            }

            return 1;
        }

        if (preg_match_all('/\d+/', $teks, $matches) && ! empty($matches[0])) {
            $angka = array_map('intval', $matches[0]);
            $hari = max($angka);

            return $hari > 0 ? $hari : self::DEFAULT_HARI;
        }

        return self::DEFAULT_HARI;
    }

    public function durasiHari(?Layanan $layanan): int
    {
        return $this->parseHari($layanan?->estimasi_waktu);
    }

    public function labelLayanan(?Layanan $layanan): string
    {
        $teks = trim((string) ($layanan?->estimasi_waktu ?? ''));

        return $teks !== '' ? $teks : self::DEFAULT_LABEL;
    }

    /**
     * @param  iterable<int, object>  $details  Detail pesanan/keranjang dengan relasi layanan
     * @return array{hari: int, label: string, rincian: array<int, array{nama: string, durasi: string, hari: int}>}
     */
    public function untukDetails(iterable $details): array
    {
        $items = collect($details);

        $rincian = $items->map(function ($detail) {
            $layanan = $detail->layanan ?? null;

            return [
                'nama' => $layanan?->nama_layanan ?? 'Layanan',
                'durasi' => $this->labelLayanan($layanan),
                'hari' => $this->durasiHari($layanan),
            ];
        })->values()->all();

        if (empty($rincian)) {
            return [
                'hari' => self::DEFAULT_HARI,
                'label' => self::DEFAULT_LABEL,
                'rincian' => [],
            ];
        }

        $hari = max(array_column($rincian, 'hari'));

        if (count($rincian) === 1) {
            $label = $rincian[0]['durasi'];
        } else {
            $label = $hari . ' Hari (durasi terlama)';
        }

        return [
            'hari' => $hari,
            'label' => $label,
            'rincian' => $rincian,
        ];
    }

    public function hariUntukDetails(iterable $details, ?string $fallbackLabel = null): int
    {
        $items = collect($details);

        if ($items->isEmpty()) {
            return $this->parseHari($fallbackLabel);
        }

        return $this->untukDetails($items)['hari'];
    }
}
