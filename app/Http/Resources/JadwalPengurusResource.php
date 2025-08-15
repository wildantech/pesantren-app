<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalPengurusResource extends JsonResource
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
            'kepengurusan_id' => $this->kepengurusan_id,
            // Pastikan 'hari' disertakan dari model JadwalPengurus
            'hari' => $this->hari, 
           
            'waktu' => $this->waktu,
            'jenis_jadwal' => $this->jenis_jadwal,
            'deskripsi' => $this->deskripsi,
            'lokasi' => $this->lokasi,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Muat relasi jika sudah dimuat di controller
            'kepengurusan' => new KepengurusanResource($this->whenLoaded('kepengurusan')),
            // Jika Anda memiliki resource untuk Santri dan Ustadz, gunakan di sini
            // 'santriAnggota' => SantriResource::collection($this->whenLoaded('santriAnggota')),
            // 'ustadzAnggota' => UstadzResource::collection($this->whenLoaded('ustadzAnggota')),
            
            // Contoh untuk mengakses nama santri dari relasi kepengurusan
            'santri_bertugas' => $this->whenLoaded('kepengurusan', function () {
                return $this->kepengurusan->santri->nama_lengkap ?? null;
            }),
        ];
    }
}
