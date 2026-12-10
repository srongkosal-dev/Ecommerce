@extends('layouts.admin')

@section('title', $team->exists ? 'Edit team' : 'New team')

@section('content')
    <form class="admin-form admin-narrow" method="post" enctype="multipart/form-data" action="{{ $team->exists ? route('admin.teams.update', $team) : route('admin.teams.store') }}">
        @csrf
        @if ($team->exists) @method('PUT') @endif
        <section class="admin-card">
            <label class="form-field"><span>Name</span><input name="name" value="{{ old('name', $team->name) }}" required maxlength="100">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
            <div class="form-grid">
                <label class="form-field"><span>Type</span>
                    <select name="type">
                        <option value="national" @selected(old('type', $team->type) === 'national')>National team</option>
                        <option value="club" @selected(old('type', $team->type) === 'club')>Club</option>
                    </select>
                </label>
                <label class="form-field"><span>Display order</span><input type="number" min="0" name="sort_order" value="{{ old('sort_order', $team->sort_order) }}" required></label>
            </div>
            <label class="form-field"><span>URL slug (optional)</span><input name="slug" value="{{ old('slug', $team->slug) }}" maxlength="120" placeholder="auto from name">@error('slug')<em class="field-error">{{ $message }}</em>@enderror</label>
            @if ($team->logo)<img class="admin-preview admin-preview-logo" src="{{ $team->logoUrl() }}" alt="">@endif
            <label class="form-field"><span>Crest / logo (PNG, max 2 MB)</span><input type="file" name="logo_upload" accept="image/*">@error('logo_upload')<em class="field-error">{{ $message }}</em>@enderror</label>
        </section>
        <div class="admin-form-actions">
            <a href="{{ route('admin.teams.index') }}">Cancel</a>
            <button class="button button-red" type="submit">SAVE TEAM</button>
        </div>
    </form>
@endsection
