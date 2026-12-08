<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_registration_and_login_work(): void
    {
        $this->post('/register', [
            'name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', [
            'email' => 'buyer@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_checkout_calculates_server_side_total_and_updates_dashboard(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'category' => 'Home',
            'description' => 'Test product description',
            'price' => 49.95,
            'compare_at_price' => null,
            'image' => 'https://example.com/product.jpg',
            'badge' => null,
            'rating' => 5,
            'is_featured' => false,
        ]);

        $response = $this->actingAs($user)->post('/checkout', [
            'customer_name' => 'Test Buyer',
            'email' => $user->email,
            'phone' => '1234567890',
            'address' => '12 Market Street',
            'city' => 'Test City',
            'postal_code' => '12345',
            'items' => [
                ['id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $order = $user->orders()->first();
        $this->assertNotNull($order);
        $this->assertEquals(149.85, (float) $order->subtotal);
        $this->assertEquals(149.85, (float) $order->total);
        $this->assertEquals(3, $order->items()->first()->quantity);
        $response->assertRedirect(route('order.success', $order));

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('$149.85');
    }

    public function test_admin_registration_requires_key_and_admin_routes_are_protected(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        config(['services.admin_registration_key' => null]);
        $this->post('/admin/register', [
            'name' => 'Store Admin',
            'email' => 'admin@example.com',
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
            'registration_key' => 'setup-secret',
        ])->assertSessionHasErrors([
            'registration_key' => 'Web admin registration is disabled. Create the first admin with php artisan admin:create, or set ADMIN_REGISTRATION_KEY in .env to enable invite-key registration.',
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'admin@example.com']);

        config(['services.admin_registration_key' => 'setup-secret']);
        $this->post('/admin/register', [
            'name' => 'Store Admin',
            'email' => 'admin@example.com',
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
            'registration_key' => 'wrong-key',
        ])->assertSessionHasErrors([
            'registration_key' => 'The admin invite key is incorrect. Check ADMIN_REGISTRATION_KEY in the server .env file.',
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'admin@example.com']);

        $this->post('/admin/register', [
            'name' => 'Store Admin',
            'email' => 'admin@example.com',
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
            'registration_key' => 'setup-secret',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->get('/admin/products')->assertOk()->assertSee('Products');
        $this->post('/logout')->assertRedirect('/');
        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'strong-password-123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_can_create_product_and_manage_orders_users_and_tickets(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->assertTrue($admin->is_admin);
        $this->assertTrue($admin->is_active);
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'Admin Product',
            'slug' => 'admin-product',
            'category' => 'Home',
            'description' => 'A sample product',
            'price' => 20,
            'image' => 'https://example.com/image.jpg',
            'rating' => 5,
        ]);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'New Admin Product',
            'slug' => '',
            'category' => 'Home',
            'description' => 'Added from admin',
            'price' => 25.50,
            'compare_at_price' => 30,
            'image' => 'https://example.com/new-product.jpg',
            'badge' => 'New',
            'rating' => 5,
            'is_featured' => 1,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('products', ['slug' => 'new-admin-product', 'price' => '25.50']);
        $createdProduct = Product::where('slug', 'new-admin-product')->firstOrFail();
        $this->get("/admin/products/{$createdProduct->id}/edit")->assertOk()->assertSee('Edit product');
        $this->put("/admin/products/{$createdProduct->id}", [
            'name' => 'Updated Admin Product',
            'slug' => 'updated-admin-product',
            'category' => 'Home',
            'description' => 'Updated from admin',
            'price' => 28,
            'compare_at_price' => 35,
            'image' => 'https://example.com/updated-product.jpg',
            'badge' => 'Featured',
            'rating' => 4,
        ])->assertRedirect(route('admin.products'));
        $this->assertDatabaseHas('products', ['slug' => 'updated-admin-product', 'price' => '28.00']);
        $this->get('/admin/users')->assertOk()->assertSee($customer->email);
        $this->get("/admin/users/{$customer->id}/edit")->assertOk()->assertSee('Manage');
        $this->put("/admin/users/{$customer->id}", [
            'name' => 'Updated Buyer',
            'email' => $customer->email,
            'is_active' => 0,
            'is_admin' => 0,
            'kyc_status' => 'rejected',
            'kyc_admin_note' => 'Please upload a clearer document.',
        ])->assertRedirect(route('admin.users'));
        $this->assertDatabaseHas('users', ['id' => $customer->id, 'is_active' => 0, 'kyc_status' => 'rejected']);

        $ticket = $customer->supportTickets()->create(['subject' => 'Need help', 'status' => 'open']);
        $ticket->messages()->create(['sender_id' => $customer->id, 'body' => 'My order needs help']);
        $this->actingAs($admin)->get("/admin/tickets/{$ticket->id}")->assertOk()->assertSee('My order needs help');
        $this->post("/admin/tickets/{$ticket->id}/reply", [
            'message' => 'We are looking into it.',
            'status' => 'in_progress',
        ])->assertRedirect();
        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'status' => 'in_progress']);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'OPL-ADMINTEST',
            'customer_name' => 'Updated Buyer',
            'email' => $customer->email,
            'phone' => '1234567890',
            'address' => '12 Market Street',
            'city' => 'Test City',
            'postal_code' => '12345',
            'subtotal' => 20,
            'shipping' => 0,
            'tax' => 0,
            'total' => 20,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 20,
            'quantity' => 1,
            'line_total' => 20,
        ]);
        $this->get('/admin/orders')->assertOk()->assertSee('OPL-ADMINTEST');
        $this->get("/admin/orders/{$order->id}")->assertOk()->assertSee('Admin Product');
        $this->patch("/admin/orders/{$order->id}", ['status' => 'shipped'])->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'shipped']);

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_user_can_submit_private_kyc_document_and_raise_support_ticket(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/account/kyc', [
            'document' => UploadedFile::fake()->image('identity.png'),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $user->refresh();
        $this->assertSame('pending', $user->kyc_status);
        Storage::disk('local')->assertExists($user->kyc_document_path);
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get("/admin/users/{$user->id}/kyc-document")->assertOk();

        $this->actingAs($user)->get('/account/profile')->assertOk()->assertSee('KYC verification');
        $this->post('/support/tickets', [
            'subject' => 'Question about my account',
            'message' => 'Please help me update my profile.',
        ])->assertRedirect();
        $ticket = $user->supportTickets()->first();
        $this->assertNotNull($ticket);
        $this->assertSame('Please help me update my profile.', $ticket->messages()->first()->body);
        $this->get("/support/tickets/{$ticket->id}")->assertOk()->assertSee('Question about my account');
    }
}
