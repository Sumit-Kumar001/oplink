<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order confirmed — OPLINK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="success-page">
    <span class="success-icon">✓</span>
    <p class="eyebrow">ORDER CONFIRMED</p>
    <h1>Thank you, {{ $order->customer_name }}</h1>
    <p>Your order <strong>{{ $order->order_number }}</strong> has been placed successfully.</p>
    <div class="success-total"><span>Order total</span><strong>${{ number_format($order->total, 2) }}</strong></div>
    <div class="success-actions">
        <a href="{{ route('dashboard') }}">View my dashboard</a>
        <a href="{{ route('store.index') }}">Continue shopping</a>
    </div>
</main>
<script>localStorage.removeItem('oplink-cart');</script>
</body>
</html>
