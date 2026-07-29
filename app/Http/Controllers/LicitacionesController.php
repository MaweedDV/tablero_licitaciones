<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LicitacionesExport;

class LicitacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $licitaciones = DB::table('grandes_licitaciones')->get();
        $licitacionesPorVnecer = DB::table('grandes_licitaciones')->whereYear('fecha_termino_contrato', date('Y'))->get();
        //contadores de vencimientos por unidad
        $municipalidadCount = DB::table('grandes_licitaciones')->where('origen', '1')->whereYear('fecha_termino_contrato', date('Y'))->count();
        $educacionCount = DB::table('grandes_licitaciones')->where('origen', '2')->whereYear('fecha_termino_contrato', date('Y'))->count();
        $saludCount = DB::table('grandes_licitaciones')->where('origen', '3')->whereYear('fecha_termino_contrato', date('Y'))->count();
        $cementerioCount = DB::table('grandes_licitaciones')->where('origen', '4')->whereYear('fecha_termino_contrato', date('Y'))->count();
        $resumenCount = [
            'municipalidad' => $municipalidadCount,
            'educacion' => $educacionCount,
            'salud' => $saludCount,
            'cementerio' => $cementerioCount,
        ];



        return view('licitaciones.index', compact('licitaciones', 'licitacionesPorVnecer', 'resumenCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $origen  = $id;
        $licitaciones = DB::table('grandes_licitaciones')->where('origen', $id)->get();
        $tipoEstado = DB::table('origen')->where('id', $id)->first();
        $estados = DB::table('estado_licitaciones')->get();
        //contadores de resumen cantidad por estado
        $enProcesoCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '1')->count();
        $publicadaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '2')->count();
        $cerradaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '3')->count();
        $desiertaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '4')->count();
        $adjudicadasCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '5')->count();
        $revocadaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '6')->count();
        $suspendidaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '7')->count();
        $resumenCount = [
            'en_proceso' => $enProcesoCount,
            'publicadas' => $publicadaCount,
            'cerradas' => $cerradaCount,
            'desiertas' => $desiertaCount,
            'adjudicadas' => $adjudicadasCount,
            'revocadas' => $revocadaCount,
            'suspendidas' => $suspendidaCount,
        ];

        //VARIABLES CON DATOS DE CADA ESTADO PARA RESUMEN DE LICITACIONES
        $enProceso = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '1')->get();
        $publicada = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '2')->get();
        $cerrada = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '3')->get();
        $desierta = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '4')->get();
        $adjudicadas = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '5')->get();
        $revocada = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '6')->get();
        $suspendida = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '7')->get();

        // if ($licitaciones->isEmpty()) {
        //     abort(404);
        // }

        return view('licitaciones.select_estado', compact('licitaciones', 'tipoEstado', 'origen', 'estados', 'resumenCount', 'enProceso',
                                                          'publicada', 'cerrada', 'desierta', 'adjudicadas', 'revocada', 'suspendida'));
    }

     public function porVencer(string $id)
    {
        $origen  = $id;
        $licitaciones = DB::table('grandes_licitaciones')->where('origen', $id)->get();
        $tipoEstado = DB::table('origen')->where('id', $id)->first();
        $estados = DB::table('estado_licitaciones')->get();

        //contadores de resumen cantidad por estado
        $enProcesoCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '1')->count();
        $publicadaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '2')->count();
        $cerradaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '3')->count();
        $desiertaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '4')->count();
        $adjudicadasCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '5')->count();
        $revocadaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '6')->count();
        $suspendidaCount = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '7')->count();
        $resumenCount = [
            'en_proceso' => $enProcesoCount,
            'publicadas' => $publicadaCount,
            'cerradas' => $cerradaCount,
            'desiertas' => $desiertaCount,
            'adjudicadas' => $adjudicadasCount,
            'revocadas' => $revocadaCount,
            'suspendidas' => $suspendidaCount,
        ];

        //VARIABLES CON DATOS DE CADA ESTADO PARA RESUMEN DE LICITACIONES
        $enProceso = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '1')->get();
        $publicada = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '2')->get();
        $cerrada = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '3')->get();
        $desierta = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '4')->get();
        $adjudicadas = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '5')->get();
        $revocada = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '6')->get();
        $suspendida = DB::table('grandes_licitaciones')->where('origen', $id)->where('estado', '7')->get();

        // if ($licitaciones->isEmpty()) {
        //     abort(404);
        // }

        return view('licitaciones.select_estado', compact('licitaciones', 'tipoEstado', 'origen', 'estados', 'resumenCount', 'enProceso',
                                                          'publicada', 'cerrada', 'desierta', 'adjudicadas', 'revocada', 'suspendida'));
    }

    public function resumen($id, $origen)
    {
        $resumen = DB::table('grandes_licitaciones')->where('estado', $id)->where('origen', $origen)->get();
        $tipoEstado = DB::table('origen')->where('id', $origen)->first();


        return view('licitaciones.resumen', compact('resumen', 'tipoEstado'));
    }

    public function resumenVencen($origen)
    {
        $resumen = DB::table('grandes_licitaciones')->whereYear('fecha_termino_contrato', date('Y'))->where('origen', $origen)->orderBy('fecha_termino_contrato', 'asc')->get();
        $tipoEstado = DB::table('origen')->where('id', $origen)->first();


        return view('licitaciones.resumenPorVencerView', compact('resumen', 'tipoEstado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    // Método para exportar a PDF
    public function exportarPorvencerPDF($unidad)
    {
        // Obtener los mismos datos que en tu vista
       $resumen = DB::table('grandes_licitaciones')->whereYear('fecha_termino_contrato', date('Y'))->where('origen', $unidad)->orderBy('fecha_termino_contrato', 'asc')->get();
       $unidad = DB::table('origen')->where('id', $unidad)->first();

        $data = [
            'licitaciones' => $resumen,
            'unidad' => $unidad->origen,
            'fecha_exportacion' => now()->format('d/m/Y')
        ];

        $pdf = Pdf::loadView('licitaciones.licitacionesPorVencer.resumenPorVencer', $data);
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('licitaciones_'.$unidad->origen.'_'.now()->format('Ymd_His').'.pdf');
    }

    // Método para exportar a Excel
    public function exportarExcel($unidad)
    {
        $unidad = DB::table('origen')->where('id', $unidad)->first();

        return Excel::download(
            new LicitacionesExport($unidad->id),
            'licitaciones_'.$unidad->origen.'_'.now()->format('Ymd_His').'.xlsx'
        );
    }

     // Método para exportar a PDF
    public function exportarActivosPDF($unidad)
    {
        // Obtener los mismos datos que en tu vista
       $resumen = DB::table('grandes_licitaciones')->where('origen', $unidad)->orderBy('fecha_termino_contrato', 'asc')->get();
       $unidad = DB::table('origen')->where('id', $unidad)->first();

        $data = [
            'licitaciones' => $resumen,
            'unidad' => $unidad->origen,
            'fecha_exportacion' => now()->format('d/m/Y')
        ];

        $pdf = Pdf::loadView('licitaciones.licitacionesPorVencer.resumenPorVencer', $data);
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('licitaciones_'.$unidad->origen.'_'.now()->format('Ymd_His').'.pdf');
    }

    // Método para exportar a Excel
    public function exportarActivosExcel($unidad)
    {
        $unidad = DB::table('origen')->where('id', $unidad)->first();

        return Excel::download(
            new LicitacionesExport($unidad->id),
            'licitaciones_'.$unidad->origen.'_'.now()->format('Ymd_His').'.xlsx'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
