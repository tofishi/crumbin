<div class="row g-4">
  @forelse($products as $product)
    <div class="col-md-4">
      <div class="product-card position-relative">
        @if(!empty($product->discount_price))
          <div class="discount-badge">-{{ round((($product->price - $product->discount_price)/$product->price)*100) }}%</div>
        @endif
        <img src="{{ asset('storage/'.$product->thumbnail) }}" alt="{{ $product->name }}">
        <div class="wishlist-btn" title="Wishlist"><i class="bi bi-heart"></i></div>
        <div class="p-3">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <a href="{{ url('product', $product->slug ?? $product->id) }}" class="product-name">{{ \Illuminate\Support\Str::limit($product->name, 60) }}</a>
              <div class="small text-muted">{{ $product->brand ?? '' }}</div>
            </div>
            <div class="text-end">
              <div class="product-price">{{ number_format($product->discount_price ?? $product->price, 2) }} Rs</div>
              @if(!empty($product->discount_price))
                <div class="old-price small">{{ number_format($product->price,2) }} Rs</div>
              @endif
            </div>
          </div>

          <div class="mt-3 d-flex justify-content-between align-items-center">
            <a href="{{ url('product', $product->slug ?? $product->id) }}" class="btn btn-outline-secondary btn-sm">View</a>
<button class="buy-now addToCart" data-id="{{ $product->id }}">Add to Cart</button>


            
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12 text-center py-5 text-muted">No products found.</div>
  @endforelse
</div>
