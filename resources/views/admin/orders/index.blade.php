<x-layouts.admin title="Orders">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">SALES</p><h1>All orders</h1></div></div>
        <div class="table-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Payment</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
        @forelse($orders as $order)
            <tr><td>{{ $order->order_number }}</td><td>{{ $order->customer_name }}<small>{{ $order->email }}</small></td><td>{{ $order->created_at->format('d M Y') }}</td><td>{{ $order->payment_method }}</td><td><span class="status-pill">{{ ucfirst($order->status) }}</span></td><td>${{ number_format($order->total, 2) }}</td><td><a href="{{ route('admin.orders.show', $order) }}">View</a></td></tr>
        @empty<tr><td colspan="7">No orders have been placed.</td></tr>@endforelse
        </tbody></table></div>
        {{ $orders->links() }}
    </section>
</x-layouts.admin>
