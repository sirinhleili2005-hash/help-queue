<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index()
    {
        $waiting = Ticket::waiting()->orderBy('created_at')->get();
        $helping = Ticket::helping()->orderBy('created_at')->get();

        return view('tickets.index', [
            'waiting' => $waiting,
            'helping' => $helping,
        ]);
    }

    public function create()
    {
        return view('tickets.create', [
            'topics' => Topic::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'topic_id' => ['required', 'exists:topics,id'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Ticket::create($validated);

        return redirect()->route('tickets.index')
            ->with('message', 'You are in the queue!');
    }

    public function show(Ticket $ticket)
    {
        $position = null;

        if ($ticket->status === 'waiting') {
            $position = Ticket::waiting()
                ->where('created_at', '<', $ticket->created_at)
                ->count() + 1;
        }

        return view('tickets.show', [
            'ticket' => $ticket,
            'position' => $position,
        ]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Ticket::STATUSES)],
        ]);

        $ticket->status = $validated['status'];
        $ticket->save();

        return redirect()->route('tickets.show', $ticket)
            ->with('message', 'Status updated.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('message', 'Ticket removed.');
    }
}
