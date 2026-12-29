<?php

namespace App\Console\Commands;

use App\Models\Sucursal;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SriCargarFirma extends Command
{
    protected $signature = 'sri:cargar-firma {sucursal : ID de la sucursal} {archivo : Ruta al archivo .p12}';

    protected $description = 'Valida el certificado .p12 y lo guarda de forma privada para una sucursal';

    public function handle(): int
    {
        $sucursal = Sucursal::find($this->argument('sucursal'));
        if (!$sucursal) {
            $this->error('La sucursal no existe.');
            return self::FAILURE;
        }

        $archivo = $this->argument('archivo');
        if (!is_file($archivo)) {
            $this->error("No se encontro el archivo: {$archivo}");
            return self::FAILURE;
        }

        // La clave se pide de forma oculta: no queda en el historial de la terminal
        $clave = (string) $this->secret('Clave del certificado');
        $contenido = file_get_contents($archivo);

        $certs = [];
        if (!openssl_pkcs12_read($contenido, $certs, $clave)) {
            $this->error('No se pudo abrir el .p12. Clave incorrecta o formato antiguo no soportado por OpenSSL 3.');
            while ($e = openssl_error_string()) {
                $this->line("  openssl: {$e}");
            }
            return self::FAILURE;
        }

        $info = openssl_x509_parse($certs['cert']);
        $vence = Carbon::createFromTimestamp($info['validTo_time_t']);

        if ($vence->isPast()) {
            $this->error('El certificado esta vencido desde ' . $vence->toDateString());
            return self::FAILURE;
        }

        $ruta = "firmas/sucursal_{$sucursal->id}.p12";
        Storage::disk('local')->put($ruta, $contenido);

        $sucursal->firma_p12_path = $ruta;
        $sucursal->firma_p12_clave = $clave; // se cifra por el cast del modelo
        $sucursal->save();

        $this->info('Certificado guardado.');
        $this->line('Titular: ' . ($info['subject']['CN'] ?? 'N/D'));
        $this->line('Vence:   ' . $vence->toDateString() . ' (' . $vence->diffInDays(now()) . ' dias)');

        return self::SUCCESS;
    }
}