<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KepengurusanResource extends JsonResource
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
            'divisi' => $this->divisi,
            'tanggal_mulai_kepengurusan' => $this->tanggal_mulai ? $this->tanggal_mulai->format('Y-m-d') : null,
            'tanggal_selesai_kepengurusan' => $this->tanggal_selesai ? $this->tanggal_selesai->format('Y-m-d') : null,
            'jabatan' => $this->jabatan,
            'masa_jabatan_mulai' => $this->masa_jabatan_mulai ? $this->masa_jabatan_mulai->format('Y-m-d') : null,
            'masa_jabatan_selesai' => $this->masa_jabatan_selesai ? $this->masa_jabatan_selesai->format('Y-m-d') : null,
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
            // Anda bisa menambahkan relasi ke Santri jika ingin menampilkan detail santri yang bersangkutan
            'santri' => new SantriResource($this->whenLoaded('santri')), // Asumsi ada relasi di model Kepengurusan
        ];
    }
}
