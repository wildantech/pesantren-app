<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\JadwalPelajaranResource; // Pastikan ini ada

class KehadiranResource extends JsonResource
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
            'jadwal_pelajaran_id' => $this->jadwal_pelajaran_id,
            'tanggal' => $this->tanggal,
            'status_kehadiran' => $this->status_kehadiran,
            'keterangan' => $this->keterangan,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            // Relasi
            'jadwal_pelajaran' => new JadwalPelajaranResource($this->whenLoaded('jadwalPelajaran')),
        ];
    }
}