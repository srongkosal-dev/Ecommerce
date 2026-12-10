@extends('layouts.admin')

@section('title', 'Coupons')
@section('actions')<a class="button button-red" href="{{ route('admin.coupons.create') }}">+ NEW COUPON</a>@endsection

@section('content')
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th>Code</th><th>Discount</th><th>Min. spend</th><th>Used</th><th>Expires</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($coupons as $coupon)
                    <tr>
                        <td><strong>{{ $coupon->code }}</strong></td>
                        <td>{{ $coupon->label() }}</td>
                        <td>${{ number_format((float) $coupon->min_subtotal, 2) }}</td>
                        <td>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                        <td>{{ $coupon->expires_at?->format('M j, Y') ?? 'Never' }}</td>
                        <td>@php($problem = $coupon->problemFor(PHP_FLOAT_MAX))<span class="status-pill {{ $problem ? 'status-cancelled' : 'status-delivered' }}">{{ $problem ? 'Inactive' : 'Active' }}</span></td>
                        <td class="row-actions">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}">Edit</a>
                            <form method="post" action="{{ route('admin.coupons.destroy', $coupon) }}" data-confirm="Delete coupon {{ $coupon->code }}?">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No coupons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
