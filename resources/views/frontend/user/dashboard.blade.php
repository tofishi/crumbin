@extends('frontend.layout.app')

@section('title', 'My Dashboard')

@section('content')

@php
    // --- Blade Variable Preparation (Kept and slightly enhanced) ---
    $user = Auth::user();
    $name = $user->first_name ?? 'User';
    $email = $user->email ?? 'user@email.com';
    $phone = $user->phone ?? '+966-123456789';
    $profilePhoto = $user->profile_photo ?? null;

    // Avatar Logic (Enhanced for better distribution of colors)
    $initials = collect(explode(' ', $name))->map(fn($word) => strtoupper(substr($word, 0, 1)))->join('');
    // Modern, appealing color palette
    $colors = ['#1d4ed8', '#059669', '#9d174d', '#ea580c', '#4338ca']; 
    $bg = $colors[(crc32($initials) % 100) % count($colors)]; // Better distribution
    
    // Placeholder Data for Stats (Replace with actual backend counts)
    $stats = [
        ['icon' => 'fas fa-box-open', 'count' => 12, 'label' => 'Total Orders', 'color' => 'blue'],
        ['icon' => 'fas fa-truck', 'count' => 3, 'label' => 'Pending Delivery', 'color' => 'orange'],
        ['icon' => 'fas fa-check-circle', 'count' => 9, 'label' => 'Completed Orders', 'color' => 'green'],
        ['icon' => 'fas fa-heart', 'count' => 5, 'label' => 'Wishlist Items', 'color' => 'red'],
    ];

    // Placeholder Data for Activity (Replace with actual backend data)
    $activity = [
        ['icon' => 'fas fa-box-open', 'text' => 'Order **#1045** delivered successfully.', 'time' => '1 hour ago'],
        ['icon' => 'fas fa-truck', 'text' => 'Order **#1046** is out for delivery.', 'time' => '3 hours ago'],
        ['icon' => 'fas fa-heart', 'text' => 'Added “Chocolate Cookies” to your **wishlist**.', 'time' => 'Yesterday'],
        ['icon' => 'fas fa-user', 'text' => '**Profile information** was updated.', 'time' => '2 days ago'],
    ];
@endphp

<section class="user-dashboard-area py-4 py-lg-5">
  <div class="container dashboard-grid-container">

    {{-- 1. Mobile Sidebar Toggle (Hidden on Desktop) --}}
    <button class="btn btn-primary-toggle d-lg-none mb-4" id="sidebarToggle">
      <i class="fas fa-bars me-2"></i> Menu
    </button>
    
    {{-- 2. LEFT SIDEBAR (Desktop: 3/12, Mobile: Off-canvas) --}}
    <div class="dashboard-sidebar-wrap" id="sidebarWrap">
        @include('frontend.user.partial.sidebar')
    </div>

    {{-- 3. MAIN DASHBOARD CONTENT (Desktop: 9/12) --}}
    <div class="dashboard-main-content">
      
      <h1 class="main-title mb-4 pb-2 border-bottom d-none d-lg-block">Hello, {{ $name }}!</h1>

      {{-- Profile Summary Header (Prominent on Mobile) --}}
      <div class="profile-summary-card shadow-sm mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex align-items-center">
            @if($profilePhoto)
              <img src="{{ asset('storage/' . $profilePhoto) }}" alt="Profile" class="profile-avatar-lg me-3">
            @else
              <div class="profile-avatar-lg me-3" style="background: {{ $bg }}">{{ $initials }}</div>
            @endif
            <div class="details">
              <h2 class="fw-bold text-dark mb-1">{{ $name }}</h2>
              <p class="text-muted mb-0"><i class="fas fa-envelope-open me-2 text-primary"></i> {{ $email }}</p>
              <p class="text-muted mb-0 d-none d-sm-block"><i class="fas fa-phone me-2 text-primary"></i> {{ $phone }}</p>
            </div>
          </div>
          <button class="btn btn-sm btn-outline-primary fw-semibold mt-3 mt-md-0 px-4" 
                  onclick="window.location.href='{{ url('/profile') }}'">
            <i class="fas fa-pencil-alt me-1"></i> Manage Profile
          </button>
        </div>
      </div>

      {{-- Stats Cards (Use Bootstrap Grid for Responsiveness) --}}
      <h3 class="section-title mb-3">🚀 Quick Stats</h3>
      <div class="row g-3 g-md-4 mb-5">
        @foreach($stats as $stat)
        <div class="col-6 col-md-3">
            <div class="stats-card-modern p-4 text-center shadow-sm card-{{ $stat['color'] }}">
                <i class="{{ $stat['icon'] }} fa-3x mb-2"></i>
                <h3 class="fw-bolder mb-0 mt-2">{{ $stat['count'] }}</h3>
                <p class="mb-0 text-muted small">{{ $stat['label'] }}</p>
            </div>
        </div>
        @endforeach
      </div>

      {{-- Recent Activity (Scrollable/Better visual) --}}
      <h3 class="section-title mb-3">📰 Recent Activity</h3>
      <div class="recent-activity-wrap card-modern p-4 shadow-sm">
        @forelse($activity as $item)
        <div class="activity-item-modern d-flex align-items-start py-3 border-bottom">
            <i class="{{ $item['icon'] }} me-3 fa-lg text-primary flex-shrink-0 mt-1"></i>
            <div class="flex-grow-1">
                <p class="mb-0 text-dark">{!! $item['text'] !!}</p>
                <small class="text-muted">{{ $item['time'] }}</small>
            </div>
        </div>
        @empty
        <div class="alert alert-info-modern mb-0 text-center">No recent activity to show.</div>
        @endforelse
        <div class="text-center pt-3">
             <a href="{{ url('/orders') }}" class="text-primary fw-semibold small">View All Orders <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection

{{-- Scripts for Mobile Toggle --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarWrap = document.getElementById('sidebarWrap');
    
    if (sidebarToggle && sidebarWrap) {
        sidebarToggle.addEventListener('click', function() {
            sidebarWrap.classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        });

        // Close sidebar when clicking outside (mobile UX)
        document.addEventListener('click', function(e) {
            if (!sidebarWrap.contains(e.target) && !sidebarToggle.contains(e.target) && sidebarWrap.classList.contains('active')) {
                sidebarWrap.classList.remove('active');
                document.body.classList.remove('sidebar-open');
            }
        });
    }
});
</script>

{{-- Modern CSS Styles for UX/PWA --}}
<style>
/* --- 1. Global & Layout --- */
:root {
    --primary-color: #0d6efd;
    --secondary-color: #6c757d;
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
.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #343a40;
}
.card-modern {
    background: var(--card-bg);
    border-radius: 12px;
    border: 1px solid var(--border-color);
}
.btn-primary-toggle {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    font-weight: 600;
    width: 100%;
    border-radius: 8px;
    padding: 0.75rem 1rem;
}

/* --- 2. Grid Setup (Desktop UX) --- */
.dashboard-grid-container {
    display: flex;
    gap: 1.5rem; /* Spacing between sidebar and main content */
    max-width: 1400px;
    margin: auto;
}
.dashboard-sidebar-wrap {
    flex-shrink: 0;
    width: 250px; /* Fixed width for sidebar on desktop */
}
.dashboard-main-content {
    flex-grow: 1;
    min-width: 0; /* Ensures content doesn't overflow */
}

/* --- 3. Profile Summary --- */
.profile-summary-card {
    background: var(--card-bg);
    padding: 20px;
    border-radius: 12px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}
.profile-avatar-lg {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
    flex-shrink: 0;
}

/* --- 4. Stats Cards (Best UX) --- */
.stats-card-modern {
    background: var(--card-bg);
    border-radius: 12px;
    transition: all 0.2s;
    border: 1px solid var(--border-color);
}
.stats-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1) !important;
}
.stats-card-modern i {
    opacity: 0.7;
}

/* Color accents based on data type */
.card-blue i { color: #1d4ed8; }
.card-orange i { color: #ea580c; }
.card-green i { color: #059669; }
.card-red i { color: #9d174d; }

/* --- 5. Activity List --- */
.activity-item-modern {
    transition: background-color 0.1s;
}
.activity-item-modern:not(:last-child) {
    border-bottom: 1px dashed var(--border-color) !important;
}
.activity-item-modern:hover {
    background-color: #fcfdff;
}

/* --- 6. Mobile / PWA Optimization (User-Friendly Mobile Experience) --- */
@media (max-width: 991px) {
    .dashboard-grid-container {
        display: block; /* Stack layout on mobile */
        gap: 0;
    }
    .user-dashboard-area {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    
    /* Off-canvas Sidebar for PWA feel */
    .dashboard-sidebar-wrap {
        position: fixed;
        top: 0;
        left: -280px; /* Hide off-screen */
        width: 280px;
        height: 100%;
        background: var(--card-bg);
        z-index: 1050;
        transition: left 0.3s ease;
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        padding-top: 20px;
    }
    .dashboard-sidebar-wrap.active {
        left: 0; /* Slide in */
    }

    /* Overlay when sidebar is open */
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

    /* Hide desktop specific elements */
    .main-title {
        display: none !important;
    }
}
</style>