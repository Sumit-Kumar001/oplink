<x-layouts.admin title="Ticket #{{ $ticket->id }}">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">TICKET #{{ $ticket->id }} · {{ str_replace('_', ' ', ucfirst($ticket->status)) }}</p><h1>{{ $ticket->subject }}</h1><p>{{ $ticket->user->name }} · {{ $ticket->user->email }}</p></div><a class="secondary-button" href="{{ route('admin.tickets') }}">Back to tickets</a></div>
        <div class="ticket-messages">
            @foreach($ticket->messages as $message)
                <article class="ticket-message {{ $message->sender->is_admin ? 'staff-message' : '' }}"><div><strong>{{ $message->sender->name }}</strong><small>{{ $message->created_at->format('d M Y, h:i A') }} · {{ $message->sender->is_admin ? 'Support' : 'Customer' }}</small></div><p>{{ $message->body }}</p></article>
            @endforeach
        </div>
        <form class="panel-form reply-form" method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
            @csrf
            <label>Reply<textarea name="message" rows="4" required maxlength="5000"></textarea></label>
            <label>Ticket status<select name="status"><option value="open">Open</option><option value="in_progress" @selected($ticket->status === 'in_progress')>In progress</option><option value="resolved" @selected($ticket->status === 'resolved')>Resolved</option></select></label>
            <button class="panel-button">Send reply</button>
        </form>
    </section>
</x-layouts.admin>
