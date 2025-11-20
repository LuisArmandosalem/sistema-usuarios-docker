@extends('layouts.app')

@section('title', 'Buscar Usuarios')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-search"></i> Buscar Usuarios
                </h4>
            </div>
            
            <div class="card-body">
                <!-- Formulario de búsqueda -->
                <form action="{{ route('usuarios.search') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-8">
                            <input type="text" 
                                   name="q" 
                                   class="form-control" 
                                   placeholder="Buscar por nombre o apellido..."
                                   value="{{ $termino }}"
                                   autofocus>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    </div>
                </form>
                
                @if($termino)
                    <hr>
                    <div class="mb-3">
                        <h5>Resultados para: "{{ $termino }}"</h5>
                        @if(!empty($usuarios))
                            <p class="text-muted">{{ count($usuarios) }} usuario(s) encontrado(s)</p>
                        @endif
                    </div>
                @endif
                
                @if($termino && empty($usuarios))
                    <div class="text-center py-4">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No se encontraron resultados</h5>
                        <p class="text-muted">No hay usuarios que coincidan con "{{ $termino }}"</p>
                        <a href="{{ route('usuarios.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Ver todos los usuarios
                        </a>
                    </div>
                @elseif(!empty($usuarios))
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Fecha de Nacimiento</th>
                                    <th>Edad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuario['id'] }}</td>
                                        <td>
                                            @if(stripos($usuario['nombre'], $termino) !== false)
                                                {!! str_ireplace($termino, '<mark>' . $termino . '</mark>', $usuario['nombre']) !!}
                                            @else
                                                {{ $usuario['nombre'] }}
                                            @endif
                                        </td>
                                        <td>
                                            @if(stripos($usuario['apellido'], $termino) !== false)
                                                {!! str_ireplace($termino, '<mark>' . $termino . '</mark>', $usuario['apellido']) !!}
                                            @else
                                                {{ $usuario['apellido'] }}
                                            @endif
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($usuario['fechaNacimiento'])) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($usuario['fechaNacimiento'])->age }} años</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('usuarios.show', $usuario['id']) }}" 
                                                   class="btn btn-info btn-sm" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('usuarios.edit', $usuario['id']) }}" 
                                                   class="btn btn-warning btn-sm" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Ver todos los usuarios
                        </a>
                    </div>
                @elseif(!$termino)
                    <div class="text-center py-4">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Busca usuarios</h5>
                        <p class="text-muted">Ingresa un nombre o apellido para buscar usuarios.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
mark {
    background-color: #fff3cd;
    padding: 0.1em 0.2em;
    border-radius: 0.25em;
}
</style>
@endsection