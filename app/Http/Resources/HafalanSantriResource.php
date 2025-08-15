<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage; 

class HafalanSantriResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request): array
    {
        // Pastikan relasi jenisHafalanMaster dimuat kanggo ngakses total_halaman_ayat_bait
        $totalTarget = $this->whenLoaded('jenisHafalanMaster', function () {
            // Ngakses total_halaman_ayat_bait saka model MataPelajaran
            return $this->jenisHafalanMaster->total_halaman_ayat_bait ?? 0;
        });

        // Ngetung persentase progres
        $progressPercentage = 0;
        if ($totalTarget > 0) {
            $progressPercentage = round(($this->progress_point / $totalTarget) * 100, 2);
        }

        return [
            'id' => $this->id,
            'santri_id' => $this->santri_id,
            'santri' => new SantriResource($this->whenLoaded('santri')),
            'jenis_hafalan_master_id' => $this->jenis_hafalan_master_id,
            'jenis_hafalan_master' => $this->whenLoaded('jenisHafalanMaster', function () {
                return [
                    'id' => $this->jenisHafalanMaster->id,
                    // PERBAIKAN: Ngakses 'nama_mapel' amarga relasi menyang MataPelajaran
                    'nama_jenis' => $this->jenisHafalanMaster->nama_mapel, 
                    'total_halaman_ayat_bait' => $this->jenisHafalanMaster->total_halaman_ayat_bait ?? 0,
                ];
            }),
            'progress_point' => $this->progress_point,
            'total_target' => $totalTarget, 
            'progress_percentage' => $progressPercentage, 
            'last_updated_by_ustadz_id' => $this->last_updated_by_ustadz_id,
            'ustadz_pencatat' => $this->whenLoaded('ustadzPencatat', function () {
                return [
                    'id' => $this->ustadzPencatat->id,
                    'nama' => $this->ustadzPencatat->nama_lengkap ?? $this->ustadzPencatat->nama,
                ];
            }),
            'tanggal_setoran' => $this->tanggal_setoran ?
                                 (is_object($this->tanggal_setoran) ? $this->tanggal_setoran->format('Y-m-d') : $this->tanggal_setoran)
                                 : null,
            'last_updated_by_user_id' => $this->last_updated_by_user_id,
            'user_pencatat' => $this->whenLoaded('userPencatat', function () {
                return [
                    'id' => $this->userPencatat->id,
                    'name' => $this->userPencatat->name,
                ];
            }),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
