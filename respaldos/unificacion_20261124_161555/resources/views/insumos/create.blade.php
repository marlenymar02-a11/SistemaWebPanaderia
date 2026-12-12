@extends('adminlte::page')

@section('title', 'Nuevo insumo')

@section('content_header')
    <h1 class="marisol-titulo">Registrar insumo</h1>
@stop

@section('content')
    <form method="POST" action="{{ route('insumos.store') }}">
        @csrf
        @include('insumos.form')
    </form>
@stop
