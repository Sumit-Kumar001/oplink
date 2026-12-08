<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        return view('account.tickets.index', [
            'tickets' => $request->user()->supportTickets()->withCount('messages')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('account.tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $ticket = $request->user()->supportTickets()->create([
            'subject' => $validated['subject'],
            'status' => 'open',
        ]);
        $ticket->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $validated['message'],
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Support ticket created.');
    }

    public function show(Request $request, SupportTicket $ticket): View
    {
        abort_unless($request->user()->is_admin || $ticket->user_id === $request->user()->id, 403);

        return view($request->user()->is_admin ? 'admin.tickets.show' : 'account.tickets.show', [
            'ticket' => $ticket->load(['user', 'messages.sender']),
            'adminView' => $request->user()->is_admin,
        ]);
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        abort_unless($request->user()->is_admin || $ticket->user_id === $request->user()->id, 403);
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'status' => ['nullable', Rule::in(['open', 'in_progress', 'resolved'])],
        ]);

        $ticket->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $validated['message'],
        ]);

        if ($request->user()->is_admin && isset($validated['status'])) {
            $ticket->update(['status' => $validated['status']]);
        } elseif ($ticket->status === 'resolved') {
            $ticket->update(['status' => 'open']);
        }

        return back()->with('success', 'Reply sent.');
    }
}
