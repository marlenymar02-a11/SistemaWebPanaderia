
@extends('adminlte::page')

@section('title', 'Seguridad de la cuenta')

@section('content_header')
    <h1 class="font-weight-bold">
        <i class="fas fa-shield-alt mr-2" style="color:#b9853f;"></i>
        Seguridad de la cuenta
    </h1>
@stop

@section('content')

<div class="row">
    <div class="col-lg-8 col-xl-7">

        <div class="card card-outline" style="border-top:3px solid #b9853f;">

            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-key mr-2 text-warning"></i>
                    Cambiar contraseña
                </h3>
            </div>

            <form action="{{ route('perfil.contrasena.actualizar') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <p class="text-muted mb-4">
                        Actualiza tu contraseña para mantener protegida tu cuenta.
                    </p>

                    <div class="form-group">
                        <label for="contrasena_actual">Contraseña actual</label>
                        <input
                            type="password"
                            name="contrasena_actual"
                            id="contrasena_actual"
                            class="form-control @error('contrasena_actual') is-invalid @enderror"
                            placeholder="Ingresa tu contraseña actual"
                            required
                            autocomplete="current-password">

                        @error('contrasena_actual')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="contrasena">Nueva contraseña</label>
                        <input
                            type="password"
                            name="contrasena"
                            id="contrasena"
                            class="form-control @error('contrasena') is-invalid @enderror"
                            placeholder="Mínimo 8 caracteres"
                            required
                            autocomplete="new-password">

                        @error('contrasena')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="contrasena_confirmation">
                            Confirmar nueva contraseña
                        </label>
                        <input
                            type="password"
                            name="contrasena_confirmation"
                            id="contrasena_confirmation"
                            class="form-control"
                            placeholder="Repite tu nueva contraseña"
                            required
                            autocomplete="new-password">
                    </div>

                </div>

                <div class="card-footer bg-white">
                    <button type="submit" class="btn text-white font-weight-bold"
                            style="background:#9b672f;">
                        <i class="fas fa-save mr-1"></i>
                        Actualizar contraseña
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@stop
