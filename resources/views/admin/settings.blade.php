@extends('layouts.admin')

@section('title', 'Store settings')

@section('content')
    <form class="admin-form" method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')
        <div class="settings-grid">
            @foreach ($groups as $group => $fields)
                <section class="admin-card">
                    <h2>{{ $group }}</h2>
                    @foreach ($fields as $key => [$label, $type])
                        @if ($type === 'bool')
                            <input type="hidden" name="{{ $key }}" value="0">
                            <label class="filter-check"><input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, setting($key)))> {{ $label }}</label>
                            @error($key)<em class="field-error">{{ $message }}</em>@enderror
                        @else
                            <label class="form-field"><span>{{ $label }}</span>
                                <input type="{{ $type }}" name="{{ $key }}" value="{{ old($key, setting($key)) }}" @if ($type === 'number') step="0.01" min="0" required @endif>
                                @error($key)<em class="field-error">{{ $message }}</em>@enderror
                            </label>
                        @endif
                    @endforeach
                </section>
            @endforeach
        </div>
        <div class="admin-form-actions">
            <button class="button button-red" type="submit">SAVE SETTINGS</button>
        </div>
    </form>
@endsection
