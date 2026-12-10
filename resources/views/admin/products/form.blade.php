@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'New product')

@section('content')
    <form class="admin-form" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="admin-cols">
            <section class="admin-card">
                <h2>Details</h2>
                <label class="form-field"><span>Name</span><input name="name" value="{{ old('name', $product->name) }}" required maxlength="160">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
                <div class="form-grid">
                    <label class="form-field"><span>SKU</span><input name="sku" value="{{ old('sku', $product->sku) }}" required maxlength="60">@error('sku')<em class="field-error">{{ $message }}</em>@enderror</label>
                    <label class="form-field"><span>URL slug (optional)</span><input name="slug" value="{{ old('slug', $product->slug) }}" maxlength="180" placeholder="auto from name">@error('slug')<em class="field-error">{{ $message }}</em>@enderror</label>
                </div>
                <label class="form-field"><span>Subtitle</span><input name="kicker" value="{{ old('kicker', $product->kicker) }}" maxlength="120" placeholder="e.g. Firm ground / Unisex"></label>
                <label class="form-field"><span>Description</span><textarea name="description" rows="6" maxlength="5000">{{ old('description', $product->description) }}</textarea></label>
                <div class="form-grid">
                    <label class="form-field"><span>Category</span>
                        <select name="category_id" required>
                            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                        </select>
                    </label>
                    <label class="form-field"><span>Brand</span>
                        <select name="brand_id">
                            <option value="">None</option>
                            @foreach ($brands as $b)<option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>@endforeach
                        </select>
                    </label>
                    <label class="form-field form-span-2"><span>Team</span>
                        <select name="team_id">
                            <option value="">None</option>
                            @foreach ($teams as $t)<option value="{{ $t->id }}" @selected(old('team_id', $product->team_id) == $t->id)>{{ $t->name }} ({{ $t->type }})</option>@endforeach
                        </select>
                    </label>
                </div>
            </section>
            <div>
                <section class="admin-card">
                    <h2>Pricing &amp; stock</h2>
                    <div class="form-grid">
                        <label class="form-field"><span>Price (USD)</span><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>@error('price')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="form-field"><span>Compare-at price</span><input type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" placeholder="for sales">@error('compare_at_price')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="form-field"><span>Stock</span><input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required>@error('stock')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="form-field"><span>Sizes (comma separated)</span><input name="sizes" value="{{ old('sizes', implode(', ', $product->sizes ?? [])) }}" placeholder="S, M, L, XL"></label>
                    </div>
                </section>
                <section class="admin-card">
                    <h2>Image</h2>
                    <img class="admin-preview" src="{{ $product->exists ? $product->imageUrl() : asset('images/categories/football-boots.png') }}" alt="">
                    <label class="form-field"><span>Upload new image (max 4 MB)</span><input type="file" name="image_upload" accept="image/*">@error('image_upload')<em class="field-error">{{ $message }}</em>@enderror</label>
                </section>
                <section class="admin-card">
                    <h2>Visibility</h2>
                    <input type="hidden" name="is_active" value="0"><label class="filter-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Live in store</label><br>
                    <input type="hidden" name="is_featured" value="0"><label class="filter-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Show in Best Sellers</label><br>
                    <input type="hidden" name="is_new" value="0"><label class="filter-check"><input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new))> Show in New Arrivals</label>
                </section>
            </div>
        </div>
        <div class="admin-form-actions">
            <a href="{{ route('admin.products.index') }}">Cancel</a>
            <button class="button button-red" type="submit">{{ $product->exists ? 'SAVE CHANGES' : 'CREATE PRODUCT' }}</button>
        </div>
    </form>
@endsection
