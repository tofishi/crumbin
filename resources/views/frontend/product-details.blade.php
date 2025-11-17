@extends('frontend.layout.app')

@section('title', 'Checkout')

@section('content')
 
  <style>
    .product-details--wrapper {
      padding: 120px 0;
      background-color: #fff;
    }
    .product-details--inner {
      display: flex;
      gap: 60px;
      flex-wrap: wrap;
    }
    .product-gallery { flex: 1; min-width: 400px; }
    .main-image img {
      width: 100%;
      height: 500px;
      object-fit: cover;
      border-radius: 15px;
      box-shadow: 0px 5px 12px rgba(0,0,0,0.2);
      cursor: zoom-in;
      transition: 0.3s ease-in-out;
    }
    .main-image img:hover { transform: scale(1.03); }
    .thumbnail-list {
      display: flex; gap: 15px; margin-top: 15px;
    }
    .thumbnail-list img {
      width: 90px; height: 90px; border-radius: 8px; object-fit: cover;
      cursor: pointer; transition: 0.3s ease; border: 2px solid transparent;
    }
    .thumbnail-list img:hover {
      border: 2px solid #5a2c0d; transform: scale(1.05);
    }
    .product-info { flex: 1; font-family: "Poppins"; }
    .product-info h2 { color: #491c0a; font-size: 40px; font-family: "Fontspring"; }
    .product-price { font-size: 28px; color: #5a2c0d; margin-top: 10px; display: flex; align-items: center; gap: 15px; }
    .product-price del { color: #999; font-size: 18px; }
    .product-meta { margin: 20px 0; font-size: 15px; color: #333; }
    .product-meta span { display: inline-block; margin-right: 20px; }
    .product-description { margin-top: 20px; line-height: 1.7; color: #444; }
    .variant-section { margin-top: 30px; }
    .variant-section h5 { font-weight: 600; color: #5a2c0d; }
    .variant-options { display: flex; gap: 10px; margin-top: 10px; }
    .variant-option {
      border: 1px solid #ccc; border-radius: 8px; padding: 8px 15px;
      cursor: pointer; font-size: 14px; background-color: #fff;
      transition: 0.3s;
    }
    .variant-option.active, .variant-option:hover {
      background-color: #5a2c0d; color: #fff; border-color: #5a2c0d;
    }
    .action-buttons { margin-top: 30px; display: flex; gap: 15px; }
    .btn-cart {
      background-color: #491c0a; color: #fff; border-radius: 8px;
      padding: 10px 25px; border: none; font-size: 16px; transition: 0.3s;
    }
    .btn-cart:hover { background-color: #5f2d0e; }
    .btn-wishlist {
      border: 1px solid #491c0a; color: #491c0a; border-radius: 8px;
      padding: 10px 25px; font-size: 16px; background: transparent;
      transition: 0.3s;
    }
    .btn-wishlist:hover { background-color: #491c0a; color: #fff; }
    .related-products { margin-top: 100px; }
    .related-products h3 {
      color: #491c0a; font-family: "Fontspring"; margin-bottom: 30px;
    }
    .related-grid { display: flex; flex-wrap: wrap; gap: 25px; }
    .related-card {
      width: 250px; border-radius: 10px; overflow: hidden;
      background-color: #fff; box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .related-card:hover { transform: translateY(-5px); }
    .related-card img { width: 100%; height: 300px; object-fit: cover; }
    .related-card .info { padding: 15px; }
    .related-card .info h5 { color: #491c0a; font-size: 18px; margin-bottom: 5px; }
    .related-card .info p { color: #444; font-size: 14px; }
  </style>
 

 
 

  <!-- Product Details -->
  <section class="product-details--wrapper">
    <div class="container">
      <div class="product-details--inner">
        <!-- Left Gallery -->
        <div class="product-gallery">
          <div class="main-image">
            <img id="mainImg" src="{{ asset('storage/'.$product->thumbnail) }}" alt="{{ $product->name }}">
          </div>
          
        </div>

        <!-- Product Info -->
        <div class="product-info">
          <h2>{{ $product->name }}</h2>

          <div class="product-price">
            <span>SAR {{ number_format($product->price, 2) }}</span>
            @if($product->discount_price)
              <del>SAR {{ number_format($product->discount_price, 2) }}</del>
            @endif
          </div>

          <div class="product-meta">
            <span><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</span>
            <span><strong>Brand:</strong> {{ $product->brand ?? 'N/A' }}</span>
            <span><strong>Stock:</strong> {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</span>
          </div>

          <div class="product-description">
            <p>{{ $product->description }}</p>
          </div>

          <!-- Variants -->
       

          <!-- Buttons -->
          <div class="action-buttons">

            <button class="buy-now addToCart" data-id="{{ $product->id }}">Add to Cart</button>

            
          </div>
        </div>
      </div>

      <!-- Related Products -->
      @if($relatedProducts->count())
      <div class="related-products">
        <h3>Related Products</h3>
        <div class="related-grid">
          @foreach($relatedProducts as $related)
            <div class="related-card">
              <a href="{{ route('product.details', $related->slug) }}">
                <img src="{{ asset('storage/'.$related->thumbnail) }}" alt="{{ $related->name }}">
              </a>
              <div class="info text-center">
                <h5>{{ $related->name }}</h5>
                <p>
                  Rs {{ number_format($related->price, 2) }}
                  @if($related->discount_price)
                    <del class="text-muted ms-1">Rs {{ number_format($related->discount_price, 2) }}</del>
                  @endif
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      @endif
    </div>
  </section>

 
  <script>
    function changeImage(src) {
      document.getElementById('mainImg').src = src;
    }
    document.querySelectorAll('.variant-option').forEach(opt => {
      opt.addEventListener('click', function() {
        let group = this.parentElement.querySelectorAll('.variant-option');
        group.forEach(o => o.classList.remove('active'));
        this.classList.add('active');
      });
    });
  </script>

  <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
 
@endsection
