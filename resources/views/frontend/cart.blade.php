@extends('frontend.layout.app')

@section('content')
{{-- Adjust padding for PWA/mobile view, likely to remove the large top padding --}}
<section class="cart-page--wrapper py-4 py-md-5">
  <div class="container">
    <div class="cart-content--inner">
      <div class="collection-head mb-4 text-center text-md-start">
        <h3 class="fw-bold">Your Shopping Cart 🛒</h3>
      </div>

      @if($cartItems->isEmpty())
        <div class="text-center py-5">
          <h5>Your cart is empty 😔</h5>
          <a href="{{ url('/') }}" class="btn btn-dark mt-3 px-5 py-2">Continue Shopping</a>
        </div>
      @else
      
      {{-- GRID LAYOUT FOR DESKTOP, STACKED FOR MOBILE --}}
      <div class="row">
          
          {{-- CART ITEMS SECTION (8/12 on Desktop, 12/12 on Mobile) --}}
          <div class="col-lg-8 mb-4 mb-lg-0">
              <div class="cart-items-list">
                  @foreach($cartItems as $item)
                  {{-- Start: Mobile/PWA Card for each Item --}}
                  <div class="cart-item-card p-3 mb-3 border rounded-3 bg-white shadow-sm" data-id="{{ $item->id }}">
                      <div class="row align-items-center">
                          {{-- Product Image & Details --}}
                          <div class="col-9 d-flex align-items-start">
                              <img src="{{ asset('storage/'.$item->product->thumbnail) }}" width="80" height="80" class="rounded me-3 flex-shrink-0" alt="product">
                              <div>
                                  <h6 class="mb-1 fw-bold">{{ $item->product->name }}</h6>
                                  <small class="text-muted d-block mb-2">{{ Str::limit($item->product->description, 35) }}</small>
                                  <span class="d-lg-none price-value fw-semibold" data-price="{{ $item->price }}">Price: ₹{{ number_format($item->price, 2) }}</span>
                              </div>
                          </div>
                          
                          {{-- Remove Button (Top Right on Mobile) --}}
                          <div class="col-3 text-end">
                              <button class="btn btn-outline-danger btn-sm remove-item rounded-circle" style="width:36px; height:36px; padding: 0;"><i class="fa fa-trash"></i></button>
                          </div>
                      </div>
                      
                      {{-- Price, Quantity, Total (Stacked or Aligned) --}}
                      <div class="row align-items-center mt-3 pt-3 border-top">
                          
                          {{-- Quantity Control --}}
                          <div class="col-6 col-md-4">
                              <label class="form-label d-none d-md-block">Quantity</label>
                              <div class="d-flex align-items-center justify-content-start">
                                  <button class="btn btn-outline-secondary qty-minus p-0" style="width: 32px; height: 32px; font-size: 1.2rem; line-height: 1;">−</button>
                                  <input type="number" class="form-control text-center mx-2 qty-input" value="{{ $item->quantity }}" min="1" style="width: 50px; height: 32px; padding: .1rem .2rem;">
                                  <button class="btn btn-outline-secondary qty-plus p-0" style="width: 32px; height: 32px; font-size: 1.2rem; line-height: 1;">+</button>
                              </div>
                          </div>
                          
                          {{-- Total for Item --}}
                          <div class="col-6 col-md-4 text-end text-md-center">
                              <label class="form-label d-none d-md-block">Item Total</label>
                              <div class="item-total fw-bold fs-5">₹{{ number_format($item->price * $item->quantity, 2) }}</div>
                          </div>
                          
                          {{-- Single Item Price (Visible only on Desktop) --}}
                           <div class="col-md-4 d-none d-md-block text-md-end">
                              <label class="form-label">Unit Price</label>
                              <div class="price-value fw-semibold" data-price="{{ $item->price }}">₹{{ number_format($item->price, 2) }}</div>
                          </div>
                      </div>
                  </div>
                  {{-- End: Mobile/PWA Card for each Item --}}
                  @endforeach
              </div>
          </div>

          {{-- CART SUMMARY / TOTAL SECTION (4/12 on Desktop, 12/12 on Mobile) --}}
          <div class="col-lg-4">
              <div class="cart-summary p-4 border rounded-3 bg-light sticky-top" style="top: 100px;">
                  <h5 class="mb-3 pb-2 border-bottom fw-bold">Order Summary</h5>
                  
                  <div class="d-flex justify-content-between mb-3">
                      <span>Subtotal ({{ $cartItems->count() }} Items)</span>
                      <span class="fw-semibold" id="cartTotalSummary">₹{{ number_format($cartItems->sum(fn($i) => $i->price * $i->quantity), 2) }}</span>
                  </div>
                  
                  {{-- You can add shipping/tax/discount lines here if applicable --}}
                  <div class="d-flex justify-content-between mb-4 pt-2 border-top">
                      <h4 class="fw-bold">Grand Total:</h4>
                      <h4 class="fw-bold text-dark"><span id="cartTotal">₹{{ number_format($cartItems->sum(fn($i) => $i->price * $i->quantity), 2) }}</span></h4>
                  </div>
                  
                  <div class="d-grid gap-2">
                      <a href="{{ route('checkout.index') }}" class="btn btn-dark btn-lg py-3">Proceed to Checkout →</a>
                      <a href="{{ url('/') }}" class="btn btn-outline-dark mt-2">← Continue Shopping</a>
                  </div>
              </div>
          </div>
      </div>
      
      {{-- Empty Cart Message after AJAX removal (hidden initially) --}}
      <div class="empty-cart-message text-center py-5 d-none">
          <h5>Your cart is empty 😔</h5>
          <a href="{{ url('/') }}" class="btn btn-dark mt-3 px-5 py-2">Continue Shopping</a>
      </div>
      
      @endif
    </div>
  </div>
</section>

{{-- SCRIPTS (Keep them clean and reuse the logic, targeting new classes) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function(){
  // 🔹 Function to recalculate the cart total dynamically
  function recalcTotal() {
    let grandTotal = 0;
    let itemCount = 0;

    $('.cart-item-card').each(function(){
      const card = $(this);
      const qty = parseInt(card.find('.qty-input').val());
      const price = parseFloat(card.find('.price-value').data('price'));
      const itemTotal = qty * price;

      // Update per-item total cell
      card.find('.item-total').text('₹' + itemTotal.toFixed(2));

      grandTotal += itemTotal;
      itemCount++;
    });

    // Update grand total in both locations
    const formattedTotal = '₹' + grandTotal.toFixed(2);
    $('#cartTotal, #cartTotalSummary').text(formattedTotal);
    
    // Update item count in summary
    $('.cart-summary span:contains("Subtotal")').html(`Subtotal (${itemCount} Items)`);

    // If no rows left, show empty message and hide main wrapper
    if (itemCount === 0) {
      $('.cart-items-list, .cart-summary').hide();
      $('.empty-cart-message').removeClass('d-none');
    }
  }

  // 🔹 Quantity increment button
  $('.cart-items-list').on('click', '.qty-plus', function(){
    const input = $(this).siblings('.qty-input');
    input.val(parseInt(input.val()) + 1).trigger('change');
  });

  // 🔹 Quantity decrement button
  $('.cart-items-list').on('click', '.qty-minus', function(){
    const input = $(this).siblings('.qty-input');
    if(parseInt(input.val()) > 1) input.val(parseInt(input.val()) - 1).trigger('change');
  });

  // 🔹 Quantity change update (AJAX)
  $('.cart-items-list').on('change', '.qty-input', function(){
    const card = $(this).closest('.cart-item-card');
    const id = card.data('id');
    const qty = $(this).val();

    // Minor validation to prevent negative/zero quantity via manual input
    if (qty < 1) {
        $(this).val(1);
        return;
    }

    $.ajax({
      url: '/cart/update/' + id,
      method: 'POST',
      data: {
        _token: "{{ csrf_token() }}",
        quantity: qty
      },
      success: function(){
        recalcTotal();
      },
      error: function(){
        alert('Failed to update quantity, please try again.');
      }
    });
  });

  // 🔹 Remove item (AJAX + fade animation)
  $('.cart-items-list').on('click', '.remove-item', function(){
    const card = $(this).closest('.cart-item-card');
    const id = card.data('id');

    $.ajax({
      url: '/cart/remove/' + id,
      method: 'POST',
      data: {
        _token: "{{ csrf_token() }}",
        _method: 'DELETE'
      },
      success: function(){
        card.fadeOut(400, function(){
          card.remove();
          recalcTotal();
        });
      },
      error: function(xhr){
        console.log(xhr.responseText);
        alert('Failed to remove item, please try again.');
      }
    });
  });

});
</script>


@endsection