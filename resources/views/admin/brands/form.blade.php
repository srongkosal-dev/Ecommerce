@extends('layouts.admin')

@section('title', $brand->exists ? 'Edit brand' : 'New brand')

@section('content')
    <form class="admin-form admin-narrow" method="post" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
        @csrf
        @if ($brand->exists) @method('PUT') @endif
        <section class="admin-card">
            <label class="form-field"><span>Name</span><input name="name" value="{{ old('name', $brand->name) }}" required maxlength="80">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>URL slug (optional)</span><input name="slug" value="{{ old('slug', $brand->slug) }}" maxlength="100" placeholder="auto from name">@error('slug')<em class="field-error">{{ $message }}</em>@enderror</label>
        </section>
        <div class="admin-form-actions">
            <a href="{{ route('admin.brands.index') }}">Cancel</a>
            <button class="button button-red" type="submit">SAVE BRAND</button>
        </div>
    </form>
@endsection
