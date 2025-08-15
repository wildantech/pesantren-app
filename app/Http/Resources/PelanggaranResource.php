<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PelanggaranResource extends JsonResource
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
            'santri' => new SantriResource($this->whenLoaded('santri')), // Relasi ke santri pelaku
            'jenis_pelanggaran' => $this->jenis_pelanggaran,
            'deskripsi_pelanggaran' => $this->deskripsi_pelanggaran, // Menggunakan nama kolom DB
            'poin_pelanggaran' => $this->poin_pelanggaran,         // Menggunakan nama kolom DB
            'tanggal_pelanggaran' => $this->tanggal_pelanggaran->format('Y-m-d'), // Format tanggal
            'santri_pencatat_id' => $this->santri_pencatat_id,
            'santri_pencatat' => new SantriResource($this->whenLoaded('santriPencatat')), // Relasi ke santri pencatat
            'tindakan_disipliner' => $this->tindakan_disipliner,   // Menggunakan nama kolom DB
            'created_at' => $this->created_at->toDateTimeString(), // Format tanggal
            'updated_at' => $this->updated_at->toDateTimeString(), // Format tanggal
        ];
    }
}
