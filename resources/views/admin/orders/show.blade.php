<x-layouts.admin title="Order details">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">ORDER DETAILS</p><h1>{{ $order->order_number }}</h1></div><a class="secondary-button" href="{{ route('admin.orders') }}">Back to orders</a></div>
        <div class="detail-grid">
            <article class="panel-card"><h2>Customer & delivery</h2><p>{{ $order->customer_name }}<br>{{ $order->email }}<br>{{ $order->phone }}</p><p>{{ $order->address }}<br>{{ $order->city }}, {{ $order->postal_code }}</p></article>
            <article class="panel-card"><h2>Order status</h2><form method="POST" action="{{ route('admin.orders.update', $order) }}">@csrf @method('PATCH')<label>Status<select name="status">@foreach(['confirmed','processing','shipped','completed','cancelled'] as $status)<option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label><button class="panel-button">Save status</button></form><p>Payment method: {{ $order->payment_method }}</p></article>
        </div>
        <div class="panel-card order-lines"><h2>Items</h2>@foreach($order->items as $item)<div class="order-line"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span>${{ number_format($item->line_total, 2) }}</span></div>@endforeach
            <div class="order-line"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
            <div class="order-line"><span>Shipping</span><span>${{ number_format($order->shipping, 2) }}</span></div>
            <div class="order-line"><span>Tax</span><span>${{ number_format($order->tax, 2) }}</span></div>
            <div class="order-line total"><strong>Total</strong><strong>${{ number_format($order->total, 2) }}</strong></div>
        </div>
    </section>
</x-layouts.admin>
