@extends('adminlte::page')

@section('title', 'Editar compra')

@section('content_header')
    <h1 class="marisol-titulo mb-1">Editar compra</h1>
    <p class="marisol-subtitulo">Modifica los datos de la compra pendiente {{ $compra->codigo }}.</p>
@stop

@section('content')
    @include('compras._form')
@stop
