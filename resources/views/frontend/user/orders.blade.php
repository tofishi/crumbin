@extends('frontend.layout.app')

@section('title', 'My Orders')

@section('content')

<section class="user-dashboard-area py-4 py-lg-5">
  <div class="container dashboard-grid-container">

    {{-- 1. Mobile Sidebar Toggle (For PWA/Mobile Navigation) --}}
    <button class="btn btn-primary-toggle d-lg-none mb-4" id="sidebarToggle">
      <i class="fas fa-bars me-2"></i> Menu
    </button>
    
    {{-- 2. LEFT SIDEBAR (Desktop: 3/12, Mobile: Off-canvas) --}}
    <div class="dashboard-sidebar-wrap" id="sidebarWrap">
        @include('frontend.user.partial.sidebar')
    </div>

    {{-- 3. MAIN DASHBOARD CONTENT (Desktop: 9/12) --}}
    <div class="dashboard-main-content">
      
      <h1 class="main-title mb-4 pb-3 border-bottom d-none d-lg-block">🛍️ My Orders</h1>

      {{-- Orders List --}}
      <div class="orders-list-modern">
        @forelse($orders as $order)
          @php
            // Define consistent, visually distinct status colors/classes
            $status = strtolower($order->status);
            $statusClass = match($status) {
                'placed' => 'status-pending',
                'shipped' => 'status-shipped',
                'delivered' => 'status-completed',
                'cancelled' => 'status-cancelled',
                default => 'status-default',
            };
            $link = url('/orders/' . $order->id); // Assume a detail route exists
          @endphp

          <div class="order-card-modern shadow-sm card-modern" onclick="window.location.href='{{ $link }}'">
            
            {{-- Order Summary Header (Always visible and clear) --}}
            <div class="order-summary-header d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
              <div>
                <h4 class="fw-bold mb-1 text-primary">Order #{{ $order->id }}</h4>
                <p class="text-muted small mb-0">Placed on: {{ $order->created_at->format('d M Y') }}</p>
              </div>
              <div class="order-status-badge fw-semibold {{ $statusClass }}">
                <i class="fas fa-truck me-1"></i> {{ ucfirst($order->status) }}
              </div>
            </div>

            {{-- Key Details Grid (Better structure for mobile/desktop) --}}
            <div class="order-key-details mb-3">
              <div class="detail-item">
                <span class="label text-muted">Order Total</span>
                <span class="value fw-bold text-dark">₹{{ number_format($order->total, 2) }}</span>
              </div>
              <div class="detail-item">
                <span class="label text-muted">Payment Method</span>
                <span class="value fw-medium">{{ strtoupper($order->payment_method) }}</span>
              </div>
              <div class="detail-item d-none d-md-block"> {{-- Hide Address on small mobile for cleaner view --}}
                <span class="label text-muted">Delivery To</span>
                <span class="value text-truncate">{{ $order->city }}, {{ $order->state }}</span>
              </div>
            </div>

            {{-- Item Preview (Only show first item) --}}
            @if($order->items->count())
            <div class="order-item-preview border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center">
                    <p class="mb-0 fw-medium text-dark">
                        {{ $order->items->first()->product->name ?? 'Product' }} 
                        <span class="text-muted small ms-2">x {{ $order->items->first()->quantity }}</span>
                    </p>
                    <a href="{{ $link }}" class="btn btn-sm btn-outline-secondary fw-semibold">
                        View Details <i class="fas fa-chevron-right ms-1 small"></i>
                    </a>
                </div>
                @if($order->items->count() > 1)
                <p class="mb-0 small text-muted mt-1">+ {{ $order->items->count() - 1 }} more item(s)</p>
                @endif
            </div>
            @else
             <div class="order-item-preview border-top pt-3 mt-3 text-center">
                 <a href="{{ $link }}" class="btn btn-sm btn-primary fw-semibold">View Details</a>
             </div>
            @endif
            
          </div>
        @empty
          <div class="alert alert-info-modern text-center my-5">
            <i class="fas fa-info-circle me-2"></i> You haven’t placed any orders yet. 
            <a href="{{ url('/') }}" class="alert-link fw-bold">Start Shopping</a>
          </div>
        @endforelse
      </div>
      
      {{-- You can add pagination here if needed --}}

    </div>
  </div>
</section>

{{-- Scripts for Mobile Toggle (Copied from Dashboard) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarWrap = document.getElementById('sidebarWrap');
    
    // Ensure the sidebar toggle functionality is active for the layout
    if (sidebarToggle && sidebarWrap) {
        sidebarToggle.addEventListener('click', function() {
            sidebarWrap.classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        });

        document.addEventListener('click', function(e) {
            if (!sidebarWrap.contains(e.target) && !sidebarToggle.contains(e.target) && sidebarWrap.classList.contains('active')) {
                sidebarWrap.classList.remove('active');
                document.body.classList.remove('sidebar-open');
            }
        });
    }
});
</script>

<style>
/* --- 1. Global & Layout Consistency (From Dashboard) --- */
:root {
    --primary-color: #0d6efd;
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
/* Mobile Toggle Button */
.btn-primary-toggle {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    font-weight: 600;
    width: 100%;
    border-radius: 8px;
    padding: 0.75rem 1rem;
}
/* Modern Card Base */
.card-modern {
    background: var(--card-bg);
    border-radius: 12px;
    border: 1px solid var(--border-color);
    transition: box-shadow 0.3s ease-in-out;
}
.alert-info-modern {
    color: #0c5460;
    background-color: #d1ecf1;
    border-color: #bee5eb;
    padding: 1rem 1.25rem;
    border-radius: .5rem;
}

/* --- 2. Orders List Card (PWA/UX Focus) --- */
.orders-list-modern {
  display: flex;
  flex-direction: column;
  gap: 20px; /* Space between cards */
}
.order-card-modern {
  /* Inherits card-modern styles */
  padding: 20px;
  cursor: pointer;
}
.order-card-modern:hover {
  transform: translateY(-4px); /* More noticeable hover lift */
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
}

/* Order Header & Status */
.order-summary-header h4 {
    font-size: 1.3rem; /* Prominent Order ID */
}
.order-status-badge {
  padding: 8px 12px;
  border-radius: 20px; /* Pill shape */
  font-size: 0.85rem;
  color: #fff;
  min-width: 110px;
  text-align: center;
}

/* Status Color Themes */
.status-pending { background: #ffc107; color: #856404; } /* Yellow/Orange */
.status-shipped { background: #0dcaf0; color: #084298; } /* Cyan/Light Blue */
.status-completed { background: #198754; color: #fff; } /* Green */
.status-cancelled { background: #dc3545; color: #fff; } /* Red */
.status-default { background: #6c757d; color: #fff; } /* Gray */

/* Key Details Grid (Better readability on all screens) */
.order-key-details {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 3 columns desktop */
  gap: 15px;
  padding: 5px 0;
  border-bottom: 1px dashed #eee;
}
.order-key-details .detail-item {
    display: flex;
    flex-direction: column;
}
.order-key-details .label {
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    margin-bottom: 2px;
}
.order-key-details .value {
    font-size: 1rem;
}

/* Item Preview */
.order-item-preview .btn-outline-secondary {
    border-color: var(--border-color);
    color: var(--secondary-color);
}
.order-item-preview .btn-outline-secondary:hover {
    background-color: #f1f1f1;
}

/* --- 3. Mobile / PWA Optimization --- */
@media (max-width: 991px) {
    /* PWA Off-canvas sidebar styles needed here for full functionality */
    .dashboard-grid-container {
        display: block; 
        gap: 0;
    }
    .dashboard-sidebar-wrap {
        /* Mobile off-canvas positioning */
        position: fixed;
        top: 0;
        left: -280px; 
        width: 280px;
        height: 100%;
        background: var(--card-bg);
        z-index: 1050;
        transition: left 0.3s ease;
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        padding-top: 20px;
    }
    .dashboard-sidebar-wrap.active {
        left: 0; 
    }
    body.sidebar-open::after {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1040;
    }
}

@media (max-width: 767px) {
    .order-key-details {
        grid-template-columns: 1fr 1fr; /* 2 columns on mobile */
    }
    .order-key-details .detail-item:last-child {
        /* Show Delivery To item if space allows on tablet/larger mobile */
        display: none !important; 
    }
    .order-status-badge {
        font-size: 0.75rem;
        padding: 6px 10px;
        min-width: 90px;
    }
}
</style>
@endsection