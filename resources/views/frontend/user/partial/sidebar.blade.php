<div class="account-sidebar">
  <div class="user-section">
    @if(Auth::user()->profile_photo)
      <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="User">
    @else
      @php
        $name = Auth::user()->first_name ?? 'User';
        $initials = collect(explode(' ', $name))->map(fn($word) => strtoupper(substr($word, 0, 1)))->join('');
        $colors = ['#491c0a','#f08a24','#a65d2b','#cfa36c','#8b4513'];
        $bg = $colors[crc32($initials) % count($colors)];
      @endphp
      <div class="avatar" style="background: {{ $bg }}">{{ $initials }}</div>
    @endif
    <h4>{{ Auth::user()->first_name ?? 'User Name' }}</h4>
    <p>{{ Auth::user()->email ?? 'user@email.com' }}</p>
  </div>

  <div class="account-menu">
    <a href="{{ url('/profile') }}" class="{{ request()->is('profile') ? 'active' : '' }}">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="{{ url('/orders') }}" class="{{ request()->is('orders') ? 'active' : '' }}">
      <i class="fas fa-box"></i> My Orders
    </a>
    <a href="{{ url('/address') }}" class="{{ request()->is('address') ? 'active' : '' }}">
      <i class="fas fa-map-marker-alt"></i> My Addresses
    </a>
    <a href="{{ url('/shop') }}" class="{{ request()->is('shop') ? 'active' : '' }}">
      <i class="fas fa-user"></i> Shop
    </a>
    <form id="logoutForm" action="{{ route('logout') }}" method="POST">
      @csrf
      <a href="#" class="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </form>
  </div>
</div>
