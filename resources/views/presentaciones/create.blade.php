@extends('adminlte::page')

@section('title', 'Nueva presentación')

@section('content_header')
    <h1 class="marisol-titulo mb-1">Nueva presentación</h1>
    <p class="marisol-subtitulo">Define cómo se comercializa el insumo {{ $insumo->nombre }}.</p>
@stop

@section('content')
    @include('presentaciones._form')
@stop
