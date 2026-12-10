@extends('layouts.admin')

@section('title', 'Homepage banners')
@section('actions')<a class="button button-red" href="{{ route('admin.banners.create') }}">+ NEW BANNER</a>@endsection

@section('content')
    <p class="admin-hint">These slides rotate at the top of the homepage, in display order. Only live banners are shown.</p>
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th></th><th>Banner</th><th>Button</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($banners as $banner)
                    <tr>
                        <td><img class="admin-thumb admin-thumb-wide" src="{{ $banner->imageUrl() }}" alt=""></td>
                        <td><small class="muted">{{ $banner->eyebrow }}</small><br><strong>{{ $banner->title }}</strong></td>
                        <td>{{ $banner->button_text }}@if ($banner->link)<br><small class="muted">{{ $banner->link }}</small>@endif</td>
                        <td>{{ $banner->sort_order }}</td>
                        <td>{{ $banner->is_active ? 'Live' : 'Hidden' }}</td>
                        <td class="row-actions">
                            <a href="{{ route('admin.banners.edit', $banner) }}">Edit</a>
                            <form method="post" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Delete this banner?">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No banners yet. The homepage shows a simple welcome header until you add one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
