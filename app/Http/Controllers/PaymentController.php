<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payments\PaymentService;
use App\Services\Payments\TestGateway;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function show(Request $request, Order $order): View|RedirectResponse
    {
        abort_unless($order->isVisibleTo($request), 404);

        if (! $order->awaitsOnlinePayment()) {
            return redirect()->route('checkout.success', $order);
        }

        $current = $order->payments()->latest('id')->first();
        // The first code is made right away; a replacement only when the customer asks.
        if (! $current) {
            $current = $this->payments->start($order);
        }

        return view('checkout.pay', [
            'order' => $order,
            'payment' => $current,
            'qr' => $current?->isPayable() ? $this->svg($current->qr) : null,
            'inReview' => $order->payments()->where('status', 'review')->exists(),
            'canRetry' => $this->payments->isReady() && $order->payments()->count() < config('payments.max_attempts'),
            'testMode' => $this->payments->isTestMode(),
        ]);
    }

    /** Polled by the payment page. */
    public function status(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->isVisibleTo($request), 404);

        $reached = ! $order->awaitsOnlinePayment() || $this->payments->refreshOrder($order);
        $payment = $order->payments()->latest('id')->first();

        $state = match (true) {
            $order->payment_status === 'paid' => 'paid',
            $order->status === 'cancelled' => 'cancelled',
            $order->payments()->where('status', 'review')->exists() => 'review',
            (bool) $payment?->isPayable() => 'waiting',
            default => 'expired',
        };

        return response()->json([
            'state' => $state,
            'delayed' => ! $reached,
            'note' => $state === 'waiting' ? $payment->note : null,
            'redirect' => in_array($state, ['paid', 'cancelled'], true) ? route('checkout.success', $order) : null,
        ]);
    }

    /** Makes a fresh QR code after the old one expired. */
    public function renew(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->isVisibleTo($request), 404);

        // The old code may have been paid in its last seconds.
        $this->payments->refreshOrder($order, force: true);
        if ($order->awaitsOnlinePayment() && ! $this->payments->start($order)) {
            return redirect()->route('payment.show', $order)->with('error', 'We could not create a new QR code. Please contact us to finish your order.');
        }

        return redirect()->route('payment.show', $order);
    }

    /** Test mode only: acts as the customer's bank. */
    public function simulate(Request $request, Order $order, TestGateway $bank): RedirectResponse
    {
        abort_unless($this->payments->isTestMode() && $bank->problem() === null && $order->isVisibleTo($request), 404);

        $payment = $order->payments()->pending()->where('gateway', 'test')->latest('id')->first();
        if ($payment?->isPayable()) {
            $bank->simulatePayment($payment);
            $this->payments->refresh($payment, force: true);
        }

        return redirect()->route('payment.show', $order);
    }

    private function svg(string $text): HtmlString
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(260, 2), new SvgImageBackEnd));
        $svg = $writer->writeString($text, 'UTF-8', ErrorCorrectionLevel::M());

        return new HtmlString(preg_replace('/^<\?xml.*?\?>\s*/', '', $svg));
    }
}
