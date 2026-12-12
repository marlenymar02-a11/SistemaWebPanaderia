@extends('adminlte::page')
@section('title','Nuevo producto')
@section('content_header')<h1 class="marisol-titulo">Registrar producto</h1>@stop
@section('content')<form method="POST" action="{{ route('productos.store') }}">@csrf @include('productos.form')</form>@stop
