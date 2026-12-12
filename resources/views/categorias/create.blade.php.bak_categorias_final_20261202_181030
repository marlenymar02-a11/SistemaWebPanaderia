
@extends('adminlte::page')

@section('title', 'Registrar categoría')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo marisol-titulo-success mb-1">
                <i class="fas fa-plus-circle mr-2"></i>
                Registrar categoría
            </h1>

            <p class="marisol-subtitulo mb-0">
                Registra una categoría para organizar productos e insumos.
            </p>
        </div>

        <a href="{{ route('categorias.index') }}"
           class="btn btn-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card marisol-card marisol-card-success w-100">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-tags mr-2"></i>
                Información que registrarás
            </h3>
        </div>

        <form action="{{ route('categorias.store') }}"
              method="POST">
            @csrf

            <div class="card-body">
                <div class="alert alert-light border mb-4">
                    <i class="fas fa-info-circle text-success mr-2"></i>
                    Completa los campos. Los marcados con
                    <span class="text-danger">*</span> son obligatorios.
                </div>

                @include('categorias._form')
            </div>

            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i>
                    Guardar categoría
                </button>
            </div>
        </form>
    </div>
@stop
