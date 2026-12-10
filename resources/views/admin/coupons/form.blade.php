@extends('layouts.admin')

@section('title', $coupon->exists ? 'Edit coupon' : 'New coupon')

@section('content')
    <form class="admin-form admin-card admin-narrow" method="post" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
        @csrf
        @if ($coupon->exists) @method('PUT') @endif
        <label class="form-field"><span>Code</span><input name="code" value="{{ old('code', $coupon->code) }}" required maxlength="40" style="text-transform:uppercase">@error('code')<em class="field-error">{{ $message }}</em>@enderror</label>
        <div class="form-grid">
            <label class="form-field"><span>Type</span>
                <select name="type"><option value="percent" @selected(old('type', $coupon->type) === 'percent')>Percent off</option><option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Fixed amount off</option></select>
            </label>
            <label class="form-field"><span>Value</span><input type="number" step="0.01" min="0.01" name="value" value="{{ old('value', $coupon->value) }}" required>@error('value')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>Minimum spend (USD)</span><input type="number" step="0.01" min="0" name="min_subtotal" value="{{ old('min_subtotal', $coupon->min_subtotal) }}"></label>
            <label class="form-field"><span>Max uses (blank = unlimited)</span><input type="number" min="1" name="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}"></label>
            <label class="form-field"><span>Expires (optional)</span><input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}"></label>
        </div>
        <label class="filter-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active))> Active</label>
        <div class="admin-form-actions">
            <a href="{{ route('admin.coupons.index') }}">Cancel</a>
            <button class="button button-red" type="submit">SAVE</button>
        </div>
    </form>
@endsection
