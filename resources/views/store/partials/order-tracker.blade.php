@if ($order->status === 'cancelled')
    <p class="status status-cancelled">This order was cancelled</p>
@else
    @php($step = $order->statusStep())
    <ol class="tracker" aria-label="Order progress">
        @foreach (['Placed', 'Processing', 'Shipped', 'Delivered'] as $i => $label)
            <li @class(['is-done' => $i <= $step, 'is-current' => $i === $step])>
                <span>@if ($i <= $step)<x-icon name="check" :size="16" :stroke="2.5" />@endif</span>
                {{ $label }}
            </li>
        @endforeach
    </ol>
@endif
