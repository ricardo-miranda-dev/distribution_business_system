<?php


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

class ValorInventarioExport implements
    FromCollection,
    WithEvents,
    WithColumnWidths,
    WithCustomStartCell
{
    protected Collection $filas;
    protected array $totales;
    protected string $sucursal;
    protected string $buscar;

    public function __construct(
        Collection $filas,
        array $totales,
        string $sucursal,
        string $buscar = ''
    ) {
        $this->filas    = $filas;
        $this->totales  = $totales;
        $this->sucursal = $sucursal;
        $this->buscar   = $buscar;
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
                $f->lotes_count,
                $f->unidades,
                $f->costo_unitario,
                $f->valor_total,
                $f->unidades_proximas_vencer,
                $f->unidades_vencidas,
                $f->fecha_proximo_vencer,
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
                $sheet->setCellValue('A1', 'REPORTE DE VALOR DEL INVENTARIO');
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
                $filtroBuscar = $this->buscar !== ''
                    ? " | Búsqueda: {$this->buscar}"
                    : '';
                $sheet->setCellValue(
                    'A2',
                    "Sucursal: {$this->sucursal} | " .
                    "Fecha: " . now()->format('d/m/Y H:i') .
                    $filtroBuscar
                );
                $sheet->getStyle('A2:I2')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'size' => 11],
                ]);

                // ENCABEZADOS
                $headers = [
                    'Código', 'Producto', 'Lotes', 'Unidades',
                    'Costo Unit.', 'Valor Total',
                    'Próx. Venc. (un.)', 'Vencidos (un.)', 'Fecha Próx. Venc.',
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
                        'wrapText'   => true,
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

                    $sheet->getStyle("E4:F{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('$ #,##0.00');

                    $sheet->getStyle("C4:D{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("E4:F{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                    $sheet->getStyle("G4:H{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("I4:I{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // TOTALES
                $totalRow = $lastRow + 1;

                $sheet->mergeCells("A{$totalRow}:B{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTALES');
                $sheet->setCellValue("C{$totalRow}", $this->totales['lotes_count']);
                $sheet->setCellValue("D{$totalRow}", $this->totales['unidades']);
                $sheet->setCellValue("F{$totalRow}", $this->totales['valor_total']);
                $sheet->setCellValue("G{$totalRow}", $this->totales['unidades_proximas_vencer']);
                $sheet->setCellValue("H{$totalRow}", $this->totales['unidades_vencidas']);

                $sheet->getStyle("A{$totalRow}:I{$totalRow}")->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 11],
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color'       => ['rgb' => '4F81BD'],
                        ],
                    ],
                ]);

                $sheet->getStyle("F{$totalRow}")
                    ->getNumberFormat()->setFormatCode('$ #,##0.00');
                $sheet->getStyle("F{$totalRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->setAutoFilter("A3:I{$lastRow}");
                $sheet->freezePane('A4');
            },
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14, 'B' => 40, 'C' => 8, 'D' => 12,
            'E' => 14, 'F' => 16, 'G' => 16, 'H' => 14,
            'I' => 18,
        ];
    }
}