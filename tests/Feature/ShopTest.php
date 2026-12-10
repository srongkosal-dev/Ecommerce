<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Dara Kim',
            'email' => 'dara@example.com',
            'phone' => '012 345 678',
            'address' => 'No. 5, Street 63',
            'city' => 'Phnom Penh',
            'shipping_zone' => 'phnom-penh',
            'payment_method' => 'cod',
            'terms' => '1',
        ], $overrides);
    }

    public function test_storefront_pages_render(): void
    {
        $product = Product::where('slug', 'cambodia-home-jersey')->firstOrFail();

        foreach (['/', '/shop', '/shop?q=cambodia', '/shop?sort=price-asc&brand=nike', '/category/football-boots',
            '/team/cambodia', '/brand/adidas', '/sale', '/product/'.$product->slug, '/cart', '/about', '/help',
            '/size-guide', '/contact', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee('BEST SELLERS')->assertSee('Cambodia Home Jersey');
        $this->get('/shop?q=madrid')->assertSee('Madrid White Home Shirt')->assertDontSee('Pro Match Football');
        $this->get('/sale')->assertSee('Velocity FG Boots')->assertDontSee('Pro Match Football');
    }

    public function test_size_is_required_for_sized_products(): void
    {
        $jersey = Product::where('slug', 'cambodia-home-jersey')->first();

        $this->post('/cart', ['product_id' => $jersey->id])->assertSessionHasErrors('size');
        $this->post('/cart', ['product_id' => $jersey->id, 'size' => 'M', 'quantity' => 2])->assertSessionHas('success');
        $this->get('/cart')->assertSee('Size M')->assertSee('$59.98');
    }

    public function test_guest_can_checkout_with_coupon_and_stock_is_reserved(): void
    {
        $ball = Product::where('slug', 'pro-match-football')->first(); // $34.99, no sizes
        $stockBefore = $ball->stock;

        $this->postJson('/cart', ['product_id' => $ball->id, 'quantity' => 2])->assertOk()->assertJson(['count' => 2]);
        $this->post('/cart/coupon', ['code' => 'welcome10'])->assertSessionHas('success');

        $response = $this->post('/checkout', $this->checkoutData());

        $order = Order::latest('id')->first();
        $response->assertRedirect(route('checkout.success', $order));
        $this->assertSame('69.98', $order->subtotal);
        $this->assertSame('7.00', $order->discount);
        $this->assertSame('2.00', $order->shipping);
        $this->assertSame('64.98', $order->total);
        $this->assertSame('WELCOME10', $order->coupon_code);
        $this->assertSame($stockBefore - 2, $ball->fresh()->stock);
        $this->assertSame(1, Coupon::where('code', 'WELCOME10')->value('used_count'));

        $this->get(route('checkout.success', $order))->assertOk()->assertSee($order->number);
        $this->get('/cart')->assertSee('Your bag is empty');
    }

    public function test_free_shipping_over_threshold(): void
    {
        $boots = Product::where('slug', 'speed-pro-fg-boot')->first(); // $99
        $this->post('/cart', ['product_id' => $boots->id, 'size' => '42']);
        $this->post('/checkout', $this->checkoutData(['shipping_zone' => 'province']));

        $this->assertSame('0.00', Order::latest('id')->first()->shipping);
    }

    public function test_sold_out_products_cannot_be_added(): void
    {
        $tape = Product::where('slug', 'grip-sports-tape-roll')->first();
        $this->assertSame(0, $tape->stock);

        $this->postJson('/cart', ['product_id' => $tape->id])->assertStatus(422);
        $this->get('/checkout')->assertRedirect('/cart');
    }

    public function test_other_people_cannot_see_an_order_confirmation(): void
    {
        $order = Order::first();
        $this->get(route('checkout.success', $order))->assertNotFound();
    }

    public function test_customer_account_wishlist_review_and_cancel(): void
    {
        $this->post('/register', [
            'name' => 'Vannak Sok', 'email' => 'vannak@example.com',
            'password' => 'goal12345', 'password_confirmation' => 'goal12345',
        ])->assertRedirect('/account');
        $user = User::where('email', 'vannak@example.com')->first();

        $product = Product::where('slug', 'pro-match-football')->first();
        $this->postJson("/wishlist/{$product->slug}")->assertJson(['saved' => true]);
        $this->get('/wishlist')->assertSee('Pro Match Football');

        $this->post("/product/{$product->slug}/reviews", ['rating' => 5, 'body' => 'Great ball, true flight.'])->assertRedirect();
        $this->assertDatabaseHas('reviews', ['user_id' => $user->id, 'rating' => 5]);

        $stock = $product->fresh()->stock;
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 3]);
        $this->post('/checkout', $this->checkoutData());
        $order = $user->orders()->first();
        $this->assertSame($stock - 3, $product->fresh()->stock);

        $this->get('/account')->assertSee($order->number);
        $this->post(route('account.order.cancel', $order))->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stock, $product->fresh()->stock);
    }

    public function test_admin_area_is_protected_and_works(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::where('email', 'customer@spotshop.test')->first())->get('/admin')->assertForbidden();

        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin);
        foreach (['/admin', '/admin/products', '/admin/products/create', '/admin/categories', '/admin/coupons',
            '/admin/orders', '/admin/customers', '/admin/reviews', '/admin/messages', '/admin/subscribers'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->post('/admin/products', [
            'name' => 'Khmer Spot Captain Armband', 'sku' => 'KS-ACC-9001', 'category_id' => 6,
            'price' => 6.5, 'stock' => 40, 'sizes' => '', 'is_active' => 1,
        ])->assertRedirect('/admin/products');
        $this->get('/product/khmer-spot-captain-armband')->assertOk();

        $order = Order::where('status', 'pending')->with('items')->first();
        $item = $order->items->first();
        $before = Product::find($item->product_id)->stock;
        $this->put("/admin/orders/{$order->number}", ['status' => 'cancelled', 'payment_status' => 'unpaid'])->assertSessionHas('success');
        $this->assertSame($before + $item->quantity, Product::find($item->product_id)->stock);
    }

    public function test_contact_and_newsletter_are_saved(): void
    {
        $this->post('/contact', ['name' => 'Bopha', 'email' => 'bopha@example.com', 'subject' => 'Sizing help', 'message' => 'Which size for a 175 cm player?'])
            ->assertSessionHas('success');
        $this->post('/newsletter', ['email' => 'fan@example.com'])->assertSessionHas('newsletter');

        $this->assertDatabaseHas('contact_messages', ['email' => 'bopha@example.com']);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'fan@example.com']);
    }
}
