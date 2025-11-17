<header id="mainHeader" class="crumbin-header fixed-top bg-white shadow-sm">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center py-3">

      {{-- 🍪 LOGO --}}
      <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
        <img src="{{ asset('frontend/images/logo.png') }}" alt="Crumbin" height="48" class="me-2 logo-animate">
        <h4 class="m-0 text-dark fw-bold d-none d-md-block brand-text">CRUMBIN</h4>
      </a>

      {{-- 🧭 DESKTOP NAV --}}
      <nav class="d-none d-lg-block">
        <ul class="d-flex list-unstyled gap-4 m-0">
          <li><a href="{{ url('/') }}" class="nav-link px-2 {{ request()->is('/') ? 'active' : '' }}">Home</a></li>
          <li><a href="{{ url('/shop') }}" class="nav-link px-2 {{ request()->is('shop') ? 'active' : '' }}">Shop</a></li>
          <li><a href="{{ url('/about') }}" class="nav-link px-2 {{ request()->is('about') ? 'active' : '' }}">About</a></li>
          <li><a href="{{ url('/contact') }}" class="nav-link px-2 {{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
      </nav>

      {{-- 🔹 RIGHT SIDE (CART + USER) --}}
      <div class="d-flex align-items-center gap-3">

        {{-- 🛒 CART BUTTON --}}
        @php
          $cartCount = \App\Models\Cart::where(function($q){
            if(auth()->check()) $q->where('user_id', auth()->id());
            else $q->where('session_id', session()->getId());
          })->count();
        @endphp
        <a href="{{ route('cart.index') }}" class="position-relative cart-btn d-flex align-items-center justify-content-center text-dark">
          <i class="fa fa-shopping-bag fa-lg"></i>
          @if($cartCount > 0)
            <span class="cart-count badge bg-danger rounded-circle">{{ $cartCount }}</span>
          @endif
        </a>

        {{-- 👤 USER MENU --}}
        @guest
          <a href="{{ route('login') }}" class="btn btn-sm btn-outline-dark px-3 fw-semibold">Login</a>
          <a href="{{ route('register') }}" class="btn btn-sm btn-dark px-3 fw-semibold">Sign Up</a>
        @else
          <div class="dropdown user-menu">
            <button class="btn btn-outline-dark d-flex align-items-center user-btn" id="userDropdown" type="button">
              <i class="fas fa-user me-2"></i> {{ Str::limit(Auth::user()->name, 12) }}
              <i class="fas fa-chevron-down ms-2 small"></i>
            </button>

            <div class="user-dropdown-menu">
              <a href="{{ route('dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a>
              <a href="{{ route('user.profile') }}"><i class="fa fa-user me-2"></i> Profile</a>
              <hr>
              <form id="logoutForm" action="{{ route('logout') }}" method="POST">@csrf
                <button type="submit"  class="logoutBtn logout-btn">
                  <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
              </form>
            </div>
          </div>
        @endguest

        {{-- ☰ MOBILE MENU --}}
        <button class="btn d-lg-none" id="menuToggle"><i class="fa fa-bars fa-lg"></i></button>
      </div>
    </div>
  </div>

  {{-- 📱 MOBILE NAV (OFFCANVAS) --}}
  <div id="mobileNav" class="offcanvas-menu">
    <div class="offcanvas-content p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0 fw-bold text-dark">Menu</h5>
        <i class="fa fa-times fa-lg text-dark closeMenu" id="closeMenu"></i>
      </div>
      <ul class="list-unstyled">
        <li><a href="{{ url('/') }}" class="mobile-link">Home</a></li>
        <li><a href="{{ url('/shop') }}" class="mobile-link">Shop</a></li>
        <li><a href="{{ url('/about') }}" class="mobile-link">About</a></li>
        <li><a href="{{ url('/contact') }}" class="mobile-link">Contact</a></li>
        <hr>
        @auth
          <li><a href="{{ route('dashboard') }}" class="mobile-link">Dashboard</a></li>
          <li><a href="{{ route('user.profile') }}" class="mobile-link">Profile</a></li>
          <form id="logoutForm" action="{{ route('logout') }}" method="POST">@csrf
            <button type="submit"  class="btn btn-link mobile-link text-start logoutBtn"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
          </form>
        @else
          <li><a href="{{ route('login') }}" class="mobile-link">Login</a></li>
          <li><a href="{{ route('register') }}" class="mobile-link">Sign Up</a></li>
        @endauth
      </ul>
    </div>
  </div>
</header>


