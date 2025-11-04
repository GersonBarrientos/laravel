@extends('layouts.app')

@section('title', 'Personal')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Gestión de Personal</h1>
            <p class="page-subtitle">Administra a todos los empleados de la organización</p>
        </div>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>Nuevo Empleado
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">

        {{-- Filtro de búsqueda --}}
        <form method="GET" action="{{ route('employees.index') }}" class="mb-4">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Buscar por nombre o código..."
                    value="{{ request('search') }}"
                >
                <button type="submit" class="btn btn-primary">Buscar</button>
                @if(request('search'))
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>

        {{-- Mensajes de éxito (opcional) --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Tabla de empleados --}}
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Departamento</th>
                        <th>Puesto</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                        <tr>
                            <td>
                                <span class="badge bg-secondary">{{ $employee->employee_code }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img
                                        src="https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&background=random"
                                        class="rounded-circle me-2"
                                        alt="{{ $employee->full_name }}"
                                        style="width: 32px; height: 32px;"
                                    >
                                    <span class="fw-semibold">{{ $employee->full_name }}</span>
                                </div>
                            </td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->department->name ?? 'N/A' }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>
                                @php
                                    $statusMap = [
                                        'active'    => ['class' => 'success',   'text' => 'Activo'],
                                        'inactive'  => ['class' => 'secondary', 'text' => 'Inactivo'],
                                        'vacation'  => ['class' => 'warning',   'text' => 'Vacaciones'],
                                        'leave'     => ['class' => 'info',      'text' => 'Permiso'],
                                    ];
                                    $status = $statusMap[$employee->status] ?? ['class' => 'secondary', 'text' => 'Desconocido'];
                                @endphp
                                <span class="badge bg-{{ $status['class'] }}">{{ $status['text'] }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group" role="group" aria-label="Acciones">
                                    <a
                                        href="{{ route('employees.show', $employee) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Ver"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('employees.edit', $employee) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="Editar"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        id="delete-form-{{ $employee->id }}"
                                        action="{{ route('employees.destroy', $employee) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Eliminar este empleado?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay empleados para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación (fuera de la tabla y de cualquier form) --}}
        <div class="mt-4">
            {{ $employees->links() }}
        </div>

    </div>{{-- .card-body --}}
</div>{{-- .card --}}
@endsection
