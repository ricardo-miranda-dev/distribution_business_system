<?php

namespace App\Http\Controllers\Garaje;

use App\Http\Controllers\Controller;
use App\Models\Cubiculo;
use App\Models\Ticket;
use App\Models\TipoVehiculo;
use App\Services\TicketService;
use Illuminate\Http\Request;

class EntradaController extends Controller
{
    public function __construct(private TicketService $ticketService) {}

    public function index()
    {
        $tipos = TipoVehiculo::activos()->orderBy('nombre')->get();
        $cubiculosLibres = Cubiculo::libres()
            ->orderBy('tipo_vehiculo_id')->orderBy('codigo')->get();

        return view('garaje.entrada.index', compact('tipos', 'cubiculosLibres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|string|max:20',
            'tipo_vehiculo_id' => 'required|exists:tipos_vehiculo,id',
            'cubiculo_id' => 'nullable|exists:cubiculos,id',
        ]);

        try {
            $ticket = $this->ticketService->abrirTicket($request->all(), auth()->id());
            return redirect()->route('garaje.entrada')
                ->with('success', 'Ticket generado: ' . $ticket->codigo_barras)
                ->with('ticket_print_id', $ticket->id);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}