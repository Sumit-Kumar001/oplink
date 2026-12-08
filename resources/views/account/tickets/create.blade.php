<x-layouts.account title="Raise a ticket">
    <section class="narrow-panel">
        <div class="panel-heading"><div><p class="eyebrow">HELP & SUPPORT</p><h1>Raise a ticket</h1></div><a href="{{ route('tickets.index') }}">Back to tickets</a></div>
        <form class="panel-form" method="POST" action="{{ route('tickets.store') }}">
            @csrf
            <label>Subject<input name="subject" value="{{ old('subject') }}" required maxlength="180"></label>
            <label>How can we help?<textarea name="message" rows="7" required maxlength="5000">{{ old('message') }}</textarea></label>
            <button class="panel-button">Send support request</button>
        </form>
    </section>
</x-layouts.account>
