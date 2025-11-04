@extends('layouts.app')

@section('title', 'Departamentos')

@section('content')
<div class="container">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="page-title">Gestión de Departamentos</h1>
            <p class="page-subtitle">Administra los departamentos de la organización</p>
        </div>
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Departamento
        </a>
    </div>

    <!-- Mensajes de sesión -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Grilla de tarjetas -->
    <div class="row g-4">
        @forelse ($departments as $department)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <!-- Título + menú -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">{{ $department->name }}</h5>
                                <span class="badge bg-primary">{{ $department->code }}</span>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('departments.edit', $department) }}">
                                            <i class="bi bi-pencil me-2"></i>Editar
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('departments.destroy', $department) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar este departamento?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-trash me-2"></i>Eliminar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Descripción -->
                        @if(!empty($department->description))
                            <p class="card-text text-muted mb-3">{{ $department->description }}</p>
                        @else
                            <p class="card-text text-muted mb-3">Sin descripción</p>
                        @endif

                        <!-- Métricas -->
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <i class="bi bi-people me-2 text-primary"></i>
                                <span class="fw-semibold">{{ $department->employees_count ?? $department->employees_count ?? 0 }}</span>
                                <span class="text-muted small">empleados</span>
                            </div>

                            <span class="badge {{ $department->active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $department->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-footer text-muted small">
                        Creado: {{ optional($department->created_at)->format('Y-m-d') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-building fs-1 text-muted d-block mb-3"></i>
                        <p class="text-muted mb-3">No hay departamentos registrados</p>
                        <a href="{{ route('departments.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>Crear Primer Departamento
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if(method_exists($departments, 'links'))
        <div class="mt-4">
            {{ $departments->links() }}
        </div>
    @endif
</div>
@endsection

