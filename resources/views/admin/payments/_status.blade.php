<span class="status-pill status-{{ ['paid' => 'paid', 'review' => 'cancelled'][$payment->status] ?? 'unpaid' }}">{{ $payment->statusLabel() }}</span>
@if ($payment->gateway === 'test')<span class="status-pill">TEST</span>@endif
@if ($payment->note)<br><small>{{ $payment->note }}</small>@endif
