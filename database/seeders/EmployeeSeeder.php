<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $employees = [
            [
                'employee_code' => 'EMP-001',
                'first_name' => 'Ana',
                'last_name' => 'Martínez',
                'email' => 'ana.martinez@empresa.com',
                'phone' => '7777-1234',
                'department_id' => 1,
                'position' => 'Developer Senior',
                'hire_date' => Carbon::now()->subMonths(6),
                'status' => 'active',
                'salary' => 1500.00
            ],
            [
                'employee_code' => 'EMP-002',
                'first_name' => 'Carlos',
                'last_name' => 'López',
                'email' => 'carlos.lopez@empresa.com',
                'phone' => '7777-5678',
                'department_id' => 2,
                'position' => 'Marketing Manager',
                'hire_date' => Carbon::now()->subMonths(3),
                'status' => 'active',
                'salary' => 1400.00
            ],
            [
                'employee_code' => 'EMP-003',
                'first_name' => 'María',
                'last_name' => 'García',
                'email' => 'maria.garcia@empresa.com',
                'phone' => '7777-9012',
                'department_id' => 3,
                'position' => 'Sales Representative',
                'hire_date' => Carbon::now()->subMonths(2),
                'status' => 'vacation',
                'salary' => 1200.00
            ],
            [
                'employee_code' => 'EMP-004',
                'first_name' => 'Juan',
                'last_name' => 'Pérez',
                'email' => 'juan.perez@empresa.com',
                'phone' => '7777-3456',
                'department_id' => 4,
                'position' => 'Contador',
                'hire_date' => Carbon::now()->subMonths(8),
                'status' => 'active',
                'salary' => 1300.00
            ],
            [
                'employee_code' => 'EMP-005',
                'first_name' => 'Laura',
                'last_name' => 'Rodríguez',
                'email' => 'laura.rodriguez@empresa.com',
                'phone' => '7777-7890',
                'department_id' => 5,
                'position' => 'HR Specialist',
                'hire_date' => Carbon::now()->subMonths(4),
                'status' => 'active',
                'salary' => 1250.00
            ],
            [
                'employee_code' => 'EMP-006',
                'first_name' => 'Pedro',
                'last_name' => 'Ramírez',
                'email' => 'pedro.ramirez@empresa.com',
                'phone' => '7777-2345',
                'department_id' => 1,
                'position' => 'Developer Junior',
                'hire_date' => Carbon::now()->subMonth(),
                'status' => 'active',
                'salary' => 1000.00
            ],
            [
                'employee_code' => 'EMP-007',
                'first_name' => 'Sofia',
                'last_name' => 'Hernández',
                'email' => 'sofia.hernandez@empresa.com',
                'phone' => '7777-6789',
                'department_id' => 2,
                'position' => 'Marketing Analyst',
                'hire_date' => Carbon::now()->subWeeks(2),
                'status' => 'active',
                'salary' => 1100.00
            ],
            [
                'employee_code' => 'EMP-008',
                'first_name' => 'Diego',
                'last_name' => 'Morales',
                'email' => 'diego.morales@empresa.com',
                'phone' => '7777-0123',
                'department_id' => 6,
                'position' => 'Operations Manager',
                'hire_date' => Carbon::now()->subMonths(5),
                'status' => 'active',
                'salary' => 1450.00
            ]
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
