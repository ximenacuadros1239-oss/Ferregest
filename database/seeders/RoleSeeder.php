<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'nombre' => 'Administrador',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Vendedor',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Cliente',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
