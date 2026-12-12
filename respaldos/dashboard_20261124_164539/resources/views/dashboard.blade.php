
@extends('adminlte::page')

@section('title', 'Panel principal')

@section('content_header')
    <h1 class="fw-bold">
        <i class="fas fa-chart-line me-2"></i>
        Panel principal
    </h1>
@stop

@section('content')

    <div class="alert alert-light border-start border-4 border-warning shadow-sm">
        <h5 class="mb-1">
            Bienvenido al sistema de gestión de Panadería
        </h5>
        <p class="mb-0 text-muted">
            Desde este panel podrás administrar las operaciones de tu negocio.
        </p>
    </div>

    <div class="row">

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>0</h3>
                    <p>Ventas del día</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cash-register"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Próximamente <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>0</h3>
                    <p>Productos registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bread-slice"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Próximamente <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>0</h3>
                    <p>Pedidos pendientes</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Próximamente <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>0</h3>
                    <p>Insumos registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Próximamente <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fas fa-info-circle me-2"></i>
                Información del sistema
            </h3>
        </div>

        <div class="card-body">
            <p class="mb-2">
                <strong>Sistema:</strong> Panadería
            </p>
            <p class="mb-2">
                <strong>Versión:</strong> 1.0
            </p>
            <p class="mb-0">
                <strong>Fecha:</strong> {{ now()->format('d/m/Y') }}
            </p>
        </div>
    </div>

@stop
