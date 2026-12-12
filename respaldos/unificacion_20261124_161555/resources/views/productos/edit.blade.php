@extends('adminlte::page')
@section('title','Editar producto')
@section('content_header')<h1 class="marisol-titulo">Editar producto</h1>@stop
@section('content')<form method="POST" action="{{ route('productos.update',$producto) }}">@csrf @method('PUT') @include('productos.form')</form>@stop
