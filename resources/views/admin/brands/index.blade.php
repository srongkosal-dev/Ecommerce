@extends('layouts.admin')

@section('title', 'Brands')
@section('actions')<a class="button button-red" href="{{ route('admin.brands.create') }}">+ NEW BRAND</a>@endsection

@section('content')
    <section class="admin-card">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Store link</th><th>Products</th><th></th></tr></thead>
            <tbody>
                @forelse ($brands as $brand)
                    <tr>
                        <td><strong>{{ $brand->name }}</strong></td>
                        <td><a href="{{ route('shop.brand', $brand) }}" target="_blank">/brand/{{ $brand->slug }}</a></td>
                        <td>{{ $brand->products_count }}</td>
                        <td class="row-actions">
                            <a href="{{ route('admin.brands.edit', $brand) }}">Edit</a>
                            <form method="post" action="{{ route('admin.brands.destroy', $brand) }}" data-confirm="Delete {{ $brand->name }}? Its products stay in the store without a brand.">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">No brands yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
