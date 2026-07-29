@extends('layout.layout')

@section('content')
<div class="container-fluid px-4">

    <!-- Header con acciones -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold text-gray-800 mb-0">
            <i class="bi bi-file-earmark-text me-2 text-primary"></i>Licitaciones Unidad {{ $tipoEstado->origen ?? 'Desconocido' }}
        </h1>
        <p class="text-muted small mb-0 mt-1">Gestión de procesos de licitación</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('licitaciones.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle-fill"></i> Volver
        </a>
        <a href="{{ route('licitaciones.exportar.pdf.porvencer', ['unidad' => $tipoEstado->id ?? '']) }}"
           class="btn btn-danger">
            <i class="bi bi-file-pdf me-1"></i> Exportar PDF
        </a>
        <a href="{{ route('licitaciones.exportar.excel.porvencer', ['unidad' => $tipoEstado->id ?? '']) }}"
           class="btn btn-success">
            <i class="bi bi-file-excel me-1"></i> Exportar Excel
        </a>
    </div>
</div>

    <!-- Tarjeta contenedora -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-3 py-3 text-uppercase small fw-bold text-muted border-0">ID</th>
                            <th class="px-3 py-3 text-uppercase small fw-bold text-muted border-0">Descripción</th>
                            <th class="px-3 py-3 text-uppercase small fw-bold text-muted border-0 text-end">Presupuesto</th>
                            <th class="px-3 py-3 text-uppercase small fw-bold text-muted border-0">Observaciones</th>
                            <th class="px-3 py-3 text-uppercase small fw-bold text-muted border-0">Inicio</th>
                            <th class="px-3 py-3 text-uppercase small fw-bold text-muted border-0">Fin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumen as $resumenes)
                        <tr>
                            <td class="px-3 py-2">
                                <span class="badge bg-primary-subtle text-primary fw-semibold">
                                    #{{ $resumenes->id_licitacion }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                <div class="fw-semibold" style="max-width: 180px;" title="{{ $resumenes->descripcion }}">
                                    {{ $resumenes->descripcion }}
                                </div>
                            </td>
                            <td class="px-3 py-2 text-end fw-bold text-success" style="max-width: 200px;">
                                $ {{ number_format($resumenes->monto_presupuesto, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2">
                                <span class="d-block" style="max-width: 150px;" title="{{ $resumenes->observaciones }}">
                                    {{ $resumenes->observaciones ?: '—' }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                <span class="small">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($resumenes->fecha_inicio_contrato)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                <span class="small">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($resumenes->fecha_termino_contrato)->format('d/m/Y') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                No hay licitaciones registradas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer con paginación (si aplica) -->
    @if(isset($licitaciones) && method_exists($licitaciones, 'links'))
    <div class="d-flex justify-content-end mt-3">
        {{ $licitaciones->links() }}
    </div>
    @endif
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
