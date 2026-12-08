<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'orders' => Order::count(),
                'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
                'users' => User::where('is_admin', false)->count(),
                'products' => Product::count(),
                'pending_kyc' => User::where('kyc_status', 'pending')->count(),
                'open_tickets' => SupportTicket::where('status', 'open')->count(),
            ],
            'recentOrders' => Order::with('user')->latest()->take(8)->get(),
        ]);
    }

    public function orders(): View
    {
        return view('admin.orders.index', ['orders' => Order::with('user')->latest()->paginate(20)]);
    }

    public function showOrder(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load(['user', 'items'])]);
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['confirmed', 'processing', 'shipped', 'completed', 'cancelled'])],
        ]);
        $order->update($validated);

        return back()->with('success', 'Order status updated.');
    }

    public function products(): View
    {
        return view('admin.products.index', ['products' => Product::latest()->paginate(20)]);
    }

    public function createProduct(): View
    {
        return view('admin.products.form', ['product' => new Product(), 'editing' => false]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        Product::create($this->validateProduct($request));

        return redirect()->route('admin.products')->with('success', 'Product added.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.products.form', compact('product') + ['editing' => true]);
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validateProduct($request, $product));

        return redirect()->route('admin.products')->with('success', 'Product updated.');
    }

    public function users(Request $request): View
    {
        $users = User::query()->withCount('orders')->latest();
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $users->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        return view('admin.users.index', ['users' => $users->paginate(20)->withQueryString()]);
    }

    public function editUser(User $user): View
    {
        return view('admin.users.edit', ['user' => $user->loadCount('orders')]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'is_active' => ['required', 'boolean'],
            'is_admin' => ['required', 'boolean'],
            'kyc_status' => ['required', Rule::in(['not_submitted', 'pending', 'approved', 'rejected'])],
            'kyc_admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($user->is($request->user()) && (!$validated['is_active'] || !$validated['is_admin'])) {
            return back()->withErrors(['is_active' => 'You cannot deactivate or remove your own administrator access.'])->withInput();
        }

        if ($user->is_admin && (!$validated['is_admin'] || !$validated['is_active'])) {
            $otherActiveAdmins = User::where('is_admin', true)->where('is_active', true)->where('id', '!=', $user->id)->exists();
            if (!$otherActiveAdmins) {
                return back()->withErrors(['is_admin' => 'At least one active administrator must remain.'])->withInput();
            }
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'User account updated.');
    }

    public function kycDocument(User $user)
    {
        abort_unless($user->kyc_document_path && Storage::disk('local')->exists($user->kyc_document_path), 404);

        return Storage::disk('local')->download($user->kyc_document_path);
    }

    public function tickets(): View
    {
        return view('admin.tickets.index', ['tickets' => SupportTicket::with('user')->withCount('messages')->latest()->paginate(20)]);
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price', 'max:99999999'],
            'image' => ['required', 'url', 'max:2048'],
            'badge' => ['nullable', 'string', 'max:50'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?: \Illuminate\Support\Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
