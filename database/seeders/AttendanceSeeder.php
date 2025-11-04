<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        $employees = [1, 2, 4, 5, 6, 7, 8];
        $today = Carbon::today();

        foreach ($employees as $employeeId) {
            Attendance::create([
                'employee_id' => $employeeId,
                'date' => $today,
                'check_in' => '08:00:00',
                'check_out' => '17:00:00',
                'status' => 'present',
                'notes' => null
            ]);
        }

        Attendance::create([
            'employee_id' => 3,
            'date' => $today,
            'check_in' => null,
            'check_out' => null,
            'status' => 'absent',
            'notes' => 'Vacaciones programadas'
        ]);
    }
}
