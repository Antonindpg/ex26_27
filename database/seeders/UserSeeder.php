<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;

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
                $newUser = User::create([
                    'first_name' => $usuari['first_name'],
                    'last_name'  => $usuari['last_name'],
                    'dni'        => $usuari['dni'],
                    'email'      => $usuari['email'],
                    'email_verified_at' => now(),
                    'phone'      => $usuari['phone'],
                    'password'   => Hash::make($usuari['password']),
                ]);
                foreach ($usuari['incidents'] as $incident) {
                    $category = Category::create([
                        //L'id del darrer usuari creat és $user->id, ja que estem dins del bucle de creació d'usuaris
                        'user_id' => $newUser->id,
                        'name' => $incident['category'],
                    ]);

                    //Afegim a la M:N entre usuaris i categories amb les dades de la taula pivot
                    $newUser->Categories()->attach($category->id, [
                        'description' => $incident['description'],
                        'priority' => $incident['priority'],
                    ]);
                }
            }
        } catch (\Exception $e) {
            echo "Error al crear usuaris: " . $e->getMessage();
        }
    }
}
