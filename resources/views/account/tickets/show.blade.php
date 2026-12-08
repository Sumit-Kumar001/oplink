<x-layouts.account title="Ticket #{{ $ticket->id }}">
    <section class="ticket-thread">
        <div class="panel-heading"><div><p class="eyebrow">TICKET #{{ $ticket->id }} · {{ str_replace('_', ' ', ucfirst($ticket->status)) }}</p><h1>{{ $ticket->subject }}</h1></div><a href="{{ route('tickets.index') }}">Back to tickets</a></div>
        <div class="ticket-messages">
            @foreach($ticket->messages as $message)
                <article class="ticket-message {{ $message->sender->is_admin ? 'staff-message' : '' }}"><div><strong>{{ $message->sender->is_admin ? 'OPLINK Support' : $message->sender->name }}</strong><small>{{ $message->created_at->format('d M Y, h:i A') }}</small></div><p>{{ $message->body }}</p></article>
            @endforeach
        </div>
        <form class="panel-form reply-form" method="POST" action="{{ route('tickets.reply', $ticket) }}">
            @csrf
            <label>Reply to support<textarea name="message" rows="4" required maxlength="5000"></textarea></label>
            <button class="panel-button">Send reply</button>
        </form>
    </section>
</x-layouts.account>
