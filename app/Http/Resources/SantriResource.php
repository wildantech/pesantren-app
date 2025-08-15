<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage; // Tambahkan ini jika menggunakan Storage::url() di resource

class SantriResource extends JsonResource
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
            'nama_lengkap' => $this->nama_lengkap,
            'nama_panggilan' => $this->nama_panggilan,
            'nis' => $this->nisn,
            'tanggal_lahir' => $this->tanggal_lahir,
            'tempat_lahir' => $this->tempat_lahir,
            'jenis_kelamin' => $this->jenis_kelamin,
            'alamat' => $this->alamat,
            'no_telepon' => $this->no_hp_santri,
            'status_aktif' => (bool) $this->status_aktif, // Cast to boolean
            'angkatan_masuk' => $this->angkatan_masuk,
            'kelas_id' => $this->kelas_id,
            // Jika relasi 'kelas' dimuat, tampilkan resource-nya
            'kelas' => $this->whenLoaded('kelas', function () {
                return new KelasResource($this->kelas); // Pastikan KelasResource ada
            }),
            // Menggunakan asset() atau Storage::url() untuk URL foto
            'foto_profil' => $this->foto ? Storage::url($this->foto) : null,
            'user_id' => $this->user_id,
            // Tambahkan relasi lain jika diperlukan di SantriResource utama
            'kehadiran' => $this->whenLoaded('kehadiran', function () {
                return AbsensiSantriResource::collection($this->kehadiran);
            }),
            'pembayarans' => $this->whenLoaded('pembayarans', function () {
                // Asumsi ada PembayaranResource
                // return PembayaranResource::collection($this->pembayarans);
                return $this->pembayarans; // Atau kembalikan data mentah jika belum ada resource
            }),
            'pelanggarans' => $this->whenLoaded('pelanggarans', function () {
                return PelanggaranResource::collection($this->pelanggarans);
            }),
            'perizinans' => $this->whenLoaded('perizinans', function () {
                return PerizinanResource::collection($this->perizinans);
            }),
            'hafalan_santri' => $this->whenLoaded('hafalanSantri', function () {
                return HafalanSantriResource::collection($this->hafalanSantri);
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
