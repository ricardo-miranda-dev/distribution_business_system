<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ComprobanteElectronico;
use Illuminate\Support\Facades\Storage;

class FacturaAutorizadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly ComprobanteElectronico $comprobante
    ) {}

    public function build(): self
    {
        $persona = $this->comprobante->venta->cliente->Persona;

        $this->subject("Factura Electrónica {$this->comprobante->numeroFactura()} - Autorizada por el SRI")
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->view('emails.factura_autorizada', [
                'comprobante' => $this->comprobante,
                'persona'     => $persona,
            ]);

        // Adjunto: XML autorizado (se envía en memoria, sin escribir archivo)
        if ($this->comprobante->xml_autorizado) {
            $this->attachData(
                $this->comprobante->xml_autorizado,
                "Factura-{$this->comprobante->numeroFactura()}.xml",
                ['mime' => 'application/xml'],
            );
        }

        // Adjunto: RIDE PDF (generado con DomPDF en el Job)
        $ridePath = $this->ridePath();
        if ($ridePath && file_exists($ridePath)) {
            $this->attach($ridePath, [
                'as'   => "RIDE-{$this->comprobante->numeroFactura()}.pdf",
                'mime' => 'application/pdf',
            ]);
        }

        return $this;
    }

    /** Ruta del RIDE PDF generado previamente. */
    private function ridePath(): ?string
    {
        $rel = 'rides/ride_' . $this->comprobante->clave_acceso . '.pdf';
        $abs = storage_path('app/' . $rel);
        return file_exists($abs) ? $abs : null;
    }
}
