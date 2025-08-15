<?php
// =====================================================================
// File: App/Http/Resources/UserResource.php
// Deskripsi: Resource untuk mengubah model User menjadi array yang ramah API.
// =====================================================================
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        // Pastikan 'role' selalu dikembalikan sebagai string nama peran
        $roleName = $this->role; // Mengasumsikan kolom 'role' di tabel users adalah string

        // Jika 'role' adalah objek (misal dari relasi Role model), ambil properti 'name'
        if (is_object($this->role) && property_exists($this->role, 'name')) {
            $roleName = $this->role->name;
        } elseif (!is_string($roleName) || empty($roleName)) {
            // Fallback jika 'role' bukan string atau kosong
            $roleName = 'Unknown';
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $roleName, // Mengembalikan string nama peran
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            // Tambahkan atribut lain yang ingin Anda sertakan di sini
        ];
    }
}
