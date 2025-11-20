@extends('layouts.app')

@section('title', 'Ver Usuario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @if($usuario)
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-user"></i> Detalles del Usuario
                    </h4>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">ID</h6>
                            <p class="h5">{{ $usuario['id'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Nombre Completo</h6>
                            <p class="h5">{{ $usuario['nombre'] }} {{ $usuario['apellido'] }}</p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Fecha de Nacimiento</h6>
                            <p class="h5">
                                <i class="fas fa-calendar"></i>
                                {{ date('d/m/Y', strtotime($usuario['fechaNacimiento'])) }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Edad</h6>
                            <p class="h5">
                                <i class="fas fa-birthday-cake"></i>
                                {{ \Carbon\Carbon::parse($usuario['fechaNacimiento'])->age }} años
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <a href="{{ route('usuarios.edit', $usuario['id']) }}" class="btn btn-warning me-md-2">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form action="{{ route('usuarios.destroy', $usuario['id']) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h4>Usuario no encontrado</h4>
                    <p class="text-muted">El usuario que buscas no existe o no está disponible.</p>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Volver a la lista
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection