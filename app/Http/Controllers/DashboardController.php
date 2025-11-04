<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        
        $newEmployeesThisMonth = Employee::whereMonth('hire_date', Carbon::now()->month)
            ->whereYear('hire_date', Carbon::now()->year)
            ->count();
        
        $today = Carbon::today();
        
        $presentToday = Attendance::where('date', $today)
            ->where('status', 'present')
            ->count();
        
        $absencesToday = Attendance::where('date', $today)
            ->where('status', 'absent')
            ->count();

        $recentEmployees = Employee::with('department')
            ->latest()
            ->take(5)
            ->get();

        $departments = Department::withCount('employees')->get();
        
        $departmentDistribution = [];
        
        foreach ($departments as $dept) {
            $percentage = 0;
            if ($totalEmployees > 0) {
                $percentage = round(($dept->employees_count / $totalEmployees) * 100);
            }
            
            $departmentDistribution[] = [
                'name' => $dept->name,
                'count' => $dept->employees_count,
                'percentage' => $percentage
            ];
        }

        return view('dashboard', [
            'totalEmployees' => $totalEmployees,
            'newEmployeesThisMonth' => $newEmployeesThisMonth,
            'presentToday' => $presentToday,
            'absencesToday' => $absencesToday,
            'recentEmployees' => $recentEmployees,
            'departmentDistribution' => $departmentDistribution
        ]);
    }
}
