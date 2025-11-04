@extends('layouts.app')

@section('title', 'Detalles del Empleado')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Detalles del Empleado</h1>
            <p class="page-subtitle">Información completa del empleado</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-2"></i>Editar
            </a>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&size=150&background=random" 
                     class="rounded-circle mb-3" 
                     alt="{{ $employee->full_name }}">
                <h4 class="mb-1">{{ $employee->full_name }}</h4>
                <p class="text-muted mb-3">{{ $employee->position }}</p>
                
                @php
                    $statusMap = [
                        'active' => ['class' => 'success', 'text' => 'Activo'],
                        'inactive' => ['class' => 'secondary', 'text' => 'Inactivo'],
                        'vacation' => ['class' => 'warning', 'text' => 'Vacaciones'],
                        'leave' => ['class' => 'info', 'text' => 'Permiso']
                    ];
                    $status = $statusMap[$employee->status] ?? ['class' => 'secondary', 'text' => 'Desconocido'];
                @endphp
                <span class="badge bg-{{ $status['class'] }} mb-3">{{ $status['text'] }}</span>

                <div class="d-grid gap-2 mt-4">
                    <a href="mailto:{{ $employee->email }}" class="btn btn-outline-primary">
                        <i class="bi bi-envelope me-2"></i>Enviar Email
                    </a>
                    @if($employee->phone)
                    <a href="tel:{{ $employee->phone }}" class="btn btn-outline-secondary">
                        <i class="bi bi-telephone me-2"></i>Llamar
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-person-badge me-2"></i>Información Personal
                </h5>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Código de Empleado</label>
                        <p class="fw-semibold mb-0">{{ $employee->employee_code }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Email</label>
                        <p class="fw-semibold mb-0">{{ $employee->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Teléfono</label>
                        <p class="fw-semibold mb-0">{{ $employee->phone ?? 'No registrado' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Departamento</label>
                        <p class="fw-semibold mb-0">{{ $employee->department->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Puesto</label>
                        <p class="fw-semibold mb-0">{{ $employee->position }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Fecha de Contratación</label>
                        <p class="fw-semibold mb-0">{{ $employee->hire_date->format('d/m/Y') }}</p>
                    </div>
                    @if($employee->salary)
                    <div class="col-md-6">
                        <label class="text-muted small">Salario</label>
                        <p class="fw-semibold mb-0">${{ number_format($employee->salary, 2) }}</p>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <label class="text-muted small">Antigüedad</label>
                        <p class="fw-semibold mb-0">{{ $employee->hire_date->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-clock-history me-2"></i>Historial de Asistencias Recientes
                </h5>
                
                @if($employee->attendances->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Entrada</th>
                                    <th>Salida</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employee->attendances->take(5) as $attendance)
                                <tr>
                                    <td>{{ $attendance->date->format('d/m/Y') }}</td>
                                    <td>{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}</td>
                                    <td>{{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}</td>
                                    <td>
                                        @php
                                            $attStatusMap = [
                                                'present' => ['class' => 'success', 'text' => 'Presente'],
                                                'absent' => ['class' => 'danger', 'text' => 'Ausente'],
                                                'late' => ['class' => 'warning', 'text' => 'Tarde'],
                                                'half_day' => ['class' => 'info', 'text' => 'Medio Día']
                                            ];
                                            $attStatus = $attStatusMap[$attendance->status] ?? ['class' => 'secondary', 'text' => 'Desconocido'];
                                        @endphp
                                        <span class="badge bg-{{ $attStatus['class'] }}">{{ $attStatus['text'] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No hay registros de asistencia</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
