@extends('adminlte::page')

@section('title', 'Nueva compra')

@section('content_header')
    <h1 class="marisol-titulo mb-1">Registrar compra</h1>
    <p class="marisol-subtitulo">Registra los insumos adquiridos y sus presentaciones comerciales.</p>
@stop

@section('content')
    @include('compras._form')
@stop
