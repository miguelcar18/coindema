<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Seed the application's default departments.
     */
    public function run(): void
    {
        $departments = [
            'Almacén',
            'Aseo y limpieza',
            'Carpintería',
            'Electricidad',
            'Herrería',
            'Jardinería',
            'Pintura',
            'Plomería',
            'Refrigeración',
            'Taller mecánico',
        ];

        foreach ($departments as $department) {
            DB::table('departamentos')->insert([
                'nombre' => $department,
                'notas' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
