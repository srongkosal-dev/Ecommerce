@extends('layouts.admin')

@section('title', 'Payments')

@section('content')
    @if ($problem)
        <div class="flash flash-error"><span><strong>KHQR payments are off.</strong> {{ $problem }}</span></div>
    @elseif ($testMode)
        <div class="flash flash-error"><span><strong>Test mode.</strong> No real money moves. The README explains how to go live.</span></div>
    @endif
    @if ($lastError)
        <div class="flash flash-error"><span><strong>Bank connection problem.</strong> {{ $lastError }}</span></div>
    @endif
    @if ($tokenExpires?->isFuture() && $tokenExpires->lt(now()->addDays(14)))
        <div class="flash flash-error"><span>The Bakong token expires on <strong>{{ $tokenExpires->format('M j, Y') }}</strong>. Renew it before then or KHQR payments will stop.</span></div>
    @endif

    <section class="admin-card">
        <h2>Received by KHQR</h2>
        <p>Today <strong>{{ money($received['today']) }}</strong> · This month <strong>{{ money($received['month']) }}</strong> <span class="muted">(test payments not counted)</span></p>
    </section>

    <nav class="admin-tabs" aria-label="Filter by status">
        <a href="{{ route('admin.payments.index') }}" @class(['is-active' => ! $status])>All <b>{{ $counts->sum() }}</b></a>
        @foreach (\App\Models\Payment::STATUSES as $key => $label)
            <a href="{{ route('admin.payments.index', ['status' => $key]) }}" @class(['is-active' => $status === $key])>{{ $label }} <b>{{ $counts[$key] ?? 0 }}</b></a>
        @endforeach
    </nav>
    <form class="admin-filters" method="get">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Order number, customer, bank account or transaction">
        <button class="button button-dark" type="submit">SEARCH</button>
    </form>
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th>Order</th><th>Created</th><th>Amount</th><th>Status</th><th>Paid by</th><th>Transaction</th><th></th></tr></thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $payment->order) }}"><strong>{{ $payment->order->number }}</strong></a><br><small class="muted">{{ $payment->order->customer_name }}</small></td>
                        <td>{{ $payment->created_at->format('M j, H:i') }}</td>
                        <td>{{ money($payment->amount) }}</td>
                        <td>@include('admin.payments._status')</td>
                        <td>{{ $payment->payer_account ?? '–' }}@if ($payment->paid_at)<br><small class="muted">{{ $payment->paid_at->format('M j, H:i') }}</small>@endif</td>
                        <td><small title="{{ $payment->transaction_hash }}">{{ $payment->transaction_hash ? Str::limit($payment->transaction_hash, 14) : '–' }}</small></td>
                        <td>@include('admin.payments._actions')</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $payments->links() }}
    </section>
@endsection
