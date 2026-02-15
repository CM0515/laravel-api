@extends('layout')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>📋 Gestión de Usuarios</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('users.create') }}" class="btn btn-success btn-custom">
            ➕ Nuevo Usuario
        </a>
    </div>
</div>

@if($users->count() > 0)
<div class="card border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Registrado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><span class="badge bg-secondary">{{ $user->id }}</span></td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->setTimezone('America/Mexico_City')->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-info btn-custom">👁️ Ver</a>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning btn-custom">✏️ Editar</a>
                        <button type="button" class="btn btn-sm btn-danger btn-custom" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}">
                            🗑️ Eliminar
                        </button>

                        <!-- Modal de Confirmación para Eliminar -->
                        <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirmar eliminación</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        ¿Estás seguro de que deseas eliminar al usuario <strong>{{ $user->name }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Paginación -->
<div class="d-flex justify-content-center mt-4">
    {{ $users->links() }}
</div>
@else
<div class="alert alert-info text-center">
    <h5>ℹ️ No hay usuarios registrados</h5>
    <p>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Crear el primer usuario</a>
    </p>
</div>
@endif
@endsection
