<x-layouts.account title="Support tickets">
    <section class="dashboard-welcome panel-heading"><div><p class="eyebrow">HELP & SUPPORT</p><h1>My support tickets</h1></div><a class="panel-button link-button" href="{{ route('tickets.create') }}">Raise a ticket</a></section>
    <div class="table-wrap"><table><thead><tr><th>Ticket</th><th>Subject</th><th>Status</th><th>Replies</th><th>Created</th><th></th></tr></thead><tbody>
    @forelse($tickets as $ticket)
        <tr><td>#{{ $ticket->id }}</td><td>{{ $ticket->subject }}</td><td><span class="status-pill">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span></td><td>{{ $ticket->messages_count }}</td><td>{{ $ticket->created_at->format('d M Y') }}</td><td><a href="{{ route('tickets.show', $ticket) }}">View</a></td></tr>
    @empty<tr><td colspan="6">You have not raised a support ticket.</td></tr>@endforelse
    </tbody></table></div>
    {{ $tickets->links() }}
</x-layouts.account>
