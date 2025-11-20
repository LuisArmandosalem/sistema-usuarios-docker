@extends('layouts.app')

@section('title', 'Lista de Usuarios')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="fas fa-users"></i> Lista de Usuarios
                        </h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nuevo Usuario
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Formulario de búsqueda -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form action="{{ route('usuarios.search') }}" method="GET" class="d-flex">
                            <input type="text" name="q" class="form-control me-2" 
                                   placeholder="Buscar por nombre o apellido..." 
                                   value="{{ request('q') }}">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                @if(empty($usuarios))
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No hay usuarios registrados</h5>
                        <p class="text-muted">Comienza agregando tu primer usuario.</p>
                        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Agregar Usuario
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Fecha de Nacimiento</th>
                                    <th>Edad</th>
                                    <th width="200px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuario['id'] }}</td>
                                        <td>{{ $usuario['nombre'] }}</td>
                                        <td>{{ $usuario['apellido'] }}</td>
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
                                                <form action="{{ route('usuarios.destroy', $usuario['id']) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" 
                                                            title="Eliminar"
                                                            onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <p class="text-muted">Total de usuarios: {{ count($usuarios) }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection