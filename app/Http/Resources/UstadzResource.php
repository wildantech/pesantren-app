<?php

    namespace App\Http\Resources;

    use Illuminate\Http\Resources\Json\JsonResource;

    class UstadzResource extends JsonResource
    {
        /**
         * Transform the resource into an array.
         *
         * @param  \Illuminate\Http\Request  $request
         * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
         */
        public function toArray($request)
        {
            // Anda bisa menyesuaikan atribut yang ingin Anda tampilkan dari model Ustadz di sini.
            // Contoh:
            return [
                'id' => $this->id,
                'user_id' => $this->user_id, // Jika ada relasi ke user
                'nama' => $this->nama_lengkap,
                'jenis_kelamin' => $this->jenis_kelamin,
                'tanggal_lahir' => $this->tanggal_lahir,
                'alamat' => $this->alamat,
                'nomor_telepon' => $this->no_hp,
                'spesialisasi_ilmu' => $this->spesialisasi,
                'status' => $this->status_aktif,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
                // Anda juga bisa menyertakan relasi jika diperlukan, contoh:
                // 'user' => new UserResource($this->whenLoaded('user')),
            ];

            // Atau, jika Anda ingin menampilkan semua atribut dari model Ustadz tanpa filter:
            // return parent::toArray($request);
        }
    }
    