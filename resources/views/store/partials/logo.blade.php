@php($storeName = setting('store_name'))
<a class="logo" href="{{ route('home') }}" aria-label="{{ $storeName }} home">
    <span class="logo-mark" aria-hidden="true">KS</span>
    <span class="logo-text">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::beforeLast($storeName, ' ') ?: $storeName) }}<small>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::contains($storeName, ' ') ? \Illuminate\Support\Str::afterLast($storeName, ' ') : 'Shop') }}</small></span>
</a>
