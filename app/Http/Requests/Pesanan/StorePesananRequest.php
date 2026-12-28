<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request untuk Validasi Formulir Pemesanan Wrapping (Online Checkout).
 *
 * Mengamankan input data customer sebelum pembuatan Pesanan dan FormPesanan.
 */
class StorePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_pemesan'        => ['required', 'string', 'max:100'],
            'alamat_pengiriman'   => ['required', 'string'],
            'no_hp'               => ['required', 'string', 'max:20', 'regex:/^628[1-9][0-9]{7,10}$/'],
            'model_kendaraan'     => ['required', 'string', 'max:100'],
            'warna_kendaraan'     => ['required', 'string', 'max:100'],
            'tahun_produksi'      => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'lokasi_pengerjaan'   => ['required', 'string', 'in:toko'],
            'jadwal_pengerjaan'   => ['required', 'date', 'after_or_equal:today'],
            'keterangan_tambahan' => ['nullable', 'string', 'max:500'],
            'selected_ids'        => ['nullable', 'array'],
            'selected_ids.*'      => ['integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_pemesan.required'      => 'Nama pemesan wajib diisi.',
            'alamat_pengiriman.required' => 'Alamat pengiriman/pemesan wajib diisi.',
            'no_hp.required'             => 'Nomor handphone/WhatsApp wajib diisi.',
            'no_hp.regex'                => 'Nomor WhatsApp harus diawali 628 dan hanya berisi angka, contoh: 6281234567890.',
            'model_kendaraan.required'   => 'Model kendaraan wajib diisi.',
            'warna_kendaraan.required'   => 'Warna kendaraan wajib diisi.',
            'tahun_produksi.required'    => 'Tahun produksi wajib diisi.',
            'tahun_produksi.integer'     => 'Tahun produksi harus berupa angka antara 1900 dan ' . (date('Y') + 1) . '.',
            'tahun_produksi.min'         => 'Tahun produksi harus berupa angka antara 1900 dan ' . (date('Y') + 1) . '.',
            'tahun_produksi.max'         => 'Tahun produksi harus berupa angka antara 1900 dan ' . (date('Y') + 1) . '.',
            'lokasi_pengerjaan.required' => 'Lokasi pengerjaan wajib dipilih.',
            'jadwal_pengerjaan.required' => 'Jadwal pengerjaan wajib dipilih.',
            'jadwal_pengerjaan.after_or_equal' => 'Jadwal pengerjaan tidak boleh tanggal masa lalu.',
        ];
    }
}
