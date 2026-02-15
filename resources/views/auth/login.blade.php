@extends('layout')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card border-0">
            <div class="card-body p-5">
                <h2 class="text-center mb-4">🔒 Iniciar Sesión</h2>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="ejemplo@correo.com"
                            required
                        >
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Mínimo 6 caracteres"
                            required
                        >
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-custom mb-2">
                        Iniciar Sesión
                    </button>
                </form>

                <hr>

                <p class="text-center mb-0">
                    ¿No tienes cuenta? 
                    <a href="{{ route('register') }}">Regístrate aquí</a>
                </p>

                <div class="mt-3 p-3 bg-light rounded">
                    <p class="small text-muted mb-1"><strong>Credenciales de prueba:</strong></p>
                    <p class="small text-muted mb-0">📧 Email: admin@example.com</p>
                    <p class="small text-muted">🔑 Contraseña: password</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
