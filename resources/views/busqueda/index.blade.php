
@extends('adminlte::page')

@section('title', 'Búsqueda general')

@section('content_header')
<style>
.content-header { display: none !important; }
</style>
    <div class="busqueda-encabezado">
        <div>
            <h1 class="busqueda-titulo">
                <span class="busqueda-titulo-icono">
                    <i class="fas fa-search"></i>
                </span>
                Búsqueda general
            </h1>
            <p class="busqueda-subtitulo">
                Encuentra rápidamente la información de todos tus módulos.
            </p>
        </div>
    </div>
@stop


    <style>
        .app-main .app-content {
            padding-top: 0 !important;
        }

        .app-main .content-header {
            display: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .busqueda-encabezado {
            padding-top: 0 !important;
        }
    </style>
@section('content')

<div class="busqueda-contenedor">

    <div class="busqueda-panel">
        <form action="{{ url('/buscar') }}" method="GET">
            <label class="busqueda-label">¿Qué información necesitas encontrar?</label>

            <div class="busqueda-campo">
                <i class="fas fa-search"></i>

                <input
                    type="search"
                    name="q"
                    value="{{ $termino }}"
                    placeholder="Nombre, código, documento, cliente..."
                    autocomplete="off"
                    maxlength="100"
                >

                @if($termino !== '')
                    <a href="{{ url('/buscar') }}" class="busqueda-limpiar" title="Limpiar búsqueda">
                        <i class="fas fa-times"></i>
                    </a>
                @endif

                <button type="submit">Buscar</button>
            </div>

            <div class="busqueda-ayuda">
                <i class="fas fa-lightbulb"></i>
                Puedes buscar productos, insumos, proveedores, clientes y más.
            </div>
        </form>
    </div>

    <div class="busqueda-resultados">

        <div class="busqueda-resultados-cabecera">
            <div>
                <h4>Resultados</h4>
                <p>Información encontrada en el sistema</p>
            </div>

            @if($termino !== '')
                <span class="busqueda-total">
                    {{ collect($grupos)->sum(fn($grupo) => count($grupo['elementos'])) }}
                    resultados
                </span>
            @endif
        </div>

        <div class="busqueda-cuerpo">

            @if($termino === '')

                <div class="busqueda-vacio">
                    <div class="busqueda-vacio-icono">
                        <i class="fas fa-search"></i>
                    </div>
                    <h5>¿Qué deseas buscar?</h5>
                    <p>
                        Escribe una palabra, nombre, código o documento
                        para consultar los registros de tus módulos.
                    </p>
                </div>

            @elseif(count($grupos) === 0)

                <div class="busqueda-vacio">
                    <div class="busqueda-vacio-icono">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <h5>No encontramos coincidencias</h5>
                    <p>
                        No hay resultados para
                        <strong>{{ $termino }}</strong>.
                    </p>
                    <small>Comprueba la escritura o intenta con otra palabra.</small>
                </div>

            @else

                <div class="busqueda-frase">
                    Resultados para:
                    <strong>{{ $termino }}</strong>
                </div>

                @foreach($grupos as $grupo)

                    <section class="busqueda-grupo">

                        <div class="busqueda-grupo-cabecera">
                            <div class="busqueda-grupo-nombre">
                                <span class="busqueda-grupo-icono">
                                    <i class="fas fa-folder-open"></i>
                                </span>
                                <h5>{{ $grupo['titulo'] }}</h5>
                            </div>

                            <span class="busqueda-contador">
                                {{ count($grupo['elementos']) }}
                            </span>
                        </div>

                        <div class="busqueda-lista">

                            @foreach($grupo['elementos'] as $elemento)

                                <a href="{{ $elemento['url'] }}" class="busqueda-item">

                                    <div class="busqueda-item-icono">
                                        <i class="fas fa-file-alt"></i>
                                    </div>

                                    <div class="busqueda-item-info">
                                        <span class="busqueda-item-titulo">
                                            {{ $elemento['titulo'] }}
                                        </span>

                                        <span class="busqueda-item-detalle">
                                            {{ $elemento['detalle'] ?: 'Sin información adicional' }}
                                        </span>
                                    </div>

                                    <span class="busqueda-item-ir">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>

                                </a>

                            @endforeach

                        </div>
                    </section>

                @endforeach

            @endif

        </div>
    </div>

</div>

@stop

@section('adminlte_css')
    @parent

    <style>
        .busqueda-encabezado {
            padding: 5px 0 15px;
        }

        .busqueda-titulo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            color: #38291f;
            font-size: 1.65rem;
            font-weight: 750;
            letter-spacing: -.5px;
        }

        .busqueda-titulo-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            color: #fff;
            background: #38291f;
            border-radius: 12px;
            font-size: 17px;
            box-shadow: 0 4px 10px rgba(56,41,31,.15);
        }

        .busqueda-subtitulo {
            margin: 8px 0 0 55px;
            color: #8c8179;
            font-size: .91rem;
        }

        .busqueda-contenedor {
            max-width: 1100px;
            margin: 0 auto;
        }

        .busqueda-panel,
        .busqueda-resultados {
            background: #fff;
            border: 1px solid #eee7e1;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(56,41,31,.045);
        }

        .busqueda-panel {
            padding: 23px 25px;
            margin-bottom: 22px;
        }

        .busqueda-label {
            display: block;
            margin-bottom: 11px;
            color: #49372c;
            font-size: .91rem;
            font-weight: 700;
        }

        .busqueda-campo {
            display: flex;
            align-items: center;
            min-height: 49px;
            padding: 5px 6px 5px 15px;
            background: #fff;
            border: 1px solid #e8dfd7;
            border-radius: 9px;
            transition: border-color .2s, box-shadow .2s;
        }

        .busqueda-campo:focus-within {
            border-color: #c49a61;
            box-shadow: 0 0 0 3px rgba(196,154,97,.13);
        }

        .busqueda-campo > i {
            color: #a58b72;
            font-size: 15px;
        }

        .busqueda-campo input {
            flex: 1;
            min-width: 0;
            height: 37px;
            padding: 0 12px;
            color: #38291f;
            background: transparent;
            border: 0;
            outline: none;
            font-size: .92rem;
        }

        .busqueda-campo input::placeholder {
            color: #b1a69d;
        }

        .busqueda-campo button {
            min-width: 105px;
            height: 38px;
            padding: 0 19px;
            color: #fff;
            background: #38291f;
            border: 0;
            border-radius: 7px;
            font-size: .87rem;
            font-weight: 600;
            transition: background .2s;
        }

        .busqueda-campo button:hover {
            background: #604633;
        }

        .busqueda-limpiar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            margin-right: 7px;
            color: #9a8b80;
            border-radius: 6px;
        }

        .busqueda-limpiar:hover {
            color: #38291f;
            background: #f6f1ec;
        }

        .busqueda-ayuda {
            margin-top: 11px;
            color: #9a8e84;
            font-size: .79rem;
        }

        .busqueda-ayuda i {
            margin-right: 5px;
            color: #c49a61;
        }

        .busqueda-resultados-cabecera {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid #f0ebe6;
        }

        .busqueda-resultados-cabecera h4 {
            margin: 0;
            color: #38291f;
            font-size: 1.05rem;
            font-weight: 750;
        }

        .busqueda-resultados-cabecera p {
            margin: 5px 0 0;
            color: #a0958c;
            font-size: .81rem;
        }

        .busqueda-total {
            padding: 7px 12px;
            color: #72502e;
            background: #f6eee4;
            border: 1px solid #eee0ce;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .busqueda-cuerpo {
            padding: 22px 24px;
        }

        .busqueda-frase {
            margin-bottom: 19px;
            color: #93877e;
            font-size: .88rem;
        }

        .busqueda-frase strong {
            margin-left: 4px;
            color: #38291f;
            font-weight: 750;
        }

        .busqueda-grupo {
            margin-bottom: 19px;
            overflow: hidden;
            border: 1px solid #eee8e2;
            border-radius: 10px;
        }

        .busqueda-grupo:last-child {
            margin-bottom: 0;
        }

        .busqueda-grupo-cabecera {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: #faf7f4;
            border-bottom: 1px solid #eee8e2;
        }

        .busqueda-grupo-nombre {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .busqueda-grupo-nombre h5 {
            margin: 0;
            color: #49372c;
            font-size: .91rem;
            font-weight: 750;
        }

        .busqueda-grupo-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            color: #a67c4e;
            background: #f1e7da;
            border-radius: 8px;
            font-size: 13px;
        }

        .busqueda-contador {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 25px;
            height: 25px;
            padding: 0 7px;
            color: #765333;
            background: #efe3d4;
            border-radius: 20px;
            font-size: .76rem;
            font-weight: 750;
        }

        .busqueda-item {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 65px;
            padding: 11px 16px;
            color: #38291f;
            background: #fff;
            border-bottom: 1px solid #f1ede9;
            transition: background .18s, padding .18s;
        }

        .busqueda-item:last-child {
            border-bottom: 0;
        }

        .busqueda-item:hover {
            padding-left: 20px;
            color: #38291f;
            background: #fcfaf8;
            text-decoration: none;
        }

        .busqueda-item-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 37px;
            height: 37px;
            color: #9b744b;
            background: #f7f1e9;
            border-radius: 9px;
            font-size: 14px;
        }

        .busqueda-item-info {
            display: flex;
            flex: 1;
            flex-direction: column;
            min-width: 0;
            gap: 4px;
        }

        .busqueda-item-titulo {
            overflow: hidden;
            color: #49372c;
            font-size: .88rem;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .busqueda-item-detalle {
            overflow: hidden;
            color: #968a80;
            font-size: .78rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .busqueda-item-ir {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 29px;
            height: 29px;
            color: #b7a99c;
            background: #faf8f6;
            border-radius: 50%;
            font-size: 11px;
        }

        .busqueda-item:hover .busqueda-item-ir {
            color: #fff;
            background: #c49a61;
        }

        .busqueda-vacio {
            padding: 45px 15px;
            text-align: center;
        }

        .busqueda-vacio-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 68px;
            height: 68px;
            margin: 0 auto 17px;
            color: #b58b59;
            background: #f7f0e7;
            border-radius: 20px;
            font-size: 25px;
        }

        .busqueda-vacio h5 {
            margin-bottom: 8px;
            color: #49372c;
            font-size: 1rem;
            font-weight: 750;
        }

        .busqueda-vacio p {
            margin-bottom: 5px;
            color: #93877e;
            font-size: .87rem;
        }

        .busqueda-vacio small {
            color: #aaa097;
            font-size: .78rem;
        }

        @media (max-width: 576px) {
            .busqueda-titulo {
                font-size: 1.35rem;
            }

            .busqueda-subtitulo {
                margin-left: 0;
            }

            .busqueda-panel {
                padding: 17px;
            }

            .busqueda-campo {
                flex-wrap: wrap;
                padding: 8px;
            }

            .busqueda-campo input {
                width: calc(100% - 30px);
            }

            .busqueda-campo button {
                width: 100%;
                margin-top: 7px;
            }

            .busqueda-cuerpo {
                padding: 15px;
            }

            .busqueda-resultados-cabecera {
                padding: 16px;
            }
        }
    </style>
@stop
