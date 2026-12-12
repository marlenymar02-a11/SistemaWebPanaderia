
@extends('adminlte::auth.auth-page', ['authType' => 'login'])


@section('auth_header')
@stop

@section('auth_body')
    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        {{-- CORREO --}}
        <div class="form-group">
            <label for="email">Correo electrónico</label>

            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="Ingresa tu correo"
                autocomplete="email"
                required
                autofocus
            >

            @error('email')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>

        {{-- CONTRASEÑA --}}
        <div class="form-group">
            <label for="password">Contraseña</label>

            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Ingresa tu contraseña"
                autocomplete="current-password"
                required
            >

            @error('password')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>

        {{-- RECORDAR Y RECUPERAR CONTRASEÑA --}}
        <div class="login-options">

            <label class="login-remember">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >

                <span>Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="login-forgot"
                >
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

        </div>

        {{-- BOTÓN INGRESAR --}}
        <button
            type="submit"
            class="btn login-button"
        >
            Ingresar
        </button>

    </form>
@stop

@section('auth_footer')
    {{-- Sin texto adicional en el pie --}}
@stop
