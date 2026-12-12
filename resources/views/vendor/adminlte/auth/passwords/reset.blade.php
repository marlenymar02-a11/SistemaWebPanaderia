
@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('auth_header', 'Crear nueva contraseña')

@section('auth_body')
    <p class="login-box-msg">
        Ingresa tu nueva contraseña para recuperar el acceso a tu cuenta.
    </p>

    <form action="{{ route('password.store') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="input-group mb-3">
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', request()->email) }}"
                placeholder="Correo electrónico"
                required
                autofocus
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Nueva contraseña"
                required
                autocomplete="new-password"
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Confirmar nueva contraseña"
                required
                autocomplete="new-password"
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-warning btn-block font-weight-bold">
            <i class="fas fa-key mr-1"></i>
            Restablecer contraseña
        </button>
    </form>
@stop

@section('auth_footer')
    <p class="mb-0 text-center">
        <a href="{{ route('login') }}">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver al inicio de sesión
        </a>
    </p>
@stop
