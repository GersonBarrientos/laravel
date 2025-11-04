@extends('layouts.app')

@section('title', 'Editar Departamento')

@section('content')
<div class="page-header">
    <h1 class="page-title">Editar Departamento</h1>
    <p class="page-subtitle">Actualiza la información del departamento</p>
</div>

<div class="row">
    <div class	<div class="mb-3">
                    <label class="form-label">Nombre del Departamento <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $department->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Código <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="code" 
                           class="form-control @error('code') is-invalid @enderror" 
                           value="{{ old('code', $department->code) }}" 
                           required>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" 
                              class="form-control @error('description') is-invalid @enderror" 
                              rows="3">{{ old('description', $department->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" 
                               name="active" 
                               class="form-check-input" 
                               id="active" 
                               value="1" 
                               {{ old('active', $department->active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="active">
                            Departamento Activo
                        </label>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>Actualizar Departamento
                    </button>
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg me-2"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
