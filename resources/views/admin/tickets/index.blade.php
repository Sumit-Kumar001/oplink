<x-layouts.admin title="Support tickets">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">CUSTOMER CARE</p><h1>Support tickets</h1></div></div>
        <div class="table-wrap"><table><thead><tr><th>Ticket</th><th>Customer</th><th>Subject</th><th>Status</th><th>Messages</th><th>Created</th><th></th></tr></thead><tbody>
        @forelse($tickets as $ticket)
            <tr><td>#{{ $ticket->id }}</td><td>{{ $ticket->user->name }}<small>{{ $ticket->user->email }}</small></td><td>{{ $ticket->subject }}</td><td><span class="status-pill">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span></td><td>{{ $ticket->messages_count }}</td><td>{{ $ticket->created_at->format('d M Y') }}</td><td><a href="{{ route('admin.tickets.show', $ticket) }}">Open</a></td></tr>
        @empty<tr><td colspan="7">No support tickets.</td></tr>@endforelse
        </tbody></table></div>
        {{ $tickets->links() }}
    </section>
</x-layouts.admin>
