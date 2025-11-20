@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-user-plus"></i> Crear Nuevo Usuario
                </h4>
            </div>
            
            <div class="card-body">
                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-user"></i> Nombre *
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre') }}" 
                               required 
                               maxlength="100"
                               placeholder="Ingresa el nombre">
                        @error('nombre')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="apellido" class="form-label">
                            <i class="fas fa-user"></i> Apellido *
                        </label>
                        <input type="text" 
                               class="form-control @error('apellido') is-invalid @enderror" 
                               id="apellido" 
                               name="apellido" 
                               value="{{ old('apellido') }}" 
                               required 
                               maxlength="100"
                               placeholder="Ingresa el apellido">
                        @error('apellido')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="fechaNacimiento" class="form-label">
                            <i class="fas fa-calendar"></i> Fecha de Nacimiento *
                        </label>
                        <input type="date" 
                               class="form-control @error('fechaNacimiento') is-invalid @enderror" 
                               id="fechaNacimiento" 
                               name="fechaNacimiento" 
                               value="{{ old('fechaNacimiento') }}" 
                               required
                               max="{{ date('Y-m-d') }}">
                        @error('fechaNacimiento')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Los campos marcados con (*) son obligatorios.
                        </small>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection