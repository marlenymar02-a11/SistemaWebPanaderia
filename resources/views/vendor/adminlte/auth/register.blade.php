
@extends('adminlte::auth.auth-page', ['authType' => 'register'])

@section('auth_header')
    <div class="text-center">
        <h3 class="fw-bold mb-2" style="color: #38291f; font-family: 'Playfair Display', serif;">
            Crea tu cuenta
        </h3>

        <p class="text-muted mb-0">
            Regístrate y disfruta de nuestros productos
        </p>
    </div>
@stop

@section('auth_body')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.5.2/build/css/intlTelInput.min.css">
<link rel="stylesheet" href="{{ asset('css/telefono-internacional.css') }}">

<form action="{{ route('register.store') }}" method="POST">
        @csrf

        {{-- Nombre completo --}}
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">
                Nombre completo
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Ingresa tu nombre"
                    maxlength="100"
                    autocomplete="name"
                    required
                    autofocus
                >
            </div>

            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Correo --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">
                Correo electrónico
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="ejemplo@correo.com"
                    autocomplete="email"
                    required
                >
            </div>

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Celular --}}
        <div class="mb-3">
            <label for="celular" class="form-label fw-semibold">
                Celular <span class="text-muted fw-normal">(opcional)</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-phone"></i>
                </span>

                <input
                    type="tel"
                    name="celular"
                    id="celular"
                    data-telefono-internacional
                    class="form-control @error('celular') is-invalid @enderror"
                    value="{{ old('celular') }}"
                    placeholder="+51 999 999 999"
                    maxlength="25"
                    autocomplete="tel"
                >
            </div>

            @error('celular')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Dirección --}}
        <div class="mb-3">
            <label for="direccion" class="form-label fw-semibold">
                Dirección <span class="text-muted fw-normal">(opcional)</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-location-dot"></i>
                </span>

                <input
                    type="text"
                    name="direccion"
                    id="direccion"
                    class="form-control @error('direccion') is-invalid @enderror"
                    value="{{ old('direccion') }}"
                    placeholder="Tu dirección de entrega"
                    maxlength="255"
                    autocomplete="street-address"
                >
            </div>

            @error('direccion')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">
                Contraseña
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Mínimo 8 caracteres"
                    autocomplete="new-password"
                    required
                >

                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    id="togglePassword"
                    aria-label="Mostrar contraseña"
                >
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirmar contraseña --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">
                Confirmar contraseña
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="Repite tu contraseña"
                    autocomplete="new-password"
                    required
                >

                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    id="toggleConfirmation"
                    aria-label="Mostrar confirmación de contraseña"
                >
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        {{-- Crear cuenta --}}
        <div class="d-grid">
            <button
                type="submit"
                class="btn fw-bold py-2"
                style="background-color: #895a38; border-color: #895a38; color: white;"
            >
                <i class="fas fa-user-plus me-2"></i>
                CREAR MI CUENTA
            </button>
        </div>

        {{-- Acceso --}}
        <div class="text-center mt-4 pt-3 border-top">
            <span class="text-muted small">
                ¿Ya tienes una cuenta?
            </span>

            <a href="{{ route('login') }}"
               class="fw-bold text-decoration-none"
               style="color: #895a38;">
                Inicia sesión
            </a>
        </div>

    </form>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.5.2/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('js/telefono-internacional.js') }}"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function configurarVisibilidad(botonId, campoId) {
                const boton = document.getElementById(botonId);
                const campo = document.getElementById(campoId);

                if (!boton || !campo) return;

                boton.addEventListener('click', function () {
                    const mostrar = campo.type === 'password';

                    campo.type = mostrar ? 'text' : 'password';
                    boton.innerHTML = mostrar
                        ? '<i class="fas fa-eye-slash"></i>'
                        : '<i class="fas fa-eye"></i>';

                    boton.setAttribute(
                        'aria-label',
                        mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'
                    );
                });
            }

            configurarVisibilidad('togglePassword', 'password');

            configurarVisibilidad(
                'toggleConfirmation',
                'password_confirmation'
            );
        });
    </script>

@stop

@section('auth_footer')
    <div class="text-center text-muted small">
        <i class="fas fa-heart me-1" style="color: #895a38;"></i>
        Gracias por elegir Panadería Marisol.
    </div>
@stop
