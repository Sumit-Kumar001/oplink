<x-layouts.account title="My dashboard">
    <section class="dashboard-welcome">
        <p class="eyebrow">YOUR ACCOUNT</p>
        <h1>Hello, {{ Auth::user()->name }}</h1>
    </section>
    <section class="stat-grid">
        <article><span>Total purchases</span><strong>{{ $stats['orders'] }}</strong></article>
        <article><span>Items purchased</span><strong>{{ $stats['items'] }}</strong></article>
        <article><span>Total spent</span><strong>${{ number_format($stats['spent'], 2) }}</strong></article>
    </section>
    <section class="orders-section">
        <h2>Purchase history</h2>
        @if($orders->isEmpty())
            <div class="empty-orders"><p>You have not placed any orders yet.</p><a href="{{ route('store.index') }}">Start shopping</a></div>
        @else
            @foreach($orders as $order)
                <article class="order-row">
                    <div class="order-main">
                        <span class="order-status">{{ ucfirst($order->status) }}</span>
                        <strong>{{ $order->order_number }}</strong>
                        <small>{{ $order->created_at->format('d M Y, h:i A') }}</small>
                    </div>
                    <div class="order-products">
                        @foreach($order->items as $item)
                            <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                        @endforeach
                    </div>
                    <strong class="order-total">${{ number_format($order->total, 2) }}</strong>
                </article>
            @endforeach
        @endif
    </section>
</x-layouts.account>
