<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function generarComprobante($venta)
    {
        $tipo = $venta->comprobante->tipo_comprobante;

        $user = auth()->user();

        $defaultSucursal = $user->sucursales()
            ->wherePivot('es_default', true)
            ->first();

        $esPOS = $defaultSucursal && $defaultSucursal->sucursal === 'Oficina Puyo';

        $view = $esPOS ? 'pdf.ticket' : 'pdf.layout_venta';

        $paper = $esPOS
            ? [0, 0, 164, 600]
            : 'A4';

        $pdf = Pdf::loadView($view, [
            'venta' => $venta,
            'tipo' => $tipo
        ])->setPaper($paper, 'portrait');

        return $pdf->stream('venta_'.$venta->id.'.pdf');
    }

    public function generarComprobanteA4($venta)
    {
        $tipo = $venta->comprobante->tipo_comprobante;

        $user = auth()->user();

        $defaultSucursal = $user->sucursales()
            ->wherePivot('es_default', true)
            ->first();

        $esPOS = $defaultSucursal && $defaultSucursal->sucursal === 'Oficina Puyo';

        $view = $esPOS ? 'pdf.ticket' : 'pdf.layout_venta_A4';

        $paper = $esPOS
            ? [0, 0, 164, 600]
            : 'A4';

        $pdf = Pdf::loadView($view, [
            'venta' => $venta,
            'tipo' => $tipo
        ])->setPaper($paper, 'portrait');

        return $pdf->stream('venta_'.$venta->id.'.pdf');
    }

    public function generarCotizacion($cotizacion)
    {
        $tipo = $cotizacion->comprobante->tipo_comprobante;

        $user = auth()->user();

        $defaultSucursal = $user->sucursales()
            ->wherePivot('es_default', true)
            ->first();

        $esPOS = $defaultSucursal && $defaultSucursal->sucursal === 'Oficina Puyo';

        $view = $esPOS ? 'pdf.ticket_cotizacion' : 'pdf.cotizacion';

        $paper = $esPOS
            ? [0, 0, 164, 600]
            : 'A4';

        $pdf = Pdf::loadView($view, [
            'cotizacion' => $cotizacion,
            'tipo' => $tipo
        ])->setPaper($paper, 'portrait');

        return $pdf->stream('cotizacion_'.$cotizacion->id.'.pdf');
    }
}