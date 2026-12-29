<?php
// app/Exports/VentasPorProductoExport.php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class VentasPorProductoExport implements
    FromCollection,
    WithEvents,
    WithColumnWidths,
    WithCustomStartCell
{
    protected Collection $filas;
    protected array $totales;
    protected string $desde;
    protected string $hasta;
    protected string $sucursal;
    protected string $ordenamiento;

    public function __construct(
        Collection $filas,
        array $totales,
        string $desde,
        string $hasta,
        string $sucursal,
        string $ordenamiento
    ) {
        $this->filas        = $filas;
        $this->totales      = $totales;
        $this->desde        = $desde;
        $this->hasta        = $hasta;
        $this->sucursal     = $sucursal;
        $this->ordenamiento = $ordenamiento;
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function collection()
    {
        return $this->filas->map(function ($f) {
            return [
                $f->codigo,
                $f->nombre,
                $f->unidades,
                $f->ingreso_bruto,
                $f->descuento_total,
                $f->ingreso_neto,
                $f->margen_bruto,
                $f->margen_porcentaje,
                $f->participacion_porcentaje,
            ];
        });
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // TÍTULO
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'REPORTE DE VENTAS POR PRODUCTO');
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => [
                        'name'  => 'Calibri',
                        'bold'  => true,
                        'size'  => 18,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color'    => ['rgb' => '16365C'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(30);

                // FILTROS
                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue(
                    'A2',
                    "Período: {$this->desde} al {$this->hasta} | " .
                    "Sucursal: {$this->sucursal} | " .
                    "Ordenado por: {$this->ordenamiento}"
                );
                $sheet->getStyle('A2:I2')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'size' => 11],
                ]);

                // ENCABEZADOS
                $headers = [
                    'Código', 'Producto', 'Unid.',
                    'Ingreso Bruto', 'Descuento', 'Ingreso Neto',
                    'Ganancia', 'Margen %', '% Part.',
                ];
                $sheet->fromArray($headers, null, 'A3');
                $sheet->getStyle('A3:I3')->applyFromArray([
                    'font' => [
                        'name'  => 'Calibri',
                        'bold'  => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color'    => ['rgb' => '4F81BD'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // CUERPO
                $lastRow = $sheet->getHighestRow();

                if ($lastRow >= 4) {
                    $sheet->getStyle("A4:I{$lastRow}")->applyFromArray([
                        'font' => ['name' => 'Calibri', 'size' => 11],
                        'borders' => [
                            'bottom' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color'       => ['rgb' => '4F81BD'],
                            ],
                        ],
                    ]);

                    $sheet->getStyle("D4:G{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('$ #,##0.00');

                    $sheet->getStyle("H4:I{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0.00"%"');

                    $sheet->getStyle("C4:C{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("D4:I{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // TOTALES
                $totalRow = $lastRow + 1;

                $sheet->mergeCells("A{$totalRow}:B{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTALES');
                $sheet->setCellValue("C{$totalRow}", $this->totales['unidades']);
                $sheet->setCellValue("D{$totalRow}", $this->totales['ingreso_bruto']);
                $sheet->setCellValue("E{$totalRow}", $this->totales['descuento_total']);
                $sheet->setCellValue("F{$totalRow}", $this->totales['ingreso_neto']);
                $sheet->setCellValue("G{$totalRow}", $this->totales['margen_bruto']);
                $sheet->setCellValue("H{$totalRow}", $this->totales['margen_porcentaje']);

                $sheet->getStyle("A{$totalRow}:I{$totalRow}")->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 11],
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color'       => ['rgb' => '4F81BD'],
                        ],
                    ],
                ]);

                $sheet->getStyle("D{$totalRow}:G{$totalRow}")
                    ->getNumberFormat()->setFormatCode('$ #,##0.00');
                $sheet->getStyle("H{$totalRow}")
                    ->getNumberFormat()->setFormatCode('0.00"%"');
                $sheet->getStyle("D{$totalRow}:I{$totalRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // FILTRO + FREEZE
                $sheet->setAutoFilter("A3:I{$lastRow}");
                $sheet->freezePane('A4');
            },
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14, 'B' => 40, 'C' => 10,
            'D' => 16, 'E' => 14, 'F' => 16,
            'G' => 14, 'H' => 12, 'I' => 12,
        ];
    }
}