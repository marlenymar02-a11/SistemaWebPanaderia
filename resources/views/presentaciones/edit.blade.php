@extends('adminlte::page')

@section('title', 'Editar presentación')

@section('content_header')
    <h1 class="marisol-titulo mb-1">Editar presentación</h1>
    <p class="marisol-subtitulo">Actualiza {{ $presentacion->nombre }} para el insumo {{ $insumo->nombre }}.</p>
@stop

@section('content')
    @include('presentaciones._form')
@stop
