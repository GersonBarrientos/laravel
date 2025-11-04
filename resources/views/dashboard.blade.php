@extends('layouts.app')

@section('title', 'Dashboard - Gestión de Administración')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Bienvenido, {{ Auth::user()->name }}</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalEmployees }}</div>
            <div class="stat-label">Total de Personal</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon success">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
            <div class="stat-value">{{ $presentToday }}</div>
            <div class="stat-label">Presentes Hoy</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon warning">
                    <i class="bi bi-calendar-x"></i>
                </div>
            </div>
            <div class="stat-value">{{ $absencesToday }}</div>
            <div class="stat-label">Ausencias</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon info">
                    <i class="bi bi-person-plus"></i>
                </div>
            </div>
            <div class="stat-value">{{ $newEmployeesThisMonth }}</div>
            <div class="stat-label">Nuevos Este Mes</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history me-2"></i>Personal Reciente
                    </h5>
                    <a href="{{ route('employees.index') }}" class="btn btn-primary btn-sm">
                        Ver Todos <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Empleado</th>
                                <th>Departamento</th>
                                <th>Puesto</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentEmployees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&background=random" 
                                             class="avatar me-2" alt="{{ $employee->full_name }}">
                                        <div>
                                            <div class="fw-semibold">{{ $employee->full_name }}</div>
                                            <small class="text-muted">{{ $employee->employee_code }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $employee->department->name ?? 'N/A' }}</td>
                                <td>{{ $employee->position }}</td>
                                <td>
                                    @php
                                        $statusMap = [
                                            'active' => ['class' => 'success', 'text' => 'Activo'],
                                            'inactive' => ['class' => 'secondary', 'text' => 'Inactivo'],
                                            'vacation' => ['class' => 'warning', 'text' => 'Vacaciones'],
                                            'leave' => ['class' => 'info', 'text' => 'Permiso']
                                        ];
                                        $status = $statusMap[$employee->status] ?? ['class' => 'secondary', 'text' => 'Desconocido'];
                                    @endphp
                                    <span class="badge bg-{{ $status['class'] }}">{{ $status['text'] }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No hay empleados registrados</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-pie-chart me-2"></i>Por Departamento
                </h5>
                @forelse($departmentDistribution as $dept)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-medium">{{ $dept['name'] }}</span>
                        <span class="text-muted">{{ $dept['count'] }} ({{ $dept['percentage'] }}%)</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar" style="width: {{ $dept['percentage'] }}%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));"></div>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center">No hay datos disponibles</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-lightning me-2"></i>Acciones Rápidas
                </h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus me-2"></i>Nuevo Empleado
                    </a>
                    <a href="{{ route('departments.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-building me-2"></i>Nuevo Departamento
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
