
@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('auth_header', 'Recuperar contraseña')

@section('auth_body')
    <p class="login-box-msg">
        Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
    </p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <div class="input-group mb-3">
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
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

        <button type="submit" class="btn btn-warning btn-block font-weight-bold">
            <i class="fas fa-paper-plane mr-1"></i>
            Enviar enlace de recuperación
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
