<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Staff::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('admin12345'),
                'role' => 'admin',
            ]
        );

        Staff::updateOrCreate(
            ['username' => 'dosen'],
            [
                'name' => 'Dosen',
                'password' => bcrypt('dosen12345'),
                'role' => 'dosen',
            ]
        );
    }
}