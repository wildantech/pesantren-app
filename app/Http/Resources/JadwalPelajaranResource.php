<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JadwalPelajaranResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'hari' => $this->hari,
            'waktu_mulai' => $this->jam_mulai,
            'waktu_selesai' => $this->jam_selesai,
            'mata_pelajaran' => $this->whenLoaded('mataPelajaran', function () {
                return [
                    'id' => $this->mataPelajaran->id,
                    'nama_pelajaran' => $this->mataPelajaran->nama_mapel,
                ];
            }),
            'ustadz' => $this->whenLoaded('ustadz', function () {
                return [
                    'id' => $this->ustadz->id,
                    'nama' => $this->ustadz->nama_lengkap,
                ];
            }),
            'kelas' => $this->whenLoaded('kelas', function () {
                return [
                    'id' => $this->kelas->id,
                    'nama_kelas' => $this->kelas->nama_kelas,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
