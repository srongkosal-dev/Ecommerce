<div class="price {{ $class ?? '' }}">
    <span @class(['price-now', 'is-sale' => $product->isOnSale()])>{{ money($product->price) }}</span>
    @if ($product->isOnSale())
        <del>{{ money($product->compare_at_price) }}</del>
        @isset($showPercent)<span class="price-off">Save {{ $product->discountPercent() }}%</span>@endisset
    @endif
</div>
