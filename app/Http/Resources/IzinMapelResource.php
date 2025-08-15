<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class IzinMapelResource extends JsonResource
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
            'perizinan_id' => $this->perizinan_id,
            'santri_id' => $this->santri_id,
            'santri' => new SantriResource($this->whenLoaded('santri')),
            'jadwal_pelajaran_id' => $this->jadwal_pelajaran_id,
            'jadwal_pelajaran' => $this->whenLoaded('jadwalPelajaran', function () {
                return [
                    'id' => $this->jadwalPelajaran->id,
                    'hari' => $this->jadwalPelajaran->hari,
                    'waktu_mulai' => $this->jadwalPelajaran->waktu_mulai,
                    'waktu_selesai' => $this->jadwalPelajaran->waktu_selesai,
                    'mata_pelajaran' => $this->whenLoaded('mataPelajaran', function () {
                        return [
                            'id' => $this->jadwalPelajaran->mataPelajaran->id,
                            'nama_pelajaran' => $this->jadwalPelajaran->mataPelajaran->nama_pelajaran, 
                        ];
                    }),
                ];
            }),
            'tanggal_izin' => $this->tanggal ? Carbon::parse($this->tanggal)->toDateString() : null, // Menggunakan 'tanggal'
            'keterangan' => $this->keterangan, // Jika Anda masih punya kolom keterangan di tabel lain atau perlu ini
            'status_izin' => $this->status, // Menggunakan 'status' yang sudah ada
            'catatan_ustadz' => $this->catatan_ustadz,
            'ustadz_penyetuju_id' => $this->ustadz_penyetuju_id,
            'ustadz_penyetuju' => new UstadzResource($this->whenLoaded('ustadzPenyetuju')), 
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? Carbon::parse($this->updated_at)->toDateTimeString() : null,
        ];
    }
}
