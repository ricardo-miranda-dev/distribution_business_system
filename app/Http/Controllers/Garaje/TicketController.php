<?php

namespace App\Http\Controllers\Garaje;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService) {}

    public function index()
    {
        $tickets = Ticket::with(['tipoVehiculo', 'cubiculo'])
            ->orderByDesc('id')->get();
        return view('garaje.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['tipoVehiculo', 'cubiculo', 'tarifa', 'userIngreso', 'userSalida']);
        return view('garaje.tickets.show', compact('ticket'));
    }

    public function print(Ticket $ticket)
    {
        $ticket->load(['tipoVehiculo', 'cubiculo', 'tarifa']);
        return view('garaje.tickets.print', compact('ticket'));
    }

    public function anular(Request $request, Ticket $ticket)
    {
        if (!auth()->user()->hasAnyRole(['admin', 'jefe', 'supervisor'])) {
            abort(403, 'No tiene permiso para anular tickets.');
        }
        $request->validate(['motivo' => 'required|string|min:5']);

        $this->ticketService->anularTicket($ticket, $request->motivo, auth()->id());
        return back()->with('success', 'Ticket anulado correctamente.');
    }
}