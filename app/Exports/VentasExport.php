<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class VentasExport implements
    FromCollection,
    WithEvents,
    WithColumnWidths,
    WithCustomStartCell
{
    protected Collection $ventas;

    protected string $desde;

    protected string $hasta;

    protected string $sucursal;

    protected string $comprobante;

    public function __construct(
        Collection $ventas,
        string $desde,
        string $hasta,
        string $sucursal,
        string $comprobante
    ) {
        $this->ventas = $ventas;
        $this->desde = $desde;
        $this->hasta = $hasta;
        $this->sucursal = $sucursal;
        $this->comprobante = $comprobante;
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function collection()
    {
        return $this->ventas->map(function ($venta) {
            return [
                $venta->fecha_hora?->format('d/m/Y H:i'),
                $venta->comprobante->tipo_comprobante ?? 'N/A',
                $venta->numero_comprobante,
                $venta->cliente->persona->razon_social ?? 'N/A',
                $venta->sucursal->sucursal ?? 'N/A',
                $venta->user->name ?? 'N/A',
                (float) $venta->total,
            ];
        });
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                /*
                 * TÍTULO
                 */
                $sheet->mergeCells('A1:G1');

                $sheet->setCellValue(
                    'A1',
                    'REPORTE DE VENTAS'
                );

                $sheet->getStyle('A1:G1')->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'bold' => true,
                        'italic' => false,
                        'size' => 18,
                        'color' => [
                            'rgb' => 'FFFFFF',
                        ],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => '16365C',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                $sheet->getRowDimension(1)
                    ->setRowHeight(30);

                /*
                 * FILTROS
                 */
                $sheet->mergeCells('A2:G2');

                $sheet->setCellValue(
                    'A2',
                    "Período: {$this->desde} al {$this->hasta} | " .
                    "Sucursal: {$this->sucursal} | " .
                    "Comprobante: {$this->comprobante}"
                );

                $sheet->getStyle('A2:G2')->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 11,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                /*
                 * ENCABEZADOS
                 */
                $headers = [
                    'Fecha',
                    'Comprobante',
                    'Número',
                    'Cliente',
                    'Sucursal',
                    'Usuario',
                    'Total',
                ];

                $sheet->fromArray(
                    $headers,
                    null,
                    'A3'
                );

                $sheet->getStyle('A3:G3')->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'bold' => true,
                        'size' => 11,
                        'color' => [
                            'rgb' => 'FFFFFF',
                        ],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => '4F81BD',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                /*
                 * INFORMACIÓN
                 */
                $lastRow = $sheet->getHighestRow();

                if ($lastRow >= 4) {

                    $sheet->getStyle(
                        "A4:G{$lastRow}"
                    )->applyFromArray([
                        'font' => [
                            'name' => 'Calibri',
                            'size' => 11,
                            'color' => [
                                'rgb' => '000000',
                            ],
                        ],
                        'borders' => [
                            'bottom' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => [
                                    'rgb' => '4F81BD',
                                ],
                            ],
                        ],
                    ]);

                    /*
                     * FORMATO MONETARIO
                     */
                    $sheet->getStyle(
                        "G4:G{$lastRow}"
                    )->getNumberFormat()
                        ->setFormatCode('$ #,##0.00');

                    /*
                     * ALINEACIÓN
                     */
                    $sheet->getStyle(
                        "G4:G{$lastRow}"
                    )->getAlignment()
                        ->setHorizontal(
                            Alignment::HORIZONTAL_RIGHT
                        );
                }

                /*
                 * TOTAL
                 */
                $totalRow = $lastRow + 1;

                $sheet->mergeCells(
                    "A{$totalRow}:F{$totalRow}"
                );

                $sheet->setCellValue(
                    "A{$totalRow}",
                    'TOTAL:'
                );

                $sheet->setCellValue(
                    "G{$totalRow}",
                    $this->ventas->sum(
                        fn ($venta) => (float) $venta->total
                    )
                );

                $sheet->getStyle(
                    "A{$totalRow}:G{$totalRow}"
                )->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'bold' => true,
                        'size' => 11,
                    ],
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => [
                                'rgb' => '4F81BD',
                            ],
                        ],
                    ],
                ]);

                $sheet->getStyle(
                    "G{$totalRow}"
                )->getNumberFormat()
                    ->setFormatCode('$ #,##0.00');

                $sheet->getStyle(
                    "G{$totalRow}"
                )->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_RIGHT
                    );

                /*
                 * FILTRO EXCEL
                 */
                if ($lastRow >= 3) {
                    $sheet->setAutoFilter(
                        "A3:G{$lastRow}"
                    );
                }

                /*
                 * CONGELAR ENCABEZADOS
                 */
                $sheet->freezePane('A4');
            },
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 22,
            'C' => 16,
            'D' => 40,
            'E' => 25,
            'F' => 25,
            'G' => 16,
        ];
    }
}