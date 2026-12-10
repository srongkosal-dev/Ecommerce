@extends('layouts.admin')

@section('title', $category->exists ? 'Edit category' : 'New category')

@section('content')
    <form class="admin-form admin-card admin-narrow" method="post" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <label class="form-field"><span>Name</span><input name="name" value="{{ old('name', $category->name) }}" required maxlength="100">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
        <div class="form-grid">
            <label class="form-field"><span>URL slug (optional)</span><input name="slug" value="{{ old('slug', $category->slug) }}">@error('slug')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>Sort order</span><input type="number" min="0" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" required></label>
        </div>
        <label class="form-field"><span>Tagline</span><input name="tagline" value="{{ old('tagline', $category->tagline) }}" maxlength="120"></label>
        <label class="form-field"><span>Description</span><textarea name="description" rows="3" maxlength="1000">{{ old('description', $category->description) }}</textarea></label>
        @if ($category->exists)<img class="admin-preview" src="{{ $category->imageUrl() }}" alt="">@endif
        <label class="form-field"><span>Image</span><input type="file" name="image_upload" accept="image/*">@error('image_upload')<em class="field-error">{{ $message }}</em>@enderror</label>
        <div class="admin-form-actions">
            <a href="{{ route('admin.categories.index') }}">Cancel</a>
            <button class="button button-red" type="submit">SAVE</button>
        </div>
    </form>
@endsection
