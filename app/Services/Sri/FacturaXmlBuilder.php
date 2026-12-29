<?php

namespace App\Services\Sri;

use DateTimeInterface;
use DOMDocument;
use DOMElement;
use InvalidArgumentException;

/**
 * Construye el XML de factura (esquema 1.1.0) a partir de un arreglo simple.
 * No depende de Eloquent: un adaptador aparte convierte Venta -> arreglo.
 *
 * Forma esperada de $d:
 *  ambiente, razonSocial, nombreComercial?, ruc, claveAcceso, estab, ptoEmi, secuencial,
 *  dirMatriz, contribuyenteRimpe? (bool), fechaEmision (DateTimeInterface),
 *  dirEstablecimiento?, contribuyenteEspecial?, obligadoContabilidad ('SI'|'NO'),
 *  comprador{tipoIdentificacion, razonSocial, identificacion, direccion?},
 *  totales (salida de TotalesFactura::calcular),
 *  pagos[{formaPago, total}], infoAdicional[{nombre, valor}]? 
 */
class FacturaXmlBuilder
{
    public function __construct(
        private string $version = '1.1.0',
        private array $iva = ['codigo' => '2', 'codigo_porcentaje' => '4', 'tarifa' => 15.00],
        private float $limiteConsumidorFinal = 50.00,
    ) {
    }

    public function construir(array $d): string
    {
        $this->validarEntrada($d);
        $t = $d['totales'];

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = false;
        $doc->preserveWhiteSpace = false;

        $factura = $doc->createElement('factura');
        $factura->setAttribute('id', 'comprobante');
        $factura->setAttribute('version', $this->version);
        $doc->appendChild($factura);

        // --- infoTributaria
        $it = $this->nodo($doc, $factura, 'infoTributaria');
        $this->texto($doc, $it, 'ambiente', (string) $d['ambiente']);
        $this->texto($doc, $it, 'tipoEmision', '1');
        $this->texto($doc, $it, 'razonSocial', $this->limpiar($d['razonSocial'], 300));
        if (!empty($d['nombreComercial'])) {
            $this->texto($doc, $it, 'nombreComercial', $this->limpiar($d['nombreComercial'], 300));
        }
        $this->texto($doc, $it, 'ruc', $d['ruc']);
        $this->texto($doc, $it, 'claveAcceso', $d['claveAcceso']);
        $this->texto($doc, $it, 'codDoc', '01');
        $this->texto($doc, $it, 'estab', $d['estab']);
        $this->texto($doc, $it, 'ptoEmi', $d['ptoEmi']);
        $this->texto($doc, $it, 'secuencial', $d['secuencial']);
        $this->texto($doc, $it, 'dirMatriz', $this->limpiar($d['dirMatriz'], 300));
        if (!empty($d['contribuyenteRimpe'])) {
            $this->texto($doc, $it, 'contribuyenteRimpe', 'CONTRIBUYENTE RÉGIMEN RIMPE');
        }

        // --- infoFactura
        $if = $this->nodo($doc, $factura, 'infoFactura');
        $this->texto($doc, $if, 'fechaEmision', $d['fechaEmision']->format('d/m/Y'));
        if (!empty($d['dirEstablecimiento'])) {
            $this->texto($doc, $if, 'dirEstablecimiento', $this->limpiar($d['dirEstablecimiento'], 300));
        }
        if (!empty($d['contribuyenteEspecial'])) {
            $this->texto($doc, $if, 'contribuyenteEspecial', $this->limpiar($d['contribuyenteEspecial'], 13));
        }
        $this->texto($doc, $if, 'obligadoContabilidad', $d['obligadoContabilidad']);

        $c = $d['comprador'];
        $this->texto($doc, $if, 'tipoIdentificacionComprador', $c['tipoIdentificacion']);
        $this->texto($doc, $if, 'razonSocialComprador', $this->limpiar($c['razonSocial'], 300));
        $this->texto($doc, $if, 'identificacionComprador', $this->limpiar($c['identificacion'], 20));
        if (!empty($c['direccion'])) {
            $this->texto($doc, $if, 'direccionComprador', $this->limpiar($c['direccion'], 300));
        }

        $this->texto($doc, $if, 'totalSinImpuestos', $this->num($t['totalSinImpuestos'], 2));
        $this->texto($doc, $if, 'totalDescuento', $this->num($t['totalDescuento'], 2));

        $tci = $this->nodo($doc, $if, 'totalConImpuestos');
        $ti = $this->nodo($doc, $tci, 'totalImpuesto');
        $this->texto($doc, $ti, 'codigo', $this->iva['codigo']);
        $this->texto($doc, $ti, 'codigoPorcentaje', $this->iva['codigo_porcentaje']);
        $this->texto($doc, $ti, 'baseImponible', $this->num($t['baseImponible'], 2));
        $this->texto($doc, $ti, 'tarifa', $this->num($this->iva['tarifa'], 2));
        $this->texto($doc, $ti, 'valor', $this->num($t['iva'], 2));

        $this->texto($doc, $if, 'propina', '0.00');
        $this->texto($doc, $if, 'importeTotal', $this->num($t['importeTotal'], 2));
        $this->texto($doc, $if, 'moneda', 'DOLAR');

        $pagos = $this->nodo($doc, $if, 'pagos');
        foreach ($d['pagos'] as $p) {
            $pago = $this->nodo($doc, $pagos, 'pago');
            $this->texto($doc, $pago, 'formaPago', $p['formaPago']);
            $this->texto($doc, $pago, 'total', $this->num($p['total'], 2));
        }

        // --- detalles
        $detalles = $this->nodo($doc, $factura, 'detalles');
        foreach ($t['detalles'] as $i => $l) {
            $det = $this->nodo($doc, $detalles, 'detalle');
            if (!empty($l['codigoPrincipal'])) {
                $this->texto($doc, $det, 'codigoPrincipal', $this->limpiar((string) $l['codigoPrincipal'], 25));
            }
            $this->texto($doc, $det, 'descripcion', $this->limpiar($l['descripcion'] ?? ('Item ' . ($i + 1)), 300));
            $this->texto($doc, $det, 'cantidad', $this->num($l['cantidad'], 6));
            $this->texto($doc, $det, 'precioUnitario', $this->num($l['precioUnitario'], 6));
            $this->texto($doc, $det, 'descuento', $this->num($l['descuento'], 2));
            $this->texto($doc, $det, 'precioTotalSinImpuesto', $this->num($l['precioTotalSinImpuesto'], 2));

            $imps = $this->nodo($doc, $det, 'impuestos');
            $imp = $this->nodo($doc, $imps, 'impuesto');
            $this->texto($doc, $imp, 'codigo', $this->iva['codigo']);
            $this->texto($doc, $imp, 'codigoPorcentaje', $this->iva['codigo_porcentaje']);
            $this->texto($doc, $imp, 'tarifa', $this->num($this->iva['tarifa'], 2));
            $this->texto($doc, $imp, 'baseImponible', $this->num($l['precioTotalSinImpuesto'], 2));
            $this->texto($doc, $imp, 'valor', $this->num($l['valorIva'], 2));
        }

        // --- infoAdicional (maximo 15 campos)
        $adicional = array_slice($d['infoAdicional'] ?? [], 0, 15);
        if ($adicional) {
            $ia = $this->nodo($doc, $factura, 'infoAdicional');
            foreach ($adicional as $campo) {
                $valor = $this->limpiar((string) $campo['valor'], 300);
                if ($valor === '') {
                    continue;
                }
                $n = $this->texto($doc, $ia, 'campoAdicional', $valor);
                $n->setAttribute('nombre', $this->limpiar((string) $campo['nombre'], 300));
            }
        }

        return $doc->saveXML();
    }

    private function validarEntrada(array $d): void
    {
        $req = ['ambiente', 'razonSocial', 'ruc', 'claveAcceso', 'estab', 'ptoEmi', 'secuencial', 'dirMatriz',
            'fechaEmision', 'obligadoContabilidad', 'comprador', 'totales', 'pagos'];
        foreach ($req as $k) {
            if (!array_key_exists($k, $d)) {
                throw new InvalidArgumentException("Falta el dato: {$k}");
            }
        }
        if (!($d['fechaEmision'] instanceof DateTimeInterface)) {
            throw new InvalidArgumentException('fechaEmision debe ser una fecha');
        }
        if (!preg_match('/^\d{10}001$/', $d['ruc'])) {
            throw new InvalidArgumentException('El RUC del emisor debe tener 13 digitos y terminar en 001');
        }
        if (!ClaveAccesoGenerator::esValida($d['claveAcceso'])) {
            throw new InvalidArgumentException('La clave de acceso no es valida');
        }
        if (!preg_match('/^\d{3}$/', $d['estab']) || !preg_match('/^\d{3}$/', $d['ptoEmi']) || !preg_match('/^\d{9}$/', $d['secuencial'])) {
            throw new InvalidArgumentException('Establecimiento, punto de emision o secuencial con formato invalido');
        }
        if (!in_array($d['obligadoContabilidad'], ['SI', 'NO'], true)) {
            throw new InvalidArgumentException("obligadoContabilidad debe ser 'SI' o 'NO'");
        }
        $c = $d['comprador'];
        if (!in_array($c['tipoIdentificacion'] ?? '', ['04', '05', '06', '07', '08'], true)) {
            throw new InvalidArgumentException('tipoIdentificacion del comprador invalido (04 a 08)');
        }
        if (empty($c['razonSocial']) || empty($c['identificacion'])) {
            throw new InvalidArgumentException('Comprador sin razon social o identificacion');
        }
        $t = $d['totales'];
        if (empty($t['detalles'])) {
            throw new InvalidArgumentException('La factura no tiene lineas de detalle');
        }
        if ($c['tipoIdentificacion'] === '07' && $t['importeTotal'] > $this->limiteConsumidorFinal) {
            throw new InvalidArgumentException('Consumidor final no permitido sobre ' . $this->limiteConsumidorFinal . ' USD: se requieren datos del comprador');
        }
        if (empty($d['pagos'])) {
            throw new InvalidArgumentException('La factura no tiene formas de pago');
        }
        foreach ($d['pagos'] as $p) {
            if (!preg_match('/^(0[1-9]|1[0-9]|2[01])$/', (string) $p['formaPago'])) {
                throw new InvalidArgumentException('formaPago invalida: ' . $p['formaPago']);
            }
        }
        $sumaPagos = round(array_sum(array_column($d['pagos'], 'total')), 2);
        if (abs($sumaPagos - $t['importeTotal']) > 0.001) {
            throw new InvalidArgumentException("La suma de pagos ({$sumaPagos}) no coincide con el importe total ({$t['importeTotal']})");
        }
    }

    private function nodo(DOMDocument $doc, DOMElement $padre, string $nombre): DOMElement
    {
        return $padre->appendChild($doc->createElement($nombre));
    }

    private function texto(DOMDocument $doc, DOMElement $padre, string $nombre, string $valor): DOMElement
    {
        $n = $doc->createElement($nombre);
        $n->appendChild($doc->createTextNode($valor));

        return $padre->appendChild($n);
    }

    private function num(float|int|string $v, int $decimales): string
    {
        return number_format((float) $v, $decimales, '.', '');
    }

    private function limpiar(string $s, int $max): string
    {
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $s) ?? '';
        $s = trim(preg_replace('/\s+/u', ' ', $s) ?? '');

        return mb_substr($s, 0, $max);
    }
}