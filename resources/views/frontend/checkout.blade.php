@extends('frontend.layout.app')

@section('title', 'Secure Checkout')

@section('content')

{{-- 
|--------------------------------------------------------------------------
| Blade Variable Preparation (Kept as is - Calculations are minimal fallback)
|--------------------------------------------------------------------------
--}}
@php
    $addresses = isset($addresses) ? collect($addresses) : collect();
    $cartItems = isset($cartItems) ? collect($cartItems) : collect();
    $defaultAddress = $addresses->firstWhere('is_default', 1) ?? $addresses->first() ?? null;

    // Use $subtotal, $shipping, $total if passed from controller, otherwise calculate from items (Fallback)
    $calculatedSubtotal = $subtotal ?? $cartItems->reduce(fn($carry, $item) => $carry + ((data_get($item, 'product.price', data_get($item, 'price', 0)) * data_get($item, 'quantity', 1))), 0);
    $calculatedShipping = $shipping ?? 0;
    $calculatedTotal = $total ?? ($calculatedSubtotal + $calculatedShipping);
@endphp

<section class="checkout-wrapper py-5 py-lg-6">
    <div class="container">
        <h1 class="text-center text-md-start mb-5 fw-bolder text-dark">🔐 Secure Checkout</h1>

        <div class="row g-4 g-lg-5"> {{-- Increased gap for visual breathing room --}}
            
            {{-- LEFT/MAIN SECTION: Delivery & Payment (7/12 on Desktop) --}}
            <div class="col-lg-7 order-lg-1 order-1">
                
                {{-- 1. Delivery Address --}}
                <div class="checkout-step card-modern shadow-sm bg-white p-4 p-md-5 mb-4 mb-lg-5">
                    <h2 class="step-title fw-bold text-dark mb-4"><span class="step-badge-modern">1</span> Delivery Address</h2>

                    @if($defaultAddress)
                    <div class="address-card-display p-4 rounded-3 border-accent bg-light-blue" id="currentDefaultAddress" data-id="{{ $defaultAddress->id }}">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <strong class="fs-5 text-primary">{{ $defaultAddress->type ?? 'Home' }} Address</strong>
                            @if($defaultAddress->is_default)
                            <span class="badge bg-success-light text-success fw-semibold py-2 px-3 rounded-pill">Default</span>
                            @endif
                        </div>
                        <p class="mb-1 text-secondary fw-medium"><i class="fas fa-user-circle me-2 text-info"></i>{{ $defaultAddress->name ?? 'User Name' }}</p>
                        <p class="mb-1 text-dark"><i class="fas fa-map-marker-alt me-2 text-info"></i>{{ $defaultAddress->address_line }}</p>
                        <p class="mb-2 text-dark">{{ $defaultAddress->city }}, {{ $defaultAddress->state }} {{ $defaultAddress->postal_code }}</p>
                        <p class="mb-0 text-secondary"><i class="fas fa-phone me-2 text-info"></i>{{ $defaultAddress->phone }}</p>
                        
                        <button class="btn btn-outline-primary btn-sm mt-3 px-4 fw-semibold change-address-btn" id="changeAddressBtn"><i class="fas fa-exchange-alt me-2"></i> Change / Select Address</button>
                    </div>
                    @else
                      <div class="alert alert-warning-modern" role="alert">
                         <i class="fas fa-exclamation-triangle me-2"></i> No **default** address found. Please **select or add** one to continue.
                         <a href="{{ url('/address') }}" class="alert-link ms-2 fw-semibold">Manage Addresses</a>
                      </div>
                    @endif
                </div>

                {{-- 2. Payment Method --}}
                <div class="checkout-step card-modern shadow-sm bg-white p-4 p-md-5">
                    <h2 class="step-title fw-bold text-dark mb-4"><span class="step-badge-modern">2</span> Payment Method</h2>
                    <div class="payment-options d-grid gap-3">
                        <label class="payment-option-label-modern p-4 rounded-3 shadow-sm" data-method="cod">
                            <input type="radio" name="payment_method" value="cod" checked> 
                            <div class="icon-text">
                                <i class="fas fa-money-bill-wave me-3 text-success fa-lg"></i>
                                <span>**Cash on Delivery (COD)**</span>
                            </div>
                            <i class="fas fa-check-circle check-icon text-primary fa-lg"></i>
                        </label>
                        <label class="payment-option-label-modern p-4 rounded-3 shadow-sm" data-method="card">
                            <input type="radio" name="payment_method" value="card"> 
                            <div class="icon-text">
                                <i class="fas fa-credit-card me-3 text-primary fa-lg"></i>
                                <span>Credit / Debit Card <small class="text-muted ms-2">(Online Payment)</small></span>
                            </div>
                            <i class="fas fa-check-circle check-icon text-primary fa-lg"></i>
                        </label>
                        <label class="payment-option-label-modern p-4 rounded-3 shadow-sm" data-method="upi">
                            <input type="radio" name="payment_method" value="upi"> 
                            <div class="icon-text">
                                <i class="fas fa-qrcode me-3 text-info fa-lg"></i>
                                <span>UPI / Wallet <small class="text-muted ms-2">(Google Pay, Paytm etc.)</small></span>
                            </div>
                            <i class="fas fa-check-circle check-icon text-primary fa-lg"></i>
                        </label>
                    </div>
                </div>

            </div>

            {{-- RIGHT/SUMMARY SECTION: Order Summary (5/12 on Desktop) --}}
            <div class="col-lg-5 order-lg-2 order-2">
                <div class="checkout-summary-sticky bg-white p-4 rounded-3 shadow-lg" style="top: 30px;">
                    <h3 class="fw-bold mb-4 pb-3 border-bottom text-dark"><i class="fas fa-shopping-bag me-2 text-primary"></i> Your Order</h3>

                    <div class="order-items-scroll mb-4">
                      @forelse($cartItems as $item)
                        @php
                          $product = data_get($item, 'product', null);
                          $productName = data_get($product, 'name', data_get($item, 'name', 'Product Name Missing'));
                          $productThumbnail = data_get($product, 'thumbnail', data_get($product, 'image', null));
                          $price = data_get($product, 'price', data_get($item, 'price', 0));
                          $qty = intval(data_get($item, 'quantity', 1));
                        @endphp

                        <div class="order-item d-flex align-items-center mb-3 pb-3 border-bottom-light">
                          @if($productThumbnail)
                            <img src="{{ asset('storage/'.$productThumbnail) }}" alt="{{ $productName }}" class="rounded-lg me-3 flex-shrink-0 item-thumbnail">
                          @else
                            <div class="no-image-placeholder rounded-lg me-3 flex-shrink-0 item-thumbnail"><i class="fas fa-box fa-lg text-muted"></i></div>
                          @endif

                          <div class="order-info flex-grow-1">
                            <h6 class="mb-1 fw-semibold text-truncate">{{ Str::limit($productName, 40) }}</h6>
                            <small class="text-muted">Qty: {{ $qty }}</small>
                          </div>
                          <p class="price mb-0 fw-bold text-dark ms-auto">₹{{ number_format($price * $qty, 2) }}</p>
                        </div>
                      @empty
                         <div class="alert alert-info-modern mb-0">Your cart is empty. <a href="{{ url('/') }}" class="alert-link fw-semibold">Start Shopping</a></div>
                      @endforelse
                    </div>

                    <div class="summary-totals pt-3 border-top-light">
                      <p class="d-flex justify-content-between mb-2 text-muted"><span>Item Subtotal</span> <span class="fw-medium text-dark">₹{{ number_format($calculatedSubtotal, 2) }}</span></p>
                      <p class="d-flex justify-content-between mb-3 text-muted"><span>Shipping Charge</span> <span class="fw-medium {{ $calculatedShipping > 0 ? 'text-dark' : 'text-success' }}">
                            @if($calculatedShipping == 0) Free! @else ₹{{ number_format($calculatedShipping, 2) }} @endif
                        </span></p>
                      
                      <div class="total-box p-3 mt-3 rounded-3 bg-light-blue border-accent-dashed">
                        <p class="d-flex justify-content-between align-items-center total fs-4 fw-bold mb-0">
                            <span>Total Payable:</span> 
                            <span class="text-primary fs-3">₹{{ number_format($calculatedTotal, 2) }}</span>
                        </p>
                      </div>
                    </div>

                    <button class="btn btn-checkout btn-lg w-100 mt-4 py-3 fw-bold" id="placeOrderBtn" @if(!$defaultAddress || $cartItems->isEmpty()) disabled @endif>
                        <i class="fas fa-shield-alt me-2"></i> Complete Order
                    </button>
                    @if(!$defaultAddress)
                      <p class="text-danger mt-3 text-center small"><i class="fas fa-exclamation-circle me-1"></i> Please select a **delivery address**.</p>
                    @elseif($cartItems->isEmpty())
                       <p class="text-danger mt-3 text-center small"><i class="fas fa-exclamation-circle me-1"></i> Your cart is empty.</p>
                    @endif
                </div>
            </div>
            
        </div>
    </div>
</section>

{{-- Hidden Form for Submission (Kept as is) --}}
<form id="placeOrderForm" style="display:none">
  @csrf
  <input type="hidden" name="address_id" id="selected_address_id" value="{{ $defaultAddress->id ?? '' }}">
  <input type="hidden" name="payment_method" id="selected_payment_method" value="cod">
</form>

{{-- Address Selection Modal (Refined UI) --}}
<div id="addressModal" class="modal-overlay-modern">
  <div class="modal-box-modern">
    <button type="button" class="close-btn-modern" id="cancelAddressBtn" aria-label="Close Address Selection"><i class="fas fa-times fa-lg"></i></button>
    <h4 class="mb-4 fw-bold text-dark border-bottom pb-3"><i class="fas fa-home me-2 text-primary"></i> Select Delivery Address</h4>

    <div class="address-list-scroll">
      @forelse($addresses as $address)
        <div class="address-card-selectable p-3 mb-3 border rounded-3" data-id="{{ $address->id }}" tabindex="0" role="button">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <strong class="fw-semibold text-dark fs-6">{{ $address->type ?? 'Home' }}</strong>
            <div class="d-flex align-items-center">
                @if($address->is_default)
                <span class="badge bg-success-light text-success me-2 py-1 px-2 rounded-pill small">Default</span>
                @endif
                <i class="fas fa-chevron-right text-muted small arrow-icon"></i>
            </div>
          </div>
          <p class="mb-1 small text-dark">{{ $address->address_line }}</p>
          <p class="mb-0 small fw-medium text-secondary">{{ $address->city }}, {{ $address->state }} - **{{ $address->postal_code }}**</p>
        </div>
      @empty
        <div class="alert alert-info-modern text-center">
            You have no saved addresses. <a href="{{ url('/address/create') }}" class="alert-link fw-semibold">Add a new address now</a>.
        </div>
      @endforelse
    </div>
    
    <div class="text-center mt-4 pt-3 border-top">
        <a href="{{ url('/address/create') }}" class="btn btn-outline-secondary fw-semibold w-75"><i class="fas fa-plus me-1"></i> Add New Address</a>
    </div>
  </div>
</div>

{{-- Scripts (Kept as is, functional and robust) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script>
$(function(){
  const csrf = '{{ csrf_token() }}';
  const addressSelectRoute = "{{ url('/checkout/address/select') }}";
  const placeOrderRoute = "{{ url('/order/place') }}";

  // Initialize: Set selected class on default address in modal and highlight selected payment
  const initialAddressId = $('#selected_address_id').val();
  if (initialAddressId) {
    $(`.address-card-selectable[data-id="${initialAddressId}"]`).addClass('selected-address');
  }

  // Address Modal Toggle
  $('.change-address-btn, #cancelAddressBtn').on('click', function(){
    $('#addressModal').fadeToggle(200);
  });

  // Address Selection Logic
  $('.address-card-selectable').on('click keypress', function(e){
    if (e.type === 'keypress' && e.which !== 13) return; // Only process 'Enter' keypress

    const $this = $(this);
    const id = $this.data('id');

    // Visually select the card
    $('.address-card-selectable').removeClass('selected-address');
    $this.addClass('selected-address');

    // Update hidden fields and buttons
    $('#selected_address_id').val(id);
    $('#placeOrderBtn').prop('disabled', false);

    // UX: POST to backend to set selected address
    $.post(addressSelectRoute, {_token: csrf, address_id: id})
      .done(function(res){
        Swal.fire({icon:'success',title:'Address Selected!',text: res.message || 'Delivery address updated.', toast:true, position:'top-end', showConfirmButton:false, timer: 1500});
        window.location.reload();

        // **CRITICAL UX IMPROVEMENT:** Update the displayed address
        if (res.address) {
            const displayCard = $('#currentDefaultAddress');
            displayCard.data('id', res.address.id);
            displayCard.find('.fs-5').text(res.address.type || 'Home Address');
            displayCard.find('.fa-user-circle').parent().html(`<i class="fas fa-user-circle me-2 text-info"></i>${res.address.name || 'User Name'}`);
            displayCard.find('.fa-map-marker-alt').parent().html(`<i class="fas fa-map-marker-alt me-2 text-info"></i>${res.address.address_line}`);
            displayCard.find('.fa-phone').parent().html(`<i class="fas fa-phone me-2 text-info"></i>${res.address.phone}`);
            displayCard.find('.fa-phone').parent().prev().text(`${res.address.city}, ${res.address.state} ${res.address.postal_code}`);

            // Update default badge visibility (using success-light class)
            const defaultBadge = displayCard.find('.badge');
            if(res.address.is_default) {
                defaultBadge.removeClass('d-none').show().removeClass('bg-success-light').addClass('bg-success-light'); // Ensure class update
            } else {
                defaultBadge.hide().addClass('d-none');
            }
        }
      })
      .fail(function(){
        Swal.fire({icon:'error',title:'Selection Failed',text:'Could not save address. Please refresh and try again.', toast:true, position:'top-end'});
        $('#placeOrderBtn').prop('disabled', true); // Re-disable on fail
      });
      
    $('#addressModal').fadeOut(300); // Close modal
  });

  // Payment method selection: update hidden input and visual highlight
  $('input[name="payment_method"]').on('change', function(){
    const value = $(this).val();
    $('#selected_payment_method').val(value);
    
    // Highlight the selected label using the modern class
    $('.payment-option-label-modern').removeClass('selected-payment-method-modern');
    $(this).closest('.payment-option-label-modern').addClass('selected-payment-method-modern');
  }).trigger('change'); // Trigger on load to set initial state

  // Place Order AJAX (Kept as is - functional)
  $('#placeOrderBtn').click(function(){
    const addressId = $('#selected_address_id').val();
    const paymentMethod = $('#selected_payment_method').val() || 'cod';
    const isCartEmpty = {{ $cartItems->isEmpty() ? 'true' : 'false' }};

    if(!addressId){
      Swal.fire({icon:'error',title:'Missing Address',text:'Please select a delivery address to proceed.'});
      return;
    }
    
    if(isCartEmpty) {
        Swal.fire({icon:'error',title:'Cart Empty',text:'Your cart is empty. Please add items before placing an order.'});
        return;
    }

    const $btn = $(this);
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...');

    $.post(placeOrderRoute, {
      _token: csrf,
      address_id: addressId,
      payment_method: paymentMethod
    }).done(function(response){
      // Success flow: redirect to confirmation/orders page
      Swal.fire({icon:'success',title:'Order Placed!',text: response.message || 'Thank you for your purchase!', timer:2000, showConfirmButton:false, allowOutsideClick: false, allowEscapeKey: false});
      setTimeout(() => window.location.href = (response.redirect || '{{ url('/orders') }}'), 1900);
    }).fail(function(xhr){
      let msg = 'An unexpected error occurred. Please try again.';
      if(xhr.responseJSON && xhr.responseJSON.message) {
          msg = xhr.responseJSON.message;
      } else if (xhr.statusText) {
          msg = xhr.statusText;
      }
      Swal.fire({icon:'error',title:'Order Failed',text: msg});
      $btn.prop('disabled', false).html('<i class="fas fa-shield-alt me-2"></i> Complete Order');
    });
  });
});
</script>

{{-- Custom Stylesheet (Significantly refined, modern, and clean) --}}
<style>
/* --- Global Variables & Colors --- */
:root {
    --primary-color: #007bff; /* Primary Blue */
    --accent-color: #28a745; /* Green for Success/Highlights */
    --light-bg: #f8f9fa;
    --card-bg: #ffffff;
    --light-blue: #f5faff;
    --border-color: #e9ecef;
}

/* --- 1. Base Structure & Layout --- */
.checkout-wrapper {
    background: var(--light-bg);
    min-height: 100vh;
}
.card-modern {
    border: none;
    border-radius: 16px; /* Slightly more rounded corners */
    transition: box-shadow 0.3s ease-in-out;
}
.card-modern:hover {
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.08) !important;
}

/* --- Step Title & Badge --- */
.step-title {
    font-size: 1.6rem; 
    color: #212529;
}
.step-badge-modern {
    background: var(--primary-color);
    color: white;
    width: 40px; 
    height: 40px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    font-size: 1.2rem;
    font-weight: bold;
    margin-right: 15px;
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
}

/* --- 2. Delivery Address --- */
.border-accent {
    border-left: 5px solid var(--primary-color) !important;
}
.address-card-display p {
    font-size: 0.95rem;
}
.address-card-display .btn-outline-primary {
    border-color: var(--primary-color);
    color: var(--primary-color);
    transition: all 0.2s;
}
.address-card-display .btn-outline-primary:hover {
    background-color: var(--primary-color);
    color: white;
}

/* --- 3. Payment Method --- */
.payment-option-label-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: all 0.2s;
    user-select: none;
    border: 1px solid var(--border-color);
    position: relative;
}
.payment-option-label-modern:hover {
    background: var(--light-blue);
    border-color: #a3c4e8;
}
.payment-option-label-modern input[type="radio"] {
    display: none; /* Hide native radio button */
}
.payment-option-label-modern .icon-text {
    display: flex;
    align-items: center;
    font-weight: bold;
}
.payment-option-label-modern .check-icon {
    opacity: 0;
    transition: opacity 0.2s;
}
.selected-payment-method-modern {
    border: 2px solid var(--primary-color) !important; 
    background: var(--light-blue);
    box-shadow: 0 0 15px rgba(0, 123, 255, 0.1);
}
.selected-payment-method-modern .check-icon {
    opacity: 1; /* Show checkmark on select */
}

/* --- 4. Order Summary --- */
.checkout-summary-sticky {
    position: sticky;
    top: 100px; 
    border-radius: 16px;
    border: 1px solid var(--border-color);
}
@media (max-width: 991px) {
    .checkout-summary-sticky {
        position: static !important; 
        margin-top: 20px;
    }
}
.order-items-scroll {
    max-height: 350px; 
    overflow-y: auto;
    padding-right: 15px; 
}
.item-thumbnail {
    width: 70px; /* Slightly larger thumbnail */
    height: 70px;
    object-fit: cover;
}
.no-image-placeholder {
    width: 70px;
    height: 70px;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
}
.border-bottom-light { border-bottom: 1px solid #f1f1f1 !important; }
.border-top-light { border-top: 1px solid #f1f1f1 !important; }
.border-accent-dashed { border: 1px dashed var(--primary-color) !important; }

.total-box {
    background-color: #e6f0ff; /* Lighter background for total */
}
.btn-checkout {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
    font-size: 1.2rem;
    transition: all 0.2s;
}
.btn-checkout:hover {
    background-color: #218838;
    border-color: #218838;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
}
.btn-checkout:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* --- Custom Alerts (More modern look) --- */
.alert-warning-modern {
    color: #856404;
    background-color: #fff3cd;
    border-color: #ffeeba;
    padding: 1rem 1.25rem;
    border-radius: .5rem;
}
.alert-info-modern {
    color: #0c5460;
    background-color: #d1ecf1;
    border-color: #bee5eb;
    padding: 1rem 1.25rem;
    border-radius: .5rem;
}
.bg-success-light {
    background-color: #e8f5e9 !important;
}

/* --- 5. Modal/Overlay (PWA Feel) --- */
.modal-overlay-modern{
    display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:10000;
    justify-content:center;align-items:center;
}
.modal-box-modern{
    background:var(--card-bg);border-radius:16px;padding:30px;max-width:95%;width:600px;box-shadow:0 10px 40px rgba(0,0,0,0.3);
    position:relative; max-height: 90vh; overflow-y: auto;
}
.close-btn-modern {
    position: absolute;
    top: 20px;
    right: 20px;
    background: #f1f1f1;
    border: none;
    color: #6c757d;
    cursor: pointer;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    transition: background 0.2s;
}
.close-btn-modern:hover {
    background: #e9ecef;
}
@media (max-width: 767px) {
    .modal-box-modern {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        max-width: 100%;
        border-radius: 16px 16px 0 0; 
        max-height: 80vh;
        animation: slideUp 0.3s ease-out;
    }
}
.address-list-scroll {
    max-height: 40vh;
    overflow-y: auto;
    padding-right: 10px;
}
/* Address Card in Modal */
.address-card-selectable {
    border: 1px solid var(--border-color);
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}
.address-card-selectable:hover {
    border-color: var(--primary-color);
    background: #f8f9fa;
}
.address-card-selectable.selected-address {
    border: 2px solid var(--primary-color);
    background: var(--light-blue);
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
}
.address-card-selectable.selected-address .arrow-icon {
    color: var(--primary-color) !important;
    font-weight: bold;
}
</style>

@endsection