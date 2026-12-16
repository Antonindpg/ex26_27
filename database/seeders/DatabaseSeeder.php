<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Activar la protecció d'assignació massiva $fillable[] i $guarded[]
        Model::reguard();

        try {
            //Seeders
            $this->call([
                RoleSeeder::class,
                UserSeeder::class,
            ]);

            //Factories
            User::factory(100)->create();
        } catch (\Exception $e) {
            $this->command->error("Error durant l'execució dels seeders: " . $e->getMessage());
        }
    }
}
