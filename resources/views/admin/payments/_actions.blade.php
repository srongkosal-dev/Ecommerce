@if ($payment->status === 'pending')
    <form method="post" action="{{ route('admin.payments.check', $payment) }}">@csrf<button class="button button-dark" type="submit">CHECK NOW</button></form>
@elseif ($payment->status === 'review')
    <form method="post" action="{{ route('admin.payments.handled', $payment) }}">@csrf<button class="button button-dark" type="submit">MARK HANDLED</button></form>
@endif
