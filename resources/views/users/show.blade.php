@extends('layout')

@section('title', 'Detalles del Usuario')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>👁️ Detalles del Usuario</h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0">{{ $user->name }}</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><strong>ID:</strong></label>
                    <p class="form-control-plaintext">
                        <span class="badge bg-secondary">{{ $user->id }}</span>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Nombre:</strong></label>
                    <p class="form-control-plaintext">{{ $user->name }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Email:</strong></label>
                    <p class="form-control-plaintext">{{ $user->email }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Registrado:</strong></label>
                    <p class="form-control-plaintext">{{ $user->created_at->setTimezone('America/Mexico_City')->format('d/m/Y H:i:s') }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Última actualización:</strong></label>
                    <p class="form-control-plaintext">{{ $user->updated_at->setTimezone('America/Mexico_City')->format('d/m/Y H:i:s') }}</p>
                </div>

                <hr>

                <div class="d-grid gap-2">
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-custom">✏️ Editar Usuario</a>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-custom">← Volver a la Lista</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
