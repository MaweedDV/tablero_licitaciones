@extends('layout.layout')

@section('content')
<div class="container-fluid px-4">
    <!-- Header con acciones -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-gray-800 mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Licitaciones Unidad {{ $tipoEstado->origen ?? 'Desconocido' }}
            </h1>
            <p class="text-muted small mb-0 mt-1">Seleccione que estado desea consultar</p>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-4 mb-4 text-center">
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">En Proceso</h4>
                </div>
                <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['en_proceso'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 1, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Publicadas</h4>
                </div> <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['publicadas'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 2, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Cerradas</h4>
                </div> <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['cerradas'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 3, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Desiertas</h4>
                </div> <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['desiertas'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 4, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Adjudicadas</h4>
                </div> <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['adjudicadas'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 5, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Revocadas</h4>
                </div> <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['revocadas'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 6, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Suspendidas</h4>
                </div> <div class="card-body">
                    <h4 class="card-title pricing-card-title">Total: {{ $resumenCount['suspendidas'] }}</h4>
                    <a href="{{ route('licitaciones.resumen', ['id' => 7, 'origen' => $tipoEstado->id]) }}" type="button" class="w-100 btn btn-lg btn-primary">Consultar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center">
        <div class="col">
            <div class="card mb-3 rounded-3 shadow-sm">
                    <a href="{{ route('licitaciones.index') }}" type="button" class="bi bi-arrow-left-circle-fill display-6 d-block mb-2 text-primary">Volver</a>
                </div>
            </div>
        </div>

    {{-- <!-- Tarjeta contenedora -->
    <div class="card border-0 shadow-sm">
        <form action="{{ route('licitaciones.resumen')}}" method="POST"enctype="multipart/form-data">
            @csrf
            <div class="card-body p-0">
                <input type="hidden" name="origen" value="{{ $tipoEstado->id ?? '' }}">
                <label for="estado" class="form-label fw-semibold">Seleccione estado:</label>
                <select name="estado" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                    <option selected>Seleccione estado</option>
                    @foreach($estados as $estado)
                        <option value="{{ $estado->id }}">{{ $estado->etapas_licitaciones }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Consultar</button>
            </div>
        </form>
    </div> --}}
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
