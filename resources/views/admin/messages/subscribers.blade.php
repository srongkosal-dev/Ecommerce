@extends('layouts.admin')

@section('title', 'Newsletter subscribers')

@section('content')
    <section class="admin-card">
        <p class="muted">{{ $subscribers->total() }} {{ Str::plural('subscriber', $subscribers->total()) }}</p>
        <table class="data-table">
            <thead><tr><th>Email</th><th>Subscribed</th></tr></thead>
            <tbody>
                @forelse ($subscribers as $subscriber)
                    <tr><td>{{ $subscriber->email }}</td><td>{{ $subscriber->created_at->format('M j, Y') }}</td></tr>
                @empty
                    <tr><td colspan="2" class="muted">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $subscribers->links() }}
    </section>
@endsection
