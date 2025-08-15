<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PembayaranResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'santri_id' => $this->santri_id,
            'santri' => new SantriResource($this->whenLoaded('santri')), // Memuat relasi santri jika ada
            'jenis_pembayaran' => $this->jenis_pembayaran,
            'jumlah_bayar' => $this->jumlah_bayar,
            'tanggal_bayar' => $this->tanggal_bayar ? $this->tanggal_bayar->format('Y-m-d') : null, // Format tanggal
            'periode' => $this->periode,
            'status_pembayaran' => $this->status_pembayaran,
            'bukti_pembayaran' => $this->bukti_pembayaran ? url(Storage::url($this->bukti_pembayaran)) : null, // URL lengkap untuk gambar
            'metode_pembayaran' => $this->metode_pembayaran,
            'keterangan' => $this->keterangan,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
