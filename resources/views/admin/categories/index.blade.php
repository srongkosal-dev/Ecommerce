@extends('layouts.admin')

@section('title', 'Categories')
@section('actions')<a class="button button-red" href="{{ route('admin.categories.create') }}">+ NEW CATEGORY</a>@endsection

@section('content')
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th></th><th>Name</th><th>Tagline</th><th>Products</th><th>Order</th><th></th></tr></thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td><img class="admin-thumb" src="{{ $category->imageUrl() }}" alt=""></td>
                        <td><strong>{{ $category->name }}</strong><br><small class="muted">/category/{{ $category->slug }}</small></td>
                        <td>{{ $category->tagline }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td class="row-actions">
                            <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category?">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
