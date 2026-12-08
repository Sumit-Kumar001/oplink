<x-layouts.admin title="Overview">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">STORE PERFORMANCE</p><h1>Dashboard</h1></div></div>
        <div class="admin-stat-grid">
            <article><span>Total orders</span><strong>{{ number_format($stats['orders']) }}</strong></article>
            <article><span>Order revenue</span><strong>${{ number_format($stats['revenue'], 2) }}</strong></article>
            <article><span>Customer accounts</span><strong>{{ number_format($stats['users']) }}</strong></article>
            <article><span>Products</span><strong>{{ number_format($stats['products']) }}</strong></article>
            <article><span>KYC reviews</span><strong>{{ number_format($stats['pending_kyc']) }}</strong></article>
            <article><span>Open tickets</span><strong>{{ number_format($stats['open_tickets']) }}</strong></article>
        </div>
        <div class="panel-section-heading"><h2>Recent orders</h2><a href="{{ route('admin.orders') }}">All orders →</a></div>
        <div class="table-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
        @forelse($recentOrders as $order)
            <tr><td>{{ $order->order_number }}</td><td>{{ $order->customer_name }}</td><td>{{ $order->created_at->format('d M Y') }}</td><td><span class="status-pill">{{ ucfirst($order->status) }}</span></td><td>${{ number_format($order->total, 2) }}</td><td><a href="{{ route('admin.orders.show', $order) }}">Details</a></td></tr>
        @empty<tr><td colspan="6">No orders yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</x-layouts.admin>
