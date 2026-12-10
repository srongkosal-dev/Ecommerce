@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th>Product</th><th>Rating</th><th>Review</th><th>Author</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td><a href="{{ route('product.show', $review->product) }}" target="_blank">{{ $review->product->name }}</a></td>
                        <td>@include('partials.stars', ['rating' => $review->rating])</td>
                        <td><strong>{{ $review->title }}</strong><br>{{ Str::limit($review->body, 120) }}</td>
                        <td>{{ $review->author_name }}<br><small class="muted">{{ $review->created_at->format('M j, Y') }}</small></td>
                        <td><span class="status-pill {{ $review->is_approved ? 'status-delivered' : 'status-pending' }}">{{ $review->is_approved ? 'Published' : 'Hidden' }}</span></td>
                        <td class="row-actions">
                            <form method="post" action="{{ route('admin.reviews.update', $review) }}">@csrf @method('PUT')<button type="submit">{{ $review->is_approved ? 'Hide' : 'Publish' }}</button></form>
                            <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Delete this review?">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No reviews yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $reviews->links() }}
    </section>
@endsection
