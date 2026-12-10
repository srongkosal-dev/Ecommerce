<div class="price-line">
    <strong>${{ number_format((float) $product->price, 2) }}</strong>
    @if ($product->isOnSale())
        <del>${{ number_format((float) $product->compare_at_price, 2) }}</del>
        <span class="discount">-{{ $product->discountPercent() }}%</span>
    @endif
</div>
