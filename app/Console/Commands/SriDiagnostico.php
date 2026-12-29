<?php

namespace App\Console\Commands;

use App\Models\Sucursal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SriDiagnostico extends Command
{
    protected $signature = 'sri:diagnostico {sucursal=1 : ID de la sucursal}';

    protected $description = 'Revisa que el entorno y la sucursal esten listos para facturar con el SRI';

    public function handle(): int
    {
        $fallos = 0;
        $check = function (bool $ok, string $texto, string $ayuda = '') use (&$fallos) {
            if ($ok) {
                $this->line("<info>[OK]</info>     {$texto}");
            } else {
                $fallos++;
                $this->line("<error>[FALTA]</error>  {$texto}" . ($ayuda ? "  ->  {$ayuda}" : ''));
            }
        };

        $this->line('--- Entorno');
        foreach (['openssl', 'dom', 'mbstring', 'soap'] as $ext) {
            $check(extension_loaded($ext), "Extension PHP {$ext}", $ext === 'soap' ? 'se necesita para el paso 3 (envio al SRI)' : '');
        }
        $check(config('app.timezone') === 'America/Guayaquil', 'Zona horaria de la app = America/Guayaquil (actual: ' . config('app.timezone') . ')', 'ajusta "timezone" en config/app.php');

        $version = str_replace('.', '_', config('sri.version_factura'));
        $check(is_file(resource_path("sri/factura_V{$version}.xsd")), "resources/sri/factura_V{$version}.xsd");
        $check(is_file(resource_path('sri/xmldsig-core-schema.xsd')), 'resources/sri/xmldsig-core-schema.xsd');

        $this->line('--- Sucursal');
        $s = Sucursal::find($this->argument('sucursal'));
        if (!$s) {
            $this->error('La sucursal no existe.');
            return self::FAILURE;
        }

        $check((bool) preg_match('/^\d{10}001$/', (string) $s->ruc), "RUC del emisor de 13 digitos terminado en 001 ({$s->ruc})");
        $check(!empty($s->emisor), 'Razon social (emisor)');
        $check(!empty($s->matriz), 'Direccion matriz');
        $check(in_array(mb_strtoupper(trim((string) $s->lleva_cont)), ['SI', 'NO'], true), "lleva_cont = SI o NO ('{$s->lleva_cont}')");
        $check((bool) preg_match('/^\d{1,3}$/', (string) $s->codigo_establecimiento), "codigo_establecimiento ({$s->codigo_establecimiento}): debe existir en tu RUC");
        $check((bool) preg_match('/^\d{1,3}$/', (string) $s->punto_emision), "punto_emision ({$s->punto_emision})");
        $check(in_array((int) $s->ambiente_sri, [1, 2], true), 'ambiente_sri = ' . $s->ambiente_sri . ' (1 pruebas, 2 produccion)');

        $this->line('--- Firma electronica');
        $existe = $s->firma_p12_path && Storage::disk('local')->exists($s->firma_p12_path);
        $check($existe, 'Archivo .p12 en storage/app/' . ($s->firma_p12_path ?: '(sin ruta)'), 'usa sri:cargar-firma');

        if ($existe && $s->firma_p12_clave) {
            $certs = [];
            $abre = openssl_pkcs12_read(Storage::disk('local')->get($s->firma_p12_path), $certs, $s->firma_p12_clave);
            $check($abre, 'El .p12 abre con la clave guardada', 'clave incorrecta o formato antiguo (reexportar)');
            if ($abre) {
                $info = openssl_x509_parse($certs['cert']);
                $vence = \Carbon\Carbon::createFromTimestamp($info['validTo_time_t']);
                $check($vence->isFuture(), 'Certificado vigente hasta ' . $vence->toDateString() . ' (' . ($info['subject']['CN'] ?? 'sin CN') . ')');
            }
        } else {
            $check(false, 'Clave del .p12 guardada en la sucursal');
        }

        $this->newLine();
        if ($fallos) {
            $this->error("{$fallos} punto(s) por corregir.");
            return self::FAILURE;
        }
        $this->info('Todo listo para generar y firmar.');

        return self::SUCCESS;
    }
}