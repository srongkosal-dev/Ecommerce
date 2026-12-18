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

        $this->get('/')->assertSee('Best sellers')->assertSee('Cambodia Home Jersey')->assertSee('Wear the Kouprey with pride');
        $this->get('/shop?q=madrid')->assertSee('Madrid White Home Shirt')->assertDontSee('Pro Match Football');
        $this->get('/sale')->assertSee('Velocity FG Boots')->assertDontSee('Pro Match Football');
    }

    public function test_size_is_required_for_sized_products(): void
    {
        $jersey = Product::where('slug', 'cambodia-home-jersey')->first();

        $medium = $jersey->variants()->where('size', 'M')->first();

        $this->post('/cart', ['product_id' => $jersey->id])->assertSessionHasErrors('variant_id');
        $this->post('/cart', ['product_id' => $jersey->id, 'variant_id' => $medium->id, 'quantity' => 2])->assertSessionHas('success');
        $this->get('/cart')->assertSee('Size M')->assertSee('$59.98');
    }

    public function test_stock_is_tracked_per_size(): void
    {
        $jersey = Product::where('slug', 'cambodia-home-jersey')->first();
        $small = $jersey->variants()->where('size', 'S')->first();
        $small->update(['stock' => 1]);
        $jersey->syncStockFromVariants();
        $totalBefore = $jersey->fresh()->stock;

        // A sold-out size cannot be added, other sizes still can.
        $xl = $jersey->variants()->where('size', 'XL')->first();
        $xl->update(['stock' => 0]);
        $this->postJson('/cart', ['product_id' => $jersey->id, 'variant_id' => $xl->id])->assertStatus(422);

        // Asking for 3 of a size with 1 left puts only 1 in the bag.
        $this->postJson('/cart', ['product_id' => $jersey->id, 'variant_id' => $small->id, 'quantity' => 3])->assertOk()->assertJson(['count' => 1]);
        $this->actingAs(User::factory()->create())->post('/checkout', $this->checkoutData())->assertRedirect();

        $this->assertSame(0, $small->fresh()->stock);
        $this->assertSame($totalBefore - 1, $jersey->fresh()->stock);
        $order = Order::latest('id')->first();
        $this->assertSame('S', $order->items->first()->size);

        // Cancelling puts the size back in stock.
        $this->actingAs(User::where('is_admin', true)->first())
            ->put("/admin/orders/{$order->number}", ['status' => 'cancelled', 'payment_status' => 'unpaid']);
        $this->assertSame(1, $small->fresh()->stock);
    }

    public function test_filters_search_and_bag_drawer(): void
    {
        $this->get('/shop?brand[]=nike&brand[]=puma')->assertOk()->assertSee('Velocity FG Boots');
        $this->get('/category/jerseys?size[]=XXL&sort=price-asc')->assertOk()->assertSee('Size XXL');
        $this->get('/shop?price[]=under-25')->assertOk()->assertDontSee('Velocity FG Boots');

        $this->getJson('/search/suggest?q=cambodia')->assertOk()
            ->assertJsonPath('products.0.name', fn ($name) => str_contains($name, 'Cambodia'))
            ->assertJsonFragment(['name' => 'Cambodia']);

        $ball = Product::where('slug', 'pro-match-football')->first();
        $this->postJson('/cart', ['product_id' => $ball->id])->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('drawer', fn ($html) => str_contains($html, 'Pro Match Football'));
        $this->getJson('/cart/drawer')->assertOk()->assertJsonPath('count', 1);
    }

    public function test_store_settings_change_delivery_and_payments(): void
    {
        $admin = User::where('is_admin', true)->first();
        $settings = array_merge(
            collect(config('shop.defaults'))->map(fn ($v) => is_bool($v) ? (int) $v : $v)->all(),
            ['shipping_fee_phnom_penh' => 3.5, 'free_shipping_over' => 0, 'payment_aba' => 0, 'store_name' => 'Spot Shop KH'],
        );
        $this->actingAs($admin)->put('/admin/settings', $settings)->assertSessionHas('success');
        auth()->logout();

        $this->get('/')->assertSee('Spot Shop KH');
        $ball = Product::where('slug', 'pro-match-football')->first();
        $this->post('/cart', ['product_id' => $ball->id, 'quantity' => 3]);
        $this->actingAs(User::factory()->create());
        $this->get('/checkout')->assertOk()->assertSee('$3.50')->assertDontSee('ABA bank transfer');
        $this->post('/checkout', $this->checkoutData(['payment_method' => 'aba']))->assertSessionHasErrors('payment_method');
        $this->post('/checkout', $this->checkoutData())->assertRedirect();
        $this->assertSame('3.50', Order::latest('id')->first()->shipping);
    }

    public function test_customer_can_checkout_with_coupon_and_stock_is_reserved(): void
    {
        $this->actingAs(User::factory()->create());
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
        $this->actingAs(User::factory()->create());
        $boots = Product::where('slug', 'speed-pro-fg-boot')->first(); // $99
        $size = $boots->variants()->where('stock', '>', 0)->first();
        $this->post('/cart', ['product_id' => $boots->id, 'variant_id' => $size->id])->assertSessionHas('success');
        $ordersBefore = Order::count();
        $this->post('/checkout', $this->checkoutData(['shipping_zone' => 'province']))->assertRedirect();

        $this->assertSame($ordersBefore + 1, Order::count());
        $this->assertSame('0.00', Order::latest('id')->first()->shipping);
    }

    public function test_sold_out_products_cannot_be_added(): void
    {
        $tape = Product::where('slug', 'grip-sports-tape-roll')->first();
        $this->assertSame(0, $tape->stock);

        $this->postJson('/cart', ['product_id' => $tape->id])->assertStatus(422);
        $this->actingAs(User::factory()->create())->get('/checkout')->assertRedirect('/cart');
    }

    public function test_other_people_cannot_see_an_order_confirmation(): void
    {
        $order = Order::first();
        $this->get(route('checkout.success', $order))->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get(route('checkout.success', $order))->assertNotFound();
    }

    public function test_visitors_must_sign_in_to_buy_and_keep_their_bag(): void
    {
        $ball = Product::where('slug', 'pro-match-football')->first();
        $orders = Order::count();
        $stock = $ball->stock;

        // Anyone can fill a bag, but not order.
        $this->postJson('/cart', ['product_id' => $ball->id])->assertOk()->assertJson(['count' => 1]);
        $this->get('/cart')->assertSee('Sign in to buy');
        $this->post('/checkout', $this->checkoutData())->assertRedirect('/login');
        $this->assertSame([$orders, $stock], [Order::count(), $ball->fresh()->stock]);

        $this->post('/cart', ['product_id' => $ball->id, 'buy_now' => 1])->assertRedirect('/checkout');
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/login')->assertSee('Sign in to buy');
        $this->get('/register')->assertSee('Your bag is saved');

        // Signing up goes straight back to checkout with the same bag.
        $this->post('/register', [
            'name' => 'Sokha Chan', 'email' => 'sokha@example.com',
            'password' => 'goal12345', 'password_confirmation' => 'goal12345',
        ])->assertRedirect('/checkout');
        $this->get('/checkout')->assertOk()->assertSee('Pro Match Football');
        $this->post('/checkout', $this->checkoutData())->assertSessionHasNoErrors();

        $order = Order::latest('id')->first();
        $this->assertSame($orders + 1, Order::count());
        $this->assertSame(User::where('email', 'sokha@example.com')->value('id'), $order->user_id);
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
            '/admin/orders', '/admin/customers', '/admin/reviews', '/admin/messages', '/admin/subscribers',
            '/admin/brands', '/admin/teams', '/admin/banners', '/admin/banners/create', '/admin/settings',
            '/admin/products/cambodia-home-jersey/edit'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->post('/admin/products', [
            'name' => 'Khmer Spot Captain Armband', 'sku' => 'KS-ACC-9001', 'category_id' => 6,
            'price' => 6.5, 'stock' => 40, 'is_active' => 1,
        ])->assertRedirect('/admin/products/khmer-spot-captain-armband/edit');
        $this->get('/product/khmer-spot-captain-armband')->assertOk();

        // Sizes with their own stock; the total is the sum.
        $this->post('/admin/products', [
            'name' => 'Training Bib', 'sku' => 'KS-TRN-9002', 'category_id' => 5, 'price' => 4, 'is_active' => 1,
            'variants' => [['size' => 'M', 'stock' => 5], ['size' => 'L', 'stock' => 7], ['size' => '', 'stock' => 9]],
        ])->assertRedirect();
        $bib = Product::where('slug', 'training-bib')->first();
        $this->assertSame(12, $bib->stock);
        $this->assertSame(['M', 'L'], $bib->variants->pluck('size')->all());

        $this->post('/admin/brands', ['name' => 'Joma'])->assertRedirect('/admin/brands');
        $this->get('/brand/joma')->assertOk();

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
