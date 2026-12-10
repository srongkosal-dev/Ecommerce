@php($flashes = array_filter(['success' => session('success'), 'error' => session('error')]))
@if ($flashes || $errors->has('cart'))
    <div class="container flash-stack" role="status" aria-live="polite">
        @foreach ($flashes as $type => $message)
            <div class="flash flash-{{ $type }}" data-flash>
                <x-icon :name="$type === 'success' ? 'check' : 'close'" :size="18" />
                <span>{{ $message }}</span>
                <button type="button" aria-label="Dismiss message" data-flash-close><x-icon name="close" :size="16" /></button>
            </div>
        @endforeach
        @error('cart')
            <div class="flash flash-error" data-flash><span>{{ $message }}</span><button type="button" aria-label="Dismiss message" data-flash-close><x-icon name="close" :size="16" /></button></div>
        @enderror
    </div>
@endif
