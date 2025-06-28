<?php

namespace Database\Seeders;


use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class); // Tambahkan baris ini

        // Anda juga bisa membuat user admin pertama di sini
        User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@pesantren.com',
            'password' => bcrypt('password'), // Ganti dengan password yang kuat
            'role_id' => Role::where('name', 'Admin')->first()->id,
            'related_entity_id' => null, // Admin tidak terkait langsung dengan santri/ustadz/wali
            'related_entity_type' => null,
        ]);

        // Jika Anda ingin membuat user Ustadz atau Wali secara default
        // User::factory()->create([
        //     'name' => 'Ustadz Contoh',
        //     'email' => 'ustadz@pesantren.com',
        //     'password' => bcrypt('password'),
        //     'role_id' => Role::where('name', 'Ustadz')->first()->id,
        //     'related_entity_id' => null, // Akan diisi nanti jika sudah ada data Ustadz
        //     'related_entity_type' => null,
        // ]);
    }
}