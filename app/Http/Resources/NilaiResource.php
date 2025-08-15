<?php

namespace App\Http\Resources;

use Illuminate\Http\Request; // Import ini
use Illuminate\Http\Resources\Json\JsonResource;
// use Carbon\Carbon; // Tidak wajib diimpor jika hanya memanggil toDateTimeString() pada objek Carbon/DateTime

class NilaiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request): array // Tambahkan type hint Request dan return type
    {
        return [
            'id' => $this->id,
            'santri_id' => $this->santri_id,
            'santri' => new SantriResource($this->whenLoaded('santri')), // Ini sudah benar jika SantriResource Anda ada
            'mata_pelajaran_id' => $this->mata_pelajaran_id,
            'mata_pelajaran' => $this->whenLoaded('mataPelajaran', function () {
                return [
                    'id' => $this->mataPelajaran->id,
                    'nama_mapel' => $this->mataPelajaran->nama_mapel,
                    // Tambahkan kolom lain dari MataPelajaran jika diperlukan, misal:
                    // 'deskripsi' => $this->mataPelajaran->deskripsi,
                ];
            }),
            'nilai_hafalan' => $this->nilai_hafalan,
            'nilai_pembacaan' => $this->nilai_pembacaan,
            'nilai_pemahaman' => $this->nilai_pemahaman,
            'catatan_ustadz' => $this->catatan_ustadz,
            'tahun_ajaran' => $this->tahun_ajaran,
            'semester' => $this->semester,
            'ustadz_pencatat_id' => $this->ustadz_pencatat_id,
            'ustadz_pencatat' => $this->whenLoaded('ustadzPencatat', function () {
                // **Penting: Gunakan UstadzResource jika Anda memilikinya untuk konsistensi.**
                // Contoh jika UstadzResource ada:
                // return new UstadzResource($this->ustadzPencatat);

                // Jika tidak ada UstadzResource, pastikan nama kolom 'nama' sudah benar.
                // Menggunakan null coalescing operator (??) untuk fallback jika kolom tidak ada/null
                return [
                    'id' => $this->ustadzPencatat->id,
                    'nama' => $this->ustadzPencatat->nama ?? $this->ustadzPencatat->nama_lengkap ?? null, 
                    // Asumsi nama ustadz ada di kolom 'nama' atau 'nama_lengkap'
                    // Tambahkan kolom lain dari Ustadz jika diperlukan, misal:
                    // 'nip' => $this->ustadzPencatat->nip,
                ];
            }),
            // Penanganan null untuk created_at dan updated_at
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
        ];
    }
}
