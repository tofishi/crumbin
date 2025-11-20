    <!-- Product 2 -->
    <div class="pro-card">
      <div class="pro-img">

 
    @if(!empty($product->discount_price))
          <div class="discount-badge">-{{ round((($product->price - $product->discount_price)/$product->price)*100) }}%</div>
        @endif
             <a href="{{ url('product', $product->slug ?? $product->id) }}" >
        <img src="{{ asset('storage/'.$product->thumbnail) }}" alt="Tailored Pants">
        <!-- <span class="badge hot" >Hot</span> -->
</a>
      </div>
      <div class="pro-info">
        <h3>{{ Str::limit($product->name, 40) }}</h3>
        <div class="stars">★★★★★</div>
        <p>Sharp, minimal, and effortlessly stylish.</p>
        <div class="price">Rs {{ number_format($product->price,2) }}</div>
      </div>
      <div class="pro-actions">
        <button  data-id="{{ $product->id }}" class="add-cart addToCart"><i class="fa-solid fa-cart-plus"></i> Add to Cart</button>
        <button class="buy-now"><i class="fa-solid fa-bolt"></i> Shop Now</button>
      </div>
    </div>
    <!-- Product 2 -->
