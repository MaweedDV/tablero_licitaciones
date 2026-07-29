@extends('layout.layout')

@section('content')
<div class="container-fluid px-4">
    {{-- <!-- Header con acciones -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-gray-800 mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Licitaciones
            </h1>
            <p class="text-muted small mb-0 mt-1">Seleccione unidad a consultar</p>
        </div>
    </div>
    --}}

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-gray-800 mb-0">
                Licitaciones Próximas a vencer año {{ date('Y') }}
            </h1>
        </div>
    </div>

     <!-- Tarjeta contenedora -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="row row-cols-1 row-cols-md-4 mb-4 text-center">
                <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">MUNICIPALIDAD</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones por vencer</h4>
                            <p>Total: {{ $resumenCount['municipalidad'] }}</p>
                            <a href="{{ route('licitaciones.resumenVencen', ['origen' => 1]) }}" type="button" class="w-100 btn btn-lg btn-primary">Más información</a>
                            </div>
                        </div>
                    </div>
                <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">EDUCACION</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones por vencer</h4>
                            <p>Total: {{ $resumenCount['educacion'] }}</p>
                            <a href="{{ route('licitaciones.resumenVencen', ['origen' => 2]) }}" type="button" class="w-100 btn btn-lg btn-primary">Más información</a>
                            </div>
                        </div>
                    </div>
                   <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">SALUD</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones por vencer</h4>
                            <p>Total: {{ $resumenCount['salud'] }}</p>
                            <a href="{{ route('licitaciones.resumenVencen', ['origen' => 3]) }}" type="button" class="w-100 btn btn-lg btn-primary">Más información</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">CEMENTERIO</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones por vencer</h4>
                            <p>Total: {{ $resumenCount['cementerio'] }}</p>
                            <a href="{{ route('licitaciones.resumenVencen', ['origen' => 4]) }}" type="button" class="w-100 btn btn-lg btn-primary">Más información</a>
                            </div>
                        </div>
                    </div>
        </div>
    </div>

     <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-gray-800 mb-0">
                Licitaciones Activas en sistema
            </h1>
        </div>
    </div>

    <!-- Tarjeta contenedora -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="row row-cols-1 row-cols-md-4 mb-4 text-center">
                <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">MUNICIPALIDAD</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones</h4>
                                <a href="{{ route('licitaciones.show', 1) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                            </div>
                        </div>
                    </div>
                <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">EDUCACION</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones</h4>
                                <a href="{{ route('licitaciones.show', 2) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                            </div>
                        </div>
                    </div>
                   <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">SALUD</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones</h4>
                                <a href="{{ route('licitaciones.show', 3) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                    <div class="card mb-3 rounded-3 shadow-sm">
                        <div class="card-header py-3">
                            <h4 class="my-0 fw-normal">CEMENTERIO</h4>
                        </div> <div class="card-body">
                            <h4 class="card-title pricing-card-title">Consultar licitaciones</h4>
                                <a href="{{ route('licitaciones.show', 4) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                            </div>
                        </div>
                    </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Estilos adicionales para mejorar la experiencia */
    .table > :not(caption) > * > * {
        border-bottom-color: #f0f2f5;
    }
    .table-hover tbody tr:hover {
        background-color: #f8faff;
        transition: background-color 0.2s ease;
    }
    .badge.bg-primary-subtle {
        background-color: #e9ecf9;
        color: #1a3a8a;
        font-weight: 500;
        padding: 0.35rem 0.75rem;
    }
    .btn-group .btn {
        border: 1px solid #e2e6ea;
    }
    .btn-group .btn:first-child {
        border-radius: 4px 0 0 4px;
    }
    .btn-group .btn:last-child {
        border-radius: 0 4px 4px 0;
    }
    .btn-group .btn:hover {
        z-index: 1;
    }
    .text-truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endpush
