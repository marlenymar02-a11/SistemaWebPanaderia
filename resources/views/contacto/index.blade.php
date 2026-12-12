@extends('adminlte::page')

@section('title', 'Contacto y redes sociales')

@section('content_header')
<div>
    <h1 class="marisol-titulo">
        <i class="fas fa-address-book mr-2"></i>Contacto y redes sociales
    </h1>
    <p class="marisol-subtitulo mb-0">
        Administra los canales de comunicación de Panadería Marisol.
    </p>
</div>
@stop

@section('css')
<style>
    .contacto-icono-red {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 18px;
        flex-shrink: 0;
    }

    .contacto-icono-whatsapp { background: #e6f1e9; color: #249653; }
    .contacto-icono-telefono { background: #e4eff5; color: #2f6f8f; }
    .contacto-icono-facebook { background: #edf2fc; color: #1877f2; }
    .contacto-icono-instagram { background: #f8e7ed; color: #c44d83; }
    .contacto-icono-tiktok { background: #eeeeee; color: #252525; }
    .contacto-icono-youtube { background: #fbeeed; color: #df3028; }

    .contacto-titulo-seccion {
        font-family: var(--ma-fuente-titulo);
        color: var(--ma-cafe);
        font-size: 1.15rem;
        font-weight: 700;
        margin: 1.35rem 0 .85rem;
    }

    .contacto-titulo-tarjeta {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-family: var(--ma-fuente-titulo);
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--ma-texto);
    }

    .contacto-ayuda {
        display: block;
        color: var(--ma-suave);
        font-size: .76rem;
        margin-top: 5px;
        line-height: 1.45;
    }

    .contacto-estado {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        margin-top: 15px;
        background: #faf8f6;
        border: 1px solid var(--ma-borde);
        border-radius: var(--ma-radio-m);
    }

    .contacto-estado > span {
        color: var(--ma-texto);
        font-size: .82rem;
        font-weight: 600;
    }

    .contacto-estado .custom-control {
        min-height: 20px;
        padding-left: 2.25rem;
        margin: 0;
    }

    .contacto-estado .custom-control-label {
        cursor: pointer;
        margin: 0;
    }

    .contacto-estado .custom-control-label::before,
    .contacto-estado .custom-control-label::after {
        top: 0;
    }

    .contacto-estado .custom-control-input:checked ~ .custom-control-label::before {
        background-color: var(--ma-cafe);
        border-color: var(--ma-cafe);
    }

    .contacto-estado .custom-control-input:disabled ~ .custom-control-label {
        cursor: not-allowed;
        opacity: .55;
    }

    .contacto-nota {
        font-size: .82rem;
        margin-top: 5px;
    }

    .contacto-guardar {
        min-width: 155px;
    }

    @media (max-width: 575.98px) {
        .contacto-titulo-seccion {
            margin-top: 1.1rem;
        }

        .contacto-guardar {
            width: 100%;
        }
    }
</style>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa los siguientes datos:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.contacto.update') }}">
    @csrf
    @method('PUT')

    <h2 class="contacto-titulo-seccion">
        <i class="fas fa-phone-alt mr-2"></i>Medios de contacto
    </h2>

    <div class="row">
        {{-- WHATSAPP --}}
        <div class="col-lg-6 mb-3">
            <div class="card marisol-card marisol-card-primary h-100">
                <div class="card-header">
                    <h3 class="contacto-titulo-tarjeta">
                        <span class="contacto-icono-red contacto-icono-whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </span>
                        WhatsApp
                    </h3>
                </div>

                <div class="card-body marisol-formulario">
                    <div class="form-group">
                        <label for="whatsapp">Número de WhatsApp</label>
                        <input type="text" name="whatsapp" id="whatsapp"
                            class="form-control"
                            value="{{ old('whatsapp', $configuracion->whatsapp) }}"
                            maxlength="30"
                            placeholder="Ejemplo: 51987654321">
                        <small class="contacto-ayuda">
                            Incluye el código del país. Para Perú comienza con 51.
                            No escribas el signo + ni espacios.
                        </small>
                    </div>

                    <div class="form-group mb-0">
                        <label for="mensaje_whatsapp">Mensaje inicial</label>
                        <textarea name="mensaje_whatsapp" id="mensaje_whatsapp"
                            class="form-control" rows="2" maxlength="500"
                            placeholder="Hola, quisiera más información.">{{ old('mensaje_whatsapp', $configuracion->mensaje_whatsapp) }}</textarea>
                    </div>

                    <div class="contacto-estado">
                        <span>Mostrar en el catálogo</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input"
                                id="whatsapp_activo" name="whatsapp_activo" value="1"
                                {{ old('whatsapp_activo', $configuracion->whatsapp_activo) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="whatsapp_activo"></label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TELEFONO --}}
        <div class="col-lg-6 mb-3">
            <div class="card marisol-card marisol-card-primary h-100">
                <div class="card-header">
                    <h3 class="contacto-titulo-tarjeta">
                        <span class="contacto-icono-red contacto-icono-telefono">
                            <i class="fas fa-phone-alt"></i>
                        </span>
                        Teléfono
                    </h3>
                </div>

                <div class="card-body marisol-formulario">
                    <div class="form-group">
                        <label for="telefono">Número telefónico</label>
                        <input type="text" name="telefono" id="telefono"
                            class="form-control"
                            value="{{ old('telefono', $configuracion->telefono) }}"
                            maxlength="30"
                            placeholder="Ingresa el número telefónico">
                        <small class="contacto-ayuda">
                            Introduce un número de entre 8 y 15 dígitos.
                        </small>
                    </div>

                    <div class="contacto-estado">
                        <span>Mostrar en el catálogo</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input"
                                id="telefono_activo" name="telefono_activo" value="1"
                                {{ old('telefono_activo', $configuracion->telefono_activo) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="telefono_activo"></label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="contacto-titulo-seccion">
        <i class="fas fa-share-alt mr-2"></i>Redes sociales
    </h2>

    @php
        $redes = [
            'facebook' => ['Facebook', 'facebook_url', 'facebook_activo', 'fab fa-facebook-f', 'contacto-icono-facebook'],
            'instagram' => ['Instagram', 'instagram_url', 'instagram_activo', 'fab fa-instagram', 'contacto-icono-instagram'],
            'tiktok' => ['TikTok', 'tiktok_url', 'tiktok_activo', 'fab fa-tiktok', 'contacto-icono-tiktok'],
            'youtube' => ['YouTube', 'youtube_url', 'youtube_activo', 'fab fa-youtube', 'contacto-icono-youtube'],
        ];
    @endphp

    <div class="row">
        @foreach($redes as $clave => $red)
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card marisol-card marisol-card-primary h-100">
                    <div class="card-header">
                        <h3 class="contacto-titulo-tarjeta">
                            <span class="contacto-icono-red {{ $red[4] }}">
                                <i class="{{ $red[3] }}"></i>
                            </span>
                            {{ $red[0] }}
                        </h3>
                    </div>

                    <div class="card-body marisol-formulario">
                        <div class="form-group">
                            <label for="{{ $red[1] }}">Enlace de {{ $red[0] }}</label>
                            <input type="url" name="{{ $red[1] }}"
                                id="{{ $red[1] }}" class="form-control"
                                value="{{ old($red[1], $configuracion->{$red[1]}) }}"
                                maxlength="255"
                                placeholder="https://...">
                        </div>

                        <div class="contacto-estado">
                            <span>Mostrar en el catálogo</span>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input"
                                    id="{{ $red[2] }}" name="{{ $red[2] }}" value="1"
                                    {{ old($red[2], $configuracion->{$red[2]}) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="{{ $red[2] }}"></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="alert alert-info contacto-nota">
        <i class="fas fa-info-circle mr-1"></i>
        Solo se mostrarán en el catálogo los medios que tengan datos válidos y estén activados.
    </div>

    <div class="d-flex justify-content-end mb-4">
        <button type="submit" class="btn btn-primary contacto-guardar">
            <i class="fas fa-save mr-1"></i>
            Guardar cambios
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const reglas = [
        { campo: 'whatsapp', casilla: 'whatsapp_activo', validar: valor => /^[0-9]{8,15}$/.test(valor.trim()) },
        { campo: 'telefono', casilla: 'telefono_activo', validar: valor => /^[0-9]{8,15}$/.test(valor.trim()) },
        { campo: 'facebook_url', casilla: 'facebook_activo', validar: validarUrl },
        { campo: 'instagram_url', casilla: 'instagram_activo', validar: validarUrl },
        { campo: 'tiktok_url', casilla: 'tiktok_activo', validar: validarUrl },
        { campo: 'youtube_url', casilla: 'youtube_activo', validar: validarUrl }
    ];

    function validarUrl(valor) {
        const texto = valor.trim();
        if (!texto) return false;

        try {
            const url = new URL(texto);
            return ['http:', 'https:'].includes(url.protocol);
        } catch (error) {
            return false;
        }
    }

    reglas.forEach(function (regla) {
        const campo = document.getElementById(regla.campo);
        const casilla = document.getElementById(regla.casilla);

        if (!campo || !casilla) return;

        function actualizarEstado() {
            const valido = regla.validar(campo.value);
            casilla.disabled = !valido;

            if (!valido) casilla.checked = false;

            const contenedor = casilla.closest('.contacto-estado');
            if (contenedor) {
                contenedor.style.opacity = valido ? '1' : '0.55';
            }
        }

        campo.addEventListener('input', actualizarEstado);
        campo.addEventListener('change', actualizarEstado);
        actualizarEstado();
    });
});
</script>
@stop