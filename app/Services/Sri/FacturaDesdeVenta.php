<?php

namespace App\Services\Sri;

use DateTimeInterface;
use RuntimeException;

/**
 * Convierte una Venta del ERP en el arreglo que consume FacturaXmlBuilder.
 * Acepta cualquier objeto con la misma forma que el modelo (facilita las pruebas).
 */
class FacturaDesdeVenta
{
    public function __construct(
        private array $cfg,
        private ClaveAccesoGenerator $claves,
    ) {
    }

    public function armar(object $venta): array
    {
        $s = $venta->sucursal ?? null;
        if (!$s) {
            throw new RuntimeException('La venta no tiene sucursal');
        }
        foreach (['ruc' => 'RUC', 'emisor' => 'razon social (emisor)', 'matriz' => 'direccion matriz'] as $campo => $nombre) {
            if (empty($s->$campo)) {
                throw new RuntimeException("La sucursal no tiene {$nombre}");
            }
        }

        $ambiente = (int) ($s->ambiente_sri ?? 0);
        if (!in_array($ambiente, [1, 2], true)) {
            throw new RuntimeException('ambiente_sri de la sucursal debe ser 1 (pruebas) o 2 (produccion)');
        }

        $estab = $this->tresDigitos($s->codigo_establecimiento ?? null, 'codigo_establecimiento');
        $pto = $this->tresDigitos($s->punto_emision ?? null, 'punto_emision');
        $secuencial = $this->secuencial((string) ($venta->numero_comprobante ?? ''));

        $fecha = $venta->fecha_hora ?? null;
        if (!($fecha instanceof DateTimeInterface)) {
            throw new RuntimeException('La venta no tiene fecha_hora valida');
        }

        $lleva = mb_strtoupper(trim((string) ($s->lleva_cont ?? '')));
        if (!in_array($lleva, ['SI', 'NO'], true)) {
            throw new RuntimeException("sucursal.lleva_cont debe ser SI o NO (actual: '{$lleva}')");
        }

        $productos = $venta->productos ?? [];
        $productos = is_array($productos) ? $productos : $productos->all();
        usort($productos, fn ($a, $b) => ($a->pivot->orden_fila ?? 0) <=> ($b->pivot->orden_fila ?? 0));
        if (!$productos) {
            throw new RuntimeException('La venta no tiene productos');
        }

        $lineas = [];
        foreach ($productos as $p) {
            $lineas[] = [
                'cantidad'     => (float) $p->pivot->cantidad,
                'precio_venta' => (float) $p->pivot->precio_venta,
                'descuento'    => (float) ($p->pivot->descuento ?? 0),
            ];
        }
        $totales = TotalesFactura::calcular($lineas);
        foreach ($productos as $i => $p) {
            $totales['detalles'][$i]['codigoPrincipal'] = $p->codigo ?? null;
            $totales['detalles'][$i]['descripcion'] = !empty($p->nombre) ? $p->nombre : 'Producto';
        }

        $comprador = $this->comprador($venta);

        $adicional = [];
        $persona = $venta->cliente->persona ?? null;
        if ($persona && !empty($persona->correo)) {
            $adicional[] = ['nombre' => 'Email', 'valor' => $persona->correo];
        }
        if ($persona && !empty($persona->telefono)) {
            $adicional[] = ['nombre' => 'Telefono', 'valor' => $persona->telefono];
        }

        return [
            'ambiente'             => $ambiente,
            'razonSocial'          => $s->emisor,
            'nombreComercial'      => $s->nombre_comercial ?? null,
            'ruc'                  => $s->ruc,
            'claveAcceso'          => $this->claves->generar($fecha, '01', $s->ruc, $ambiente, $estab, $pto, $secuencial),
            'estab'                => $estab,
            'ptoEmi'               => $pto,
            'secuencial'           => $secuencial,
            'dirMatriz'            => $s->matriz,
            'contribuyenteRimpe'   => str_contains(mb_strtoupper((string) ($s->regimen ?? '')), 'RIMPE'),
            'fechaEmision'         => $fecha,
            'dirEstablecimiento'   => $s->direccion_establecimiento ?: $s->matriz,
            'contribuyenteEspecial' => $s->contribuyente_especial ?? null,
            'obligadoContabilidad' => $lleva,
            'comprador'            => $comprador,
            'totales'              => $totales,
            // El pago lleva el total del XML (no el del ERP): deben cuadrar al centavo
            'pagos'                => [['formaPago' => $this->formaPago($venta->forma_pago ?? null), 'total' => $totales['importeTotal']]],
            'infoAdicional'        => $adicional,
        ];
    }

    private function comprador(object $venta): array
    {
        $consumidorFinal = [
            'tipoIdentificacion' => '07',
            'razonSocial'        => 'CONSUMIDOR FINAL',
            'identificacion'     => '9999999999999',
        ];

        $persona = $venta->cliente->persona ?? null;
        if (!$persona) {
            return $consumidorFinal;
        }

        $numero = trim((string) ($persona->numero_documento ?? ''));
        if ($numero === '' || $numero === '9999999999999') {
            return $consumidorFinal;
        }

        $tipoDoc = mb_strtoupper(trim((string) ($persona->documento->tipo_documento ?? '')));
        $tipo = $this->cfg['tipo_identificacion'][$tipoDoc] ?? null;
        if ($tipo === null) {
            throw new RuntimeException("Tipo de documento no soportado para facturar: '{$tipoDoc}'");
        }

        if ($tipoDoc === 'CI' && !IdentificacionValidator::cedulaValida($numero)) {
            throw new RuntimeException("Cedula invalida: {$numero}");
        }
        if ($tipoDoc === 'RUC' && !IdentificacionValidator::rucValido($numero)) {
            throw new RuntimeException("RUC invalido: {$numero}");
        }

        return [
            'tipoIdentificacion' => $tipo,
            'razonSocial'        => $persona->razon_social,
            'identificacion'     => $numero,
            'direccion'          => $persona->direccion ?? null,
        ];
    }

    private function formaPago(mixed $valor): string
    {
        if ($valor === null) {
            return $this->cfg['forma_pago_defecto'];
        }

        $codigo = $this->cfg['forma_pago'][(int) $valor] ?? null;
        if ($codigo === null) {
            throw new RuntimeException("forma_pago sin equivalente SRI: {$valor}");
        }

        return $codigo;
    }

    private function secuencial(string $numero): string
    {
        $numero = trim($numero);

        if (preg_match('/^\d{1,9}$/', $numero)) {
            return str_pad($numero, 9, '0', STR_PAD_LEFT);
        }
        if (preg_match('/^\d{3}-\d{3}-(\d{1,9})$/', $numero, $m)) {
            return str_pad($m[1], 9, '0', STR_PAD_LEFT);
        }

        throw new RuntimeException("numero_comprobante no se puede convertir a secuencial de 9 digitos: '{$numero}'");
    }

    private function tresDigitos(mixed $v, string $campo): string
    {
        $v = trim((string) $v);
        if (!preg_match('/^\d{1,3}$/', $v)) {
            throw new RuntimeException("sucursal.{$campo} debe ser numerico de hasta 3 digitos");
        }

        return str_pad($v, 3, '0', STR_PAD_LEFT);
    }
}