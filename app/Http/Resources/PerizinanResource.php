<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class PerizinanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'santri_id' => $this->santri_id,
            'santri' => new SantriResource($this->whenLoaded('santri')), 
            'jenis_izin' => $this->jenis_izin,
            'tanggal_pengajuan' => $this->tanggal_pengajuan ? Carbon::parse($this->tanggal_pengajuan)->toDateTimeString() : null,
            'tanggal_mulai_izin' => $this->tanggal_mulai_izin ? Carbon::parse($this->tanggal_mulai_izin)->toDateTimeString() : null,
            'tanggal_selesai_izin' => $this->tanggal_selesai_izin ? Carbon::parse($this->tanggal_selesai_izin)->toDateTimeString() : null, 
            'alasan_izin' => $this->alasan_izin, 
            'status_persetujuan' => $this->status_persetujuan, // Menggunakan nama kolom ini
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? Carbon::parse($this->updated_at)->toDateTimeString() : null,
            
            // Tambahkan relasi izinMapels sebagai koleksi
            'izin_mapels' => IzinMapelResource::collection($this->whenLoaded('izinMapels')), 
        ];
    }
}
