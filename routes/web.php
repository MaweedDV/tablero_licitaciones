<?php

use App\Http\Controllers\LicitacionesController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

//INICIO
Route::get('/', [LicitacionesController::class,'index'])->name('licitaciones.index');
Route::get('/{id}', [LicitacionesController::class, 'show'])->name('licitaciones.show');
Route::get('/estados/{id}/{origen}', [LicitacionesController::class, 'resumen'])->name('licitaciones.resumen');
Route::get('/estados/{origen}', [LicitacionesController::class, 'resumenVencen'])->name('licitaciones.resumenVencen');
// Route::post('/preview', [HonorariosController::class,'preview'])->name('honorario.preview');
// Route::post('/honorario', [HonorariosController::class,'store'])->name('honorario.store');

//TIPOS MUESTRA DE DATOS PARA INFORME
// Route::get('/funcionario/create', [FuncionarioController::class,'create'])->name('funcionario.create');
// Route::post('/funcionario', [FuncionarioController::class,'store'])->name('funcionario.store');

//EXPORTACION DE DATOS PROXIMOS A VENCER EN AÑO EN CURSO
Route::get('/licitaciones/exportar/pdf/{unidad}', [LicitacionesController::class, 'exportarPorvencerPDF'])->name('licitaciones.exportar.pdf.porvencer');
Route::get('/licitaciones/exportar/excel/{unidad}', [LicitacionesController::class, 'exportarExcel'])->name('licitaciones.exportar.excel.porvencer');

//EXPORTACION DE DATOS EN ESTADO ACTIVO O DEMÁS PROCESOS AUN ACTIVOS.
Route::get('/licitaciones/exportar/pdfactivos/{unidad}', [LicitacionesController::class, 'exportarActivosPDF'])->name('licitaciones.exportar.pdf.activos');
Route::get('/licitaciones/exportar/excelactivos/{unidad}', [LicitacionesController::class, 'exportarActivosExcel'])->name('licitaciones.exportar.excel.activos');

