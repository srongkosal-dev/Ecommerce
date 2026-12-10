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
                    <h2>Pricing</h2>
                    <div class="form-grid">
                        <label class="form-field"><span>Price (USD)</span><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>@error('price')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="form-field"><span>Compare-at price</span><input type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" placeholder="shows a sale badge">@error('compare_at_price')<em class="field-error">{{ $message }}</em>@enderror</label>
                    </div>
                </section>
                @php($variantRows = old('variants', $product->exists ? $product->variants->map(fn ($v) => ['size' => $v->size, 'stock' => $v->stock])->all() : []))
                <section class="admin-card" data-variants>
                    <h2>Sizes &amp; stock</h2>
                    <p class="admin-hint">Add one row per size with its own stock. Leave the table empty for products without sizes.</p>
                    <div class="variant-presets">
                        <span>Quick add:</span>
                        <button type="button" class="chip" data-variant-preset="S,M,L,XL,XXL">Clothing S–XXL</button>
                        <button type="button" class="chip" data-variant-preset="39,40,41,42,43,44,45">Boots 39–45</button>
                        <button type="button" class="chip" data-variant-preset="3,4,5">Balls 3–5</button>
                        <button type="button" class="chip" data-variant-preset="7,8,9,10">Gloves 7–10</button>
                    </div>
                    <table class="variant-table">
                        <thead><tr><th>Size</th><th>Stock</th><th></th></tr></thead>
                        <tbody data-variant-rows>
                            @foreach ($variantRows as $i => $row)
                                <tr>
                                    <td><input name="variants[{{ $i }}][size]" value="{{ $row['size'] ?? '' }}" maxlength="20" required></td>
                                    <td><input type="number" min="0" name="variants[{{ $i }}][stock]" value="{{ $row['stock'] ?? 0 }}"></td>
                                    <td><button type="button" class="icon-btn" data-variant-remove aria-label="Remove size">×</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <template data-variant-template>
                        <tr>
                            <td><input name="variants[__i__][size]" maxlength="20" required></td>
                            <td><input type="number" min="0" name="variants[__i__][stock]" value="10"></td>
                            <td><button type="button" class="icon-btn" data-variant-remove aria-label="Remove size">×</button></td>
                        </tr>
                    </template>
                    <button type="button" class="button button-ghost button-sm" data-variant-add>+ Add size</button>
                    <label class="form-field" data-plain-stock @if ($variantRows) hidden @endif><span>Stock (products without sizes)</span><input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}">@error('stock')<em class="field-error">{{ $message }}</em>@enderror</label>
                    <p class="admin-hint" data-total-stock @unless ($variantRows) hidden @endunless>Total stock: <b>{{ collect($variantRows)->sum('stock') }}</b></p>
                </section>
                <section class="admin-card">
                    <h2>Photos</h2>
                    @if ($product->exists && $product->images->isNotEmpty())
                        <p class="admin-hint">The first photo is the cover. Change the numbers to reorder; tick to delete.</p>
                        <div class="gallery-admin">
                            @foreach ($product->images as $image)
                                <figure>
                                    <img src="{{ $image->url() }}" alt="">
                                    <figcaption>
                                        <input type="number" min="0" name="image_order[{{ $image->id }}]" value="{{ $image->sort_order }}" aria-label="Position">
                                        <label><input type="checkbox" name="remove_images[]" value="{{ $image->id }}"> Delete</label>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @endif
                    <label class="form-field"><span>Add photos (up to 10, max 4 MB each)</span><input type="file" name="images[]" accept="image/*" multiple>
                        @error('images')<em class="field-error">{{ $message }}</em>@enderror
                        @error('images.*')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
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
