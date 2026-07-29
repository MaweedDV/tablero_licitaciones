<?php

namespace App\Exports;

use App\Models\Licitacion;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LicitacionesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected $unidad;

    public function __construct($unidad)
    {
        $this->unidad = $unidad;
    }

    public function collection()
    {
        return DB::table('grandes_licitaciones')->where('estado', $this->unidad)
            ->orderBy('id_licitacion', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Descripción',
            'Presupuesto',
            'Fecha Inicio',
            'Fecha Fin',
            'Observaciones',
        ];
    }

    public function map($licitacion): array
    {
        return [
            $licitacion->id_licitacion,
            $licitacion->descripcion,
            $licitacion->monto_presupuesto,
            \Carbon\Carbon::parse($licitacion->fecha_inicio_contrato)->format('d/m/Y'),
            \Carbon\Carbon::parse($licitacion->fecha_termino_contrato)->format('d/m/Y'),
            $licitacion->observaciones ?: 'Sin observaciones',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo para el header
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E9ECF9']
                ],
                'alignment' => ['horizontal' => 'center']
            ],

            // Estilo para todas las celdas
            'A1:F1' => [
                'borders' => [
                    'bottom' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK
                    ]
                ]
            ]
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
        ];
    }
}
