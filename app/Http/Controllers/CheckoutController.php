<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $productIds = collect($validated['items'])->pluck('id')->unique();
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                abort(422, 'One or more products are no longer available.');
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'OPL-' . strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'subtotal' => 0,
                'shipping' => 0,
                'tax' => 0,
                'total' => 0,
                'payment_method' => 'No payment',
                'status' => 'confirmed',
            ]);

            foreach ($validated['items'] as $item) {
                $product = $products[(int) $item['id']];
                $quantity = (int) $item['quantity'];
                $lineTotal = round((float) $product->price * $quantity, 2);
                $subtotal = round($subtotal + $lineTotal, 2);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'shipping' => 0,
                'tax' => 0,
                'total' => $subtotal,
            ]);

            return $order;
        });

        return redirect()->route('order.success', $order)->with('success', 'Order placed successfully.');
    }

    public function success(Order $order, Request $request)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load('items');
        return view('checkout.success', compact('order'));
    }
}
