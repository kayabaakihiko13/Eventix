<?php

namespace App\Http\Controllers;

use App\Enums\TicketType;
use App\Models\Crews;
use App\Models\Tickets;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Tickets::with(['crew', 'user'])
            ->orderByDesc('ticket_id')
            ->get();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('admin.tickets.create', [
            'types' => TicketType::cases(),
            'crews' => Crews::orderBy('firstname')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateTicket($request);

        Tickets::create([
            ...$validated,
            'user_id' => $request->user()->user_id,
        ]);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil ditambahkan.');
    }

    public function edit(Tickets $ticket)
    {
        return view('admin.tickets.edit', [
            'ticket' => $ticket,
            'types' => TicketType::cases(),
            'crews' => Crews::orderBy('firstname')->get(),
        ]);
    }

    public function update(Request $request, Tickets $ticket)
    {
        $validated = $this->validateTicket($request);
        $ticket->update($validated);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Tickets $ticket)
    {
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

    private function validateTicket(Request $request): array
    {
        return $request->validate([
            'crew_id' => ['nullable', 'integer', 'exists:crews,crew_id'],
            'jenis' => ['required', Rule::enum(TicketType::class)],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'boolean'],
        ]);
    }
}
