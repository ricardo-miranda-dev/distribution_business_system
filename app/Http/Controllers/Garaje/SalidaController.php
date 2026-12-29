<?php

namespace App\Http\Controllers\Garaje;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\CajaService;
use App\Services\TicketService;
use Illuminate\Http\Request;

class SalidaController extends Controller
{
    public function __construct(
        private TicketService $ticketService,
        private CajaService $cajaService
    ) {}

    public function index()
    {
        return view('garaje.salida.index');
    }

    public function buscar(Request $request)
    {
        $request->validate(['codigo' => 'required|string']);

        $codigo = trim($request->codigo);
        $ticket = Ticket::where('codigo_barras', $codigo)
            ->orWhere('placa', strtoupper($codigo))
            ->where('estado', 'abierto')
            ->with(['tipoVehiculo', 'cubiculo', 'tarifa'])
            ->first();

        if (!$ticket) {
            return response()->json(['ok' => false, 'msg' => 'Ticket no encontrado o ya cerrado.'], 404);
        }

        $calculo = $this->ticketService->calcularCobro($ticket);

        return response()->json([
            'ok' => true,
            'ticket' => [
                'id' => $ticket->id,
                'codigo' => $ticket->codigo_barras,
                'placa' => $ticket->placa,
                'tipo' => $ticket->tipoVehiculo->nombre,
                'cubiculo' => $ticket->cubiculo?->codigo,
                'ingreso' => $ticket->fecha_hora_ingreso->format('d/m/Y H:i'),
                'tarifa_hora' => (float) $ticket->tarifa_aplicada,
            ],
            'calculo' => $calculo,
        ]);
    }

    public function cerrar(Request $request, Ticket $ticket)
    {
        $request->validate([
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta_credito,tarjeta_debito',
        ]);

        try {
            $ticket = $this->ticketService->cerrarTicket(
                $ticket, $request->metodo_pago, auth()->id()
            );

            // Registrar en caja (fuera de la transacción del ticket)
            try {
                $formaPago = match ($request->metodo_pago) {
                    'efectivo'        => 'EFECTIVO',
                    'transferencia'   => 'TRANSFERENCIA',
                    'tarjeta_credito' => 'TARJETA',
                    'tarjeta_debito'  => 'TARJETA',
                    default           => 'EFECTIVO',
                };

                $sucursalId = auth()->user()->sucursal_default_id
                    ?? auth()->user()->sucursales()->first()?->id
                    ?? \App\Models\Sucursal::first()?->id;

                if ($sucursalId) {
                    $this->cajaService->registrarMovimiento(
                        $sucursalId,
                        'INGRESO',
                        $formaPago,
                        $ticket->total,
                        'PARQUEADERO Ticket #' . $ticket->codigo_barras
                    );
                }
            } catch (\Exception $e) {
                report($e);
            }

            return redirect()->route('garaje.salida')
                ->with('success', 'Cobro registrado: $' . number_format($ticket->total, 2))
                ->with('comprobante_id', $ticket->id);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}