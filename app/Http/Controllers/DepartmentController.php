<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments,code',
            'description' => 'nullable|string'
        ]);

        $validated['active'] = true;

        Department::create($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Departamento creado exitosamente');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'active' => 'boolean'
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Departamento actualizado exitosamente');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return redirect()->route('departments.index')
                ->with('error', 'No se puede eliminar un departamento con empleados asignados');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Departamento eliminado exitosamente');
    }
}
