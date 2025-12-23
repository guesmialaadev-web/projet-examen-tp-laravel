<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Réinitialiser l'utilisateur admin principal
        User::where('email', 'alaa@gmail.com')->delete();

        User::create([
            'name' => 'Admin Alaa',
            'email' => 'alaa@gmail.com',
            'password' => Hash::make('alaa123'),
            'is_admin' => true,
        ]);

        // Seeders pour AlaaShop
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
