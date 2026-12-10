@php($flashes = array_filter(['success' => session('success'), 'error' => session('error')]))
@if ($flashes || $errors->has('cart'))
    <div class="flash-stack page-width" role="status" aria-live="polite">
        @foreach ($flashes as $type => $message)
            <div class="flash flash-{{ $type }}" data-flash>
                <span>{{ $message }}</span>
                <button type="button" aria-label="Dismiss message" data-flash-close>×</button>
            </div>
        @endforeach
        @error('cart')
            <div class="flash flash-error" data-flash><span>{{ $message }}</span><button type="button" aria-label="Dismiss message" data-flash-close>×</button></div>
        @enderror
    </div>
@endif
