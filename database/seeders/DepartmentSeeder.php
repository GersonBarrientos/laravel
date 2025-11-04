<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            [
                'name' => 'Desarrollo',
                'code' => 'DEV',
                'description' => 'Departamento de Desarrollo de Software',
                'active' => true
            ],
            [
                'name' => 'Marketing',
                'code' => 'MKT',
                'description' => 'Departamento de Marketing y Publicidad',
                'active' => true
            ],
            [
                'name' => 'Ventas',
                'code' => 'SALES',
                'description' => 'Departamento de Ventas',
                'active' => true
            ],
            [
                'name' => 'Finanzas',
                'code' => 'FIN',
                'description' => 'Departamento de Finanzas y Contabilidad',
                'active' => true
            ],
            [
                'name' => 'Recursos Humanos',
                'code' => 'HR',
                'description' => 'Departamento de Recursos Humanos',
                'active' => true
            ],
            [
                'name' => 'Operaciones',
                'code' => 'OPS',
                'description' => 'Departamento de Operaciones',
                'active' => true
            ]
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
