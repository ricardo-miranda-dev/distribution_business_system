<?php

return [
    // Version del esquema XML de factura. Debe coincidir con el XSD vigente en resources/sri/
    'version_factura' => env('SRI_VERSION_FACTURA', '1.1.0'),

    'tipo_emision' => '1',

    // IVA vigente (tabla 17 de la ficha tecnica: 15% = codigo 4). Impuesto IVA = codigo 2.
    'iva' => [
        'codigo'            => '2',
        'codigo_porcentaje' => '4',
        'tarifa'            => 15.00,
    ],

    // tipo_documento del ERP (en mayusculas) -> codigo de la tabla 6 del SRI.
    // CARNET EXTRANJERO queda en 05 (cedula) por defecto: CONFIRMAR con contador/SRI.
    'tipo_identificacion' => [
        'CI'                => '05',
        'PASAPORTE'         => '06',
        'RUC'               => '04',
        'CARNET EXTRANJERO' => '05',
    ],

    // ventas.forma_pago del ERP -> tabla 24 del SRI (1 efectivo, 2 transferencia, 3 tarjeta).
    // TARJETA: 19 = credito, 16 = debito. CONFIRMAR cual corresponde.
    'forma_pago' => [
        1 => '01',
        2 => '20',
        3 => '19',
    ],
    // Para ventas antiguas con forma_pago NULL
    'forma_pago_defecto' => '01',

    // Facturas a consumidor final: sobre este monto se exigen datos del comprador
    'consumidor_final_max' => 50.00,

    'wsdl' => [
        1 => [
            'recepcion'    => 'https://celcer.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantesOffline?wsdl',
            'autorizacion' => 'https://celcer.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantesOffline?wsdl',
        ],
        2 => [
            'recepcion'    => 'https://cel.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantesOffline?wsdl',
            'autorizacion' => 'https://cel.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantesOffline?wsdl',
        ],
    ],

    'timeout' => (int) env('SRI_TIMEOUT', 30),

    // Solo si la conexion TLS con el SRI falla por "dh key too small" u otro error de cifrado
    // en OpenSSL 3, prueba con: SRI_SSL_CIPHERS="DEFAULT:@SECLEVEL=1"
    'ssl_ciphers' => env('SRI_SSL_CIPHERS'),
];