<?php

namespace Tests\Feature;

use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\Payments\Khqr;
use App\Services\Payments\PaymentService;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        config(['payments.mode' => 'test']);
        Http::preventStrayRequests();
    }

    private function placeOrder(string $method = 'khqr'): Order
    {
        if (! auth()->check()) {
            $this->actingAs(User::factory()->create());
        }
        $ball = Product::where('slug', 'pro-match-football')->firstOrFail();
        $this->post('/cart', ['product_id' => $ball->id, 'quantity' => 1])->assertSessionHas('success');
        $this->post('/checkout', [
            'name' => 'Dara Kim', 'email' => 'dara@example.com', 'phone' => '012 345 678',
            'address' => 'No. 5, Street 63', 'city' => 'Phnom Penh', 'shipping_zone' => 'phnom-penh',
            'payment_method' => $method, 'terms' => '1',
        ])->assertSessionHasNoErrors();

        return Order::latest('id')->firstOrFail();
    }

    private function goLive(array $extra = []): void
    {
        config(array_merge([
            'payments.mode' => 'live',
            'payments.bakong.account_id' => 'spot_shop@devb',
            'payments.bakong.token' => 'fake-token',
        ], $extra));
    }

    private function bankPaid(Payment $payment, array $overrides = []): array
    {
        return ['responseCode' => 0, 'responseMessage' => 'Getting transaction successfully.', 'errorCode' => null, 'data' => array_merge([
            'hash' => hash('sha256', $payment->qr_md5), 'fromAccountId' => 'dara@aclb', 'toAccountId' => 'spot_shop@devb',
            'currency' => 'USD', 'amount' => (float) $payment->amount, 'description' => '',
            'createdDateMs' => 1605774370608.0, 'acknowledgedDateMs' => 1605774422421.0,
        ], $overrides)];
    }

    /** A live order with its QR code made and the bank answering with $reply. */
    private function liveOrder(callable $reply): array
    {
        $this->goLive();
        $order = $this->placeOrder();
        $this->get(route('payment.show', $order))->assertOk();
        $payment = $order->payments()->firstOrFail();
        Http::fake(['api-bakong.nbc.gov.kh/*' => $reply($payment)]);

        return [$order, $payment];
    }

    public function test_crc_and_md5_match_published_khqr_examples(): void
    {
        $this->assertSame('29B1', Khqr::crc('123456789'));

        $qr = '00020101021229180014jonhsmith@nbcq52045999530311654035005802KH5910Jonh Smith6010PHNOM PENH99170013173949577872263046894';
        $this->assertSame(substr($qr, -4), Khqr::crc(substr($qr, 0, -4)));
        $this->assertSame('b1c250304b8594e4c6b53dd44791b57a', md5($qr));
    }

    public function test_dynamic_khqr_has_the_documented_layout(): void
    {
        $created = Carbon::createFromTimestampMs(1727340564907);
        $merchant = ['account_id' => 'john_smith@devb', 'merchant_name' => 'John Smith', 'merchant_city' => 'Phnom Penh'];
        $qr = Khqr::dynamic($merchant, 50.5, 'USD', 'KS-1', $created, $created->copy()->addMinute());

        $this->assertStringStartsWith(
            '00020101021229190015john_smith@devb520459995303840540550.505802KH5910John Smith6010Phnom Penh'
            .'62080104KS-199340013172734056490701131727340624907'.'6304', $qr);
        $this->assertSame(Khqr::crc(substr($qr, 0, -4)), substr($qr, -4));

        $corporate = Khqr::dynamic($merchant + ['merchant_id' => '123456', 'acquiring_bank' => 'Dev Bank'], 1, 'USD', 'KS-1', $created, $created);
        $this->assertStringContainsString('30410015john_smith@devb01061234560208Dev Bank5204', $corporate);
    }

    public function test_customer_pays_by_khqr_and_order_is_confirmed(): void
    {
        Mail::fake();
        $order = $this->placeOrder();

        // No confirmation before the money arrives.
        Mail::assertNothingSent();
        $this->get(route('checkout.success', $order))->assertRedirect(route('payment.show', $order));
        $this->get(route('payment.show', $order))->assertOk()->assertSee('Scan to pay')->assertSee('Test mode')->assertSee('<svg', false);
        $this->get(route('payment.show', $order));
        $this->assertSame(1, $order->payments()->count()); // reload keeps the same code
        $this->getJson(route('payment.status', $order))->assertOk()->assertJson(['state' => 'waiting', 'redirect' => null]);

        $this->post(route('payment.simulate', $order))->assertRedirect();

        $order->refresh();
        $this->assertSame(['paid', 'processing'], [$order->payment_status, $order->status]);
        $this->getJson(route('payment.status', $order))->assertJson(['state' => 'paid', 'redirect' => route('checkout.success', $order)]);
        $this->get(route('checkout.success', $order))->assertOk()->assertSee('Thank you');
        Mail::assertSent(OrderPlaced::class, 1);
    }

    public function test_other_visitors_cannot_see_or_pay_an_order(): void
    {
        $order = $this->placeOrder();
        auth()->logout();

        $this->get(route('payment.show', $order))->assertRedirect('/login');
        $this->getJson(route('payment.status', $order))->assertUnauthorized();

        $this->actingAs(User::factory()->create());
        $this->get(route('payment.show', $order))->assertNotFound();
        $this->getJson(route('payment.status', $order))->assertNotFound();
        $this->post(route('payment.simulate', $order))->assertNotFound();
        $this->post(route('payment.renew', $order))->assertNotFound();
    }

    public function test_live_payment_is_confirmed_by_bakong(): void
    {
        [$order, $payment] = $this->liveOrder(fn ($p) => Http::response($this->bankPaid($p)));

        $this->getJson(route('payment.status', $order))->assertJson(['state' => 'paid']);

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame('dara@aclb', $payment->fresh()->payer_account);
        Http::assertSent(fn ($r) => $r->url() === 'https://api-bakong.nbc.gov.kh/v1/check_transaction_by_md5'
            && $r['md5'] === md5($payment->qr) && $r->hasHeader('Authorization', 'Bearer fake-token'));
    }

    public function test_wrong_amount_currency_or_account_is_never_accepted(): void
    {
        foreach ([['amount' => 0.01], ['currency' => 'KHR'], ['toAccountId' => 'someone@else']] as $wrong) {
            Http::swap(new Factory);
            [$order, $payment] = $this->liveOrder(fn ($p) => Http::response($this->bankPaid($p, $wrong)));

            $this->getJson(route('payment.status', $order))->assertJson(['state' => 'review']);
            $this->assertSame('unpaid', $order->fresh()->payment_status);
            $this->assertSame('review', $payment->fresh()->status);
            $this->assertNotNull($payment->fresh()->note);
            $this->get(route('payment.show', $order))->assertSee('We are checking your payment')->assertDontSee('data-khqr', false);
        }
    }

    public function test_one_transfer_cannot_pay_two_orders(): void
    {
        $this->goLive();
        $orders = [$this->placeOrder(), $this->placeOrder()];
        foreach ($orders as $order) {
            $this->get(route('payment.show', $order));
        }
        Http::fake(['*' => Http::response($this->bankPaid($orders[0]->payments()->first(), ['hash' => 'same-hash']))]);

        $this->getJson(route('payment.status', $orders[0]))->assertJson(['state' => 'paid']);
        $this->getJson(route('payment.status', $orders[1]))->assertJson(['state' => 'review']);
        $this->assertSame('unpaid', $orders[1]->fresh()->payment_status);
    }

    public function test_bank_errors_never_mark_paid_or_cancel(): void
    {
        [$order, $payment] = $this->liveOrder(fn () => Http::response(['responseCode' => 1, 'errorCode' => 6, 'data' => null], 401));

        $this->getJson(route('payment.status', $order))->assertJson(['state' => 'waiting', 'delayed' => true]);
        $this->travel(3)->hours();
        Cache::flush();
        $this->artisan('payments:sync')->assertSuccessful();

        $this->assertSame(['unpaid', 'pending'], [$order->fresh()->payment_status, $order->fresh()->status]);
        $this->assertSame('pending', $payment->fresh()->status);

        $this->actingAs(User::where('is_admin', true)->first())->get('/admin/payments')->assertOk()->assertSee('refused the token');
    }

    public function test_unpaid_orders_are_cancelled_and_stock_and_coupon_released(): void
    {
        $ball = Product::where('slug', 'pro-match-football')->first();
        $stock = $ball->stock;
        $coupon = Coupon::create(['code' => 'PAYTEST', 'type' => 'fixed', 'value' => 1, 'is_active' => true]);
        $this->post('/cart', ['product_id' => $ball->id, 'quantity' => 1]);
        $this->post('/cart/coupon', ['code' => 'PAYTEST']);
        $order = $this->placeOrder(); // adds one more
        $this->assertSame([$stock - 2, 1], [$ball->fresh()->stock, $coupon->fresh()->used_count]);
        $this->get(route('payment.show', $order));

        $this->travel(16)->minutes();
        $this->artisan('payments:sync');
        $this->assertSame('pending', $order->fresh()->status); // still inside the grace time

        $this->travel(10)->minutes();
        $this->artisan('payments:sync');
        $this->artisan('payments:sync');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame([$stock, 0], [$ball->fresh()->stock, $coupon->fresh()->used_count]);
        $this->get(route('checkout.success', $order))->assertOk()->assertSee('This order was cancelled');
    }

    public function test_expired_code_can_be_replaced_and_late_payment_still_counts(): void
    {
        $order = $this->placeOrder();
        $this->get(route('payment.show', $order));
        $first = $order->payments()->first();

        $this->travel(16)->minutes();
        $this->getJson(route('payment.status', $order))->assertJson(['state' => 'expired']);
        $this->post(route('payment.renew', $order))->assertRedirect(route('payment.show', $order));
        $this->assertSame(2, $order->payments()->count());
        $this->get(route('payment.show', $order))->assertSee('<svg', false);

        // The bank reports the first code as paid after all.
        Cache::put('payments.test.'.$first->qr_md5, (float) $first->amount, 600);
        $this->travel(5)->seconds();
        $this->getJson(route('payment.status', $order))->assertJson(['state' => 'paid']);
    }

    public function test_payment_after_cancelling_is_flagged_for_refund(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $order = $this->placeOrder();
        $this->get(route('payment.show', $order));
        $payment = $order->payments()->first();
        $this->post(route('account.order.cancel', $order))->assertSessionHas('success');

        Cache::put('payments.test.'.$payment->qr_md5, (float) $payment->amount, 600);
        $this->travel(5)->seconds();
        $this->artisan('payments:sync');

        $this->assertSame(['cancelled', 'paid'], [$order->fresh()->status, $order->fresh()->payment_status]);
        $this->assertSame('review', $payment->fresh()->status);
        $this->actingAs(User::where('is_admin', true)->first());
        $this->get('/admin/payments?status=review')->assertSee('Refund the customer')->assertSee($order->number);
        $this->post(route('admin.payments.handled', $payment))->assertSessionHas('success');
        $this->assertSame('handled', $payment->fresh()->status);
    }

    public function test_customer_cannot_cancel_an_order_they_just_paid(): void
    {
        $this->actingAs(User::factory()->create());
        $order = $this->placeOrder();
        $this->get(route('payment.show', $order));
        $payment = $order->payments()->first();
        Cache::put('payments.test.'.$payment->qr_md5, (float) $payment->amount, 600);

        $this->post(route('account.order.cancel', $order))->assertSessionHas('error');
        $this->assertSame(['processing', 'paid'], [$order->fresh()->status, $order->fresh()->payment_status]);
    }

    public function test_khqr_is_only_offered_when_it_works(): void
    {
        $label = Order::PAYMENT_METHODS['khqr'];
        $this->assertContains($label, Order::paymentMethods());

        config(['payments.mode' => 'live', 'payments.bakong.token' => null, 'payments.bakong.account_id' => null]);
        $this->assertNotContains($label, Order::paymentMethods());

        $expired = 'x.'.base64_encode(json_encode(['exp' => now()->subDay()->timestamp])).'.x';
        $this->goLive(['payments.bakong.token' => $expired]);
        $this->assertNotContains($label, Order::paymentMethods());

        // Test mode must never be reachable on a public site.
        config(['payments.mode' => 'test']);
        $order = $this->placeOrder();
        $this->app['env'] = 'production';
        $this->assertFalse(app(PaymentService::class)->isReady());
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post(route('payment.simulate', $order))->assertNotFound();
        $this->app['env'] = 'testing';
    }

    public function test_simulation_is_blocked_in_live_mode(): void
    {
        $this->goLive();
        $order = $this->placeOrder();
        $this->get(route('payment.show', $order))->assertDontSee('Simulate payment')->assertDontSee('Test mode');
        $this->post(route('payment.simulate', $order))->assertNotFound();
        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_admin_tools(): void
    {
        $order = $this->placeOrder();
        $this->get(route('payment.show', $order));
        $payment = $order->payments()->first();

        auth()->logout();
        $this->get('/admin/payments')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/payments')->assertForbidden();

        $this->actingAs(User::where('is_admin', true)->first());
        $this->post(route('admin.payments.check', $payment))->assertSessionHas('error');
        Cache::put('payments.test.'.$payment->qr_md5, (float) $payment->amount, 600);
        $this->post(route('admin.payments.check', $payment))->assertSessionHas('success');
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('KHQR payments')->assertSee('customer@test');

        // An old browser tab cannot undo a confirmed payment.
        $this->put(route('admin.orders.update', $order), ['status' => 'pending', 'payment_status' => 'unpaid'])->assertSessionHas('error');
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->put(route('admin.orders.update', $order), ['status' => 'cancelled', 'payment_status' => 'refunded'])->assertSessionHas('success');
        $this->assertSame(['cancelled', 'refunded'], [$order->fresh()->status, $order->fresh()->payment_status]);
    }
}
