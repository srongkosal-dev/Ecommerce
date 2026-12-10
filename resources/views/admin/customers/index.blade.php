@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
    <form class="admin-filters" method="get">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or email">
        <button class="button button-dark" type="submit">SEARCH</button>
    </form>
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th></tr></thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td><strong>{{ $customer->name }}</strong> @if ($customer->is_admin)<span class="status-pill">Admin</span>@endif</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?? '–' }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>${{ number_format((float) $customer->spent, 2) }}</td>
                        <td>{{ $customer->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $customers->links() }}
    </section>
@endsection
