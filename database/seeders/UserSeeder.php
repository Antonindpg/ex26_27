<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Obté l'id del rol d'administrador
        $adminRole = Role::where('name', 'admin')->value('id');

        // Usuari d'inici
        $user = User::create([
            'first_name'      => 'admin',
            'last_name'  => 'admin',
            'dni'       => '00000000A',
            'email'     => 'admin@footbaallIB.com',
            'email_verified_at' => now(),
            'phone'     => '971123456',
            'password'  => Hash::make('12345678'),
            'role_id'   => $adminRole,
        ]);

        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "ex2627.json");
        $usuaris = json_decode($jsonData, true);
        try {
            foreach ($usuaris['usuaris']['usuari'] as $usuari) {
                User::create([
                    'first_name' => $usuari['first_name'],
                    'last_name'  => $usuari['last_name'],
                    'dni'        => $usuari['dni'],
                    'email'      => $usuari['email'],
                    'email_verified_at' => now(),
                    'phone'      => $usuari['phone'],
                    'password'   => Hash::make($usuari['password']),
                ]);
            }
        } catch (\Exception $e) {
            echo "Error al crear usuaris: " . $e->getMessage();
        }
    }
}
