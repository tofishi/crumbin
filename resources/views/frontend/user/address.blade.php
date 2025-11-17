@extends('frontend.layout.app')

@section('title', 'My Addresses')

@section('content')

<section class="user-dashboard-area py-4 py-lg-5">
  <div class="container dashboard-grid-container">

    {{-- 1. Mobile Sidebar Toggle (PWA/Mobile Navigation) --}}
    <button class="btn btn-primary-toggle d-lg-none mb-4" id="sidebarToggle">
      <i class="fas fa-bars me-2"></i> Menu
    </button>
    
    {{-- 2. LEFT SIDEBAR --}}
    <div class="dashboard-sidebar-wrap" id="sidebarWrap">
        @include('frontend.user.partial.sidebar')
    </div>

    {{-- 3. MAIN DASHBOARD CONTENT --}}
    <div class="dashboard-main-content">
      
      <div class="main-content-header mb-4 pb-3 border-bottom d-flex justify-content-between align-items-center">
        <h1 class="main-title mb-0">🏠 My Addresses</h1>
        
        <button class="btn btn-primary-action fw-semibold" id="addAddressBtn">
            <i class="fas fa-plus me-1"></i> Add New Address
        </button>
      </div>

      <div id="addressList" class="address-grid-modern">
        @forelse($addresses as $address)
          <div class="address-card-modern card-modern shadow-sm border-left-accent">
            <div class="address-header-modern mb-3 d-flex justify-content-between align-items-start">
              <strong class="fs-5 text-dark">{{ $address->type ?? 'Home' }} Address</strong>
              @if($address->is_default)
                <span class="badge-default-modern"><i class="fas fa-star me-1"></i> Default</span>
              @endif
            </div>

            <p class="mb-1 text-dark fw-medium">{{ $address->name ?? 'User Name' }}</p>
            <p class="mb-1 text-muted">{{ $address->address_line }}</p>
            <p class="mb-2 text-muted">{{ $address->city }}, {{ $address->state }} **{{ $address->postal_code }}**</p>
            <p class="mb-0 text-dark small"><i class="fas fa-phone me-1 text-primary"></i> {{ $address->phone }}</p>
            
            <hr class="my-3">

            <div class="address-actions-modern">
              <button class="btn btn-sm btn-outline-primary editAddressBtn me-2" data-id="{{ $address->id }}">
                  <i class="fas fa-pencil-alt me-1"></i> Edit
              </button>
              <button class="btn btn-sm btn-outline-danger deleteAddressBtn me-2" data-id="{{ $address->id }}">
                  <i class="fas fa-trash-alt me-1"></i> Delete
              </button>
              @if(!$address->is_default)
                <button class="btn btn-sm btn-success-default setDefaultBtn" data-id="{{ $address->id }}">
                    Set Default
                </button>
              @endif
            </div>
          </div>
        @empty
          <div class="alert alert-info-modern my-5 p-4 text-center">
            <i class="fas fa-info-circle me-2"></i> No saved addresses found. Click **"Add New Address"** to get started.
          </div>
        @endforelse
      </div>
    </div>
  </div>
</section>

<div id="addressModal" class="modal-overlay-pwa"> 
  <div class="modal-box-pwa">
    <button type="button" class="close-btn-pwa" id="cancelAddressBtn"><i class="fas fa-times fa-lg"></i></button>
    <h4 id="modalTitle" class="mb-4 fw-bold text-dark border-bottom pb-2">Add Address</h4>
    
    {{-- This DIV handles the scrollable content area --}}
    <div class="modal-content-scroll">
      <form id="addressForm">@csrf
        <input type="hidden" id="address_id" name="address_id">

        <div class="form-group mb-3">
            <label class="form-label fw-medium">Recipient Name</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="E.g., John Doe">
            <div class="name_error text-danger small mt-1"></div>
        </div>
        
        <div class="form-group mb-3">
          <label class="form-label fw-medium">Address Type</label>
          <input type="text" id="type" name="type" class="form-control" placeholder="Home, Work, etc.">
          <div class="type_error text-danger small mt-1"></div>
        </div>

        <div class="form-group mb-3">
          <label class="form-label fw-medium">Full Address (Street, Area, Building)</label>
          <textarea id="address_line" name="address_line" class="form-control" placeholder="Flat No, Building Name, Street Name"></textarea>
          <div class="address_line_error text-danger small mt-1"></div>
        </div>

        <div class="row mb-3 g-3">
          <div class="col-md-6">
            <label class="form-label fw-medium">City</label>
            <input type="text" id="city" name="city" class="form-control">
            <div class="city_error text-danger small mt-1"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">State</label>
            <input type="text" id="state" name="state" class="form-control">
            <div class="state_error text-danger small mt-1"></div>
          </div>
        </div>

        <div class="row mb-4 g-3">
          <div class="col-md-6">
            <label class="form-label fw-medium">Postal Code</label>
            <input type="text" id="postal_code" name="postal_code" class="form-control" maxlength="6">
            <div class="postal_code_error text-danger small mt-1"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-medium">Phone Number</label>
            <input type="text" id="phone" name="phone" class="form-control" maxlength="10">
            <div class="phone_error text-danger small mt-1"></div>
          </div>
        </div>
      </form>
    </div>

    {{-- This section is FIXED at the bottom of the modal, even if the content scrolls --}}
    <div class="modal-actions-pwa pt-3 border-top">
      <button type="submit" form="addressForm" class="btn btn-primary-action btn-lg w-100 fw-bold" id="saveAddressBtn">
          <i class="fas fa-save me-1"></i> Save Address
      </button>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script>
$(function(){
  const csrf = '{{ csrf_token() }}';
  const $modalOverlay = $('#addressModal');
  const swalSuccess = (title, text = '') => Swal.fire({icon:'success',title:title, text:text, timer:1500, showConfirmButton:false, toast:true, position:'top-end'});
  const swalError = (title, text = 'Something went wrong. Please try again.') => Swal.fire({icon:'error',title:title, text:text});
  const baseUrl = window.location.origin;

  // --- Modal Control Functions (Optimized for Body Lock) ---
  function showModal() {
      $modalOverlay.addClass('modal-active');
      // IMPORTANT: Lock the body scroll when modal opens
      $('body').addClass('modal-open-fixed');
  }

  function hideModal() {
      $modalOverlay.removeClass('modal-active');
      // IMPORTANT: Unlock the body scroll when modal closes
      $('body').removeClass('modal-open-fixed');
  }

  // Show/Hide Handlers
  $('#addAddressBtn').click(() => {
    $('#modalTitle').text('Add New Address');
    $('#addressForm')[0].reset();
    $('#address_id').val('');
    $('.text-danger').text('');
    showModal();
  });
  $('#cancelAddressBtn').click(hideModal);
  $modalOverlay.click(function(e) {
      if ($(e.target).is('.modal-overlay-pwa')) {
          hideModal();
      }
  });


  // --- CRUD Actions ---

  // Edit Address - AJAX Fetch
  $('.editAddressBtn').click(function(){
    const id = $(this).data('id');
    $.get(baseUrl + `/address/${id}/edit`, function(data){
      $('#modalTitle').text('Edit Address');
      $('#address_id').val(data.id);
      $('#name').val(data.name || '');
      $('#type').val(data.type);
      $('#address_line').val(data.address_line);
      $('#city').val(data.city);
      $('#state').val(data.state);
      $('#postal_code').val(data.postal_code);
      $('#phone').val(data.phone);
      $('.text-danger').text(''); 
      showModal();
    }).fail(() => swalError('Error Loading Data'));
  });

  // Delete Address
  $('.deleteAddressBtn').click(function(){
    const id = $(this).data('id');
    Swal.fire({
      icon: 'warning',
      title: 'Are you sure?',
      text: 'This will permanently delete this address.',
      showCancelButton: true,
      confirmButtonColor: '#dc3545', 
      cancelButtonColor: '#6c757d', 
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: baseUrl + `/address/${id}`,
          type: 'DELETE',
          data: {_token: csrf},
          success: () => {
            swalSuccess('Deleted!','Address removed successfully.');
            setTimeout(() => location.reload(), 1000);
          }
        }).fail(() => swalError('Deletion Failed'));
      }
    });
  });

  // Set Default
  $('.setDefaultBtn').click(function(){
    const id = $(this).data('id');
    $.post(baseUrl + `/address/${id}/default`, {_token: csrf}, function(){
      swalSuccess('Default Updated!');
      setTimeout(() => location.reload(), 1000);
    }).fail(() => swalError('Update Failed'));
  });

  // Add/Edit Submit
  $('#addressForm').submit(function(e){
    e.preventDefault();
    $('.text-danger').text('');

    let hasError = false;
    // Client-side validation
    if(!$('#name').val()) { $('.name_error').text('Recipient name required'); hasError = true; }
    if(!$('#type').val()) { $('.type_error').text('Type required (Home/Work)'); hasError = true; }
    if(!$('#address_line').val()) { $('.address_line_error').text('Full address required'); hasError = true; }
    if(!$('#city').val()) { $('.city_error').text('City required'); hasError = true; }
    if(!$('#state').val()) { $('.state_error').text('State required'); hasError = true; }
    if(!$('#postal_code').val().match(/^[0-9]{5,6}$/)) { $('.postal_code_error').text('Enter valid postal code'); hasError = true; }
    if(!$('#phone').val().match(/^[0-9]{10}$/)) { $('.phone_error').text('Enter valid 10-digit phone'); hasError = true; }
    if(hasError) return;

    const formData = $(this).serialize();
    const id = $('#address_id').val();
    const url = id ? baseUrl + `/address/update/${id}` : baseUrl + `/address/store`;

    const $btn = $('#saveAddressBtn');
    $btn.html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving...').prop('disabled', true);
    
    $.post(url, formData, function(){
      swalSuccess('Address Saved!');
      setTimeout(() => location.reload(), 1000);
    }).fail((xhr) => {
      let msg = 'Error saving address.';
      if (xhr.responseJSON && xhr.responseJSON.message) { msg = xhr.responseJSON.message; }
      swalError('Save Failed', msg);
    }).always(() => {
      $btn.html('<i class="fas fa-save me-1"></i> Save Address').prop('disabled', false);
    });
  });
});
</script>

<style>
/* --- Global & Layout Consistency --- */
:root {
    --primary-color: #0d6efd;
    --accent-color: #198754; 
    --bg-light: #f8f9fa;
    --card-bg: #ffffff;
    --border-color: #e9ecef;
}
.user-dashboard-area {
    background: var(--bg-light);
    min-height: 100vh;
}
.main-title {
    font-size: 2rem;
    font-weight: 700;
    color: #212529;
}
.dashboard-grid-container {
    display: flex;
    gap: 1.5rem; 
    max-width: 1400px;
    margin: auto;
}
.dashboard-sidebar-wrap {
    flex-shrink: 0;
    width: 250px; 
}
.dashboard-main-content {
    flex-grow: 1;
    min-width: 0; 
}
.btn-primary-action {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 8px;
    transition: all 0.2s;
}
.card-modern {
    background: var(--card-bg);
    border-radius: 12px;
    border: 1px solid var(--border-color);
    transition: box-shadow 0.3s ease-in-out;
}
.address-grid-modern {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}
.address-card-modern {
    padding: 20px;
    cursor: default;
    transition: all 0.2s;
}
.border-left-accent {
    border-left: 5px solid var(--primary-color) !important;
}
.badge-default-modern {
    background: var(--accent-color);
    color: white;
    border-radius: 20px;
    padding: 4px 10px;
    font-size: 0.8rem;
    font-weight: 600;
}
.btn-success-default {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
    color: white;
}

/* --- 3. Modal/Popup (PERFECT PWA/Desktop UX) --- */
.modal-overlay-pwa {
  /* Initial/Inactive State */
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0); 
  z-index: 10000;
  display: none; /* Hide when inactive */
  justify-content: center;
  align-items: center;
  opacity: 0; 
  transition: opacity 0.3s ease, background-color 0.3s ease; 
}

.modal-overlay-pwa.modal-active {
    /* Active State */
    display: flex; 
    opacity: 1; 
    background: rgba(0, 0, 0, 0.65); 
}

.modal-box-pwa {
  background: var(--card-bg);
  border-radius: 16px;
  padding: 25px 30px;
  max-width: 500px;
  width: 90%;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
  position: relative;
  max-height: 90vh; 
  transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
  display: flex; 
  flex-direction: column;
}

/* Scrollable Content Area: KEY to mobile responsiveness */
.modal-content-scroll {
    flex-grow: 1; 
    overflow-y: auto; 
    padding-right: 10px; 
    max-height: 100%; 
}
.modal-actions-pwa {
    flex-shrink: 0; 
}

/* FIX: Lock Body Scroll when Modal is open */
.modal-open-fixed {
    overflow: hidden;
}

/* ------------------------------------------------------------------- */
/* A. DESKTOP/LARGE SCREEN STYLES (Center/Fade In) */
/* ------------------------------------------------------------------- */
@media (min-width: 768px) {
    .modal-box-pwa {
        transform: translate(0, -20px); 
        opacity: 0;
        position: absolute;
    }
    
    .modal-active .modal-box-pwa {
        transform: translate(0, 0); 
        opacity: 1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%); 
    }
}


/* ------------------------------------------------------------------- */
/* B. MOBILE/PWA STYLES (Slide Up) */
/* ------------------------------------------------------------------- */
@media (max-width: 767px) {
    .modal-box-pwa {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        max-width: 100%;
        border-radius: 16px 16px 0 0; 
        transform: translateY(100%); 
        transition: transform 0.4s ease-out; 
        padding-bottom: 0; /* Adjust padding to make space for the fixed button */
    }

    .modal-active .modal-box-pwa {
        transform: translateY(0); 
    }

    /* Adjust scrollable height based on fixed header/footer on mobile */
    .modal-content-scroll {
        max-height: calc(90vh - 120px); 
    }
}
/* --- Common Mobile/PWA Fixes --- */
@media (max-width: 991px) {
    .dashboard-grid-container { display: block; gap: 0; }
    .dashboard-sidebar-wrap {
        position: fixed; top: 0; left: -280px; width: 280px; height: 100%; 
        background: var(--card-bg); z-index: 1050; transition: left 0.3s ease;
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1); padding-top: 20px;
    }
    .dashboard-sidebar-wrap.active { left: 0; }
    body.sidebar-open::after {
        content: ''; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.4); z-index: 1040;
    }
}
</style>
@endsection