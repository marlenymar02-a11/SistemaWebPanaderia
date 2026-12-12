@extends('adminlte::page')
@section('title','Editar insumo')
@section('content_header')<h1 class="marisol-titulo">Editar insumo</h1>@stop
@section('content')<form method="POST" action="{{ route('insumos.update',$insumo) }}">@csrf @method('PUT') @include('insumos.form')</form>@stop
