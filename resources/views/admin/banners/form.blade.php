@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit banner' : 'New banner')

@section('content')
    <form class="admin-form admin-narrow" method="post" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
        @csrf
        @if ($banner->exists) @method('PUT') @endif
        <section class="admin-card">
            <label class="form-field"><span>Small heading (optional)</span><input name="eyebrow" value="{{ old('eyebrow', $banner->eyebrow) }}" maxlength="80" placeholder="e.g. New season"></label>
            <label class="form-field"><span>Title</span><input name="title" value="{{ old('title', $banner->title) }}" required maxlength="120">@error('title')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>Text (optional)</span><input name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" maxlength="255"></label>
            <div class="form-grid">
                <label class="form-field"><span>Button text</span><input name="button_text" value="{{ old('button_text', $banner->button_text) }}" maxlength="40" placeholder="Shop now"></label>
                <label class="form-field"><span>Button link</span><input name="link" value="{{ old('link', $banner->link) }}" maxlength="255" placeholder="/category/jerseys"></label>
                <label class="form-field"><span>Text colour</span>
                    <select name="theme">
                        <option value="dark" @selected(old('theme', $banner->theme) === 'dark')>White text (for dark photos)</option>
                        <option value="light" @selected(old('theme', $banner->theme) === 'light')>Black text (for light photos)</option>
                    </select>
                </label>
                <label class="form-field"><span>Display order</span><input type="number" min="0" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" required></label>
            </div>
            @if ($banner->image)<img class="admin-preview" src="{{ $banner->imageUrl() }}" alt="">@endif
            <label class="form-field"><span>Image (wide photo, at least 1600×700, max 6 MB)</span><input type="file" name="image_upload" accept="image/*" @unless ($banner->exists) required @endunless>@error('image_upload')<em class="field-error">{{ $message }}</em>@enderror</label>
            <input type="hidden" name="is_active" value="0"><label class="filter-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active))> Live on homepage</label>
        </section>
        <div class="admin-form-actions">
            <a href="{{ route('admin.banners.index') }}">Cancel</a>
            <button class="button button-red" type="submit">SAVE BANNER</button>
        </div>
    </form>
@endsection
