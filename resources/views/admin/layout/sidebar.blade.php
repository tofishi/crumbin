      <aside id="layout-menu" class="layout-menu menu-vertical menu">
  <div class="app-brand demo">
    <a href="#" class="app-brand-link">
      <span class="app-brand-logo demo" style="width: 100%;background-color: #491c0b;padding: 10px;border-radius: 10px;">
          <img src="{{ asset('admin/img/logo/light-logo.png') }}" style="width:100%">
      </span>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboards -->
    @php
      $dashboardActive = request()->routeIs('dashboard') || request()->routeIs('report.create') || request()->routeIs('report-logs') || request()->routeIs('summary');
    @endphp

    <!-- <li class="menu-item {{ $dashboardActive ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-smart-home"></i>
        <div data-i18n="Dashboards">Dashboards</div>
       </a>

      <ul class="menu-sub">
       
      </ul>
    </li> -->
 <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
  
          <a href="{{ route('dashboard') }}" class="menu-link">
              <i class="menu-icon icon-base ti tabler-smart-home"></i>
            <div>Overview</div>
          </a>
        </li>


      <li class="menu-item {{ request()->routeIs('category.*') ? 'open active' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon fas fa-folder"></i>
        <div>Category</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('category.index') ? 'active' : '' }}">
            <a href="{{ route('category.index') }}" class="menu-link">All Categories</a>
        </li>
        <li class="menu-item {{ request()->routeIs('category.create') ? 'active' : '' }}">
            <a href="{{ route('category.create') }}" class="menu-link">Add Category</a>
        </li>
    </ul>
</li>




      <li class="menu-item {{ request()->routeIs('sub-category.*') ? 'open active' : '' }}">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon fas fa-folder"></i>
          <div>Sub Category</div>
          </a>
          <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('sub-category.index') ? 'active' : '' }}">
          <a href="{{ route('sub-category.index') }}" class="menu-link">All Sub Categories</a>
          </li>
          <li class="menu-item {{ request()->routeIs('sub-category.create') ? 'active' : '' }}">
          <a href="{{ route('sub-category.create') }}" class="menu-link">Add Sub Category</a>
          </li>
          </ul>
      </li>


         <li class="menu-item {{ request()->routeIs('products.*') ? 'open active' : '' }}">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon fas fa-folder"></i>
          <div>Products</div>
          </a>
          <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
          <a href="{{ route('products.index') }}" class="menu-link">Products</a>
          </li>
          <li class="menu-item {{ request()->routeIs('products.create') ? 'active' : '' }}">
          <a href="{{ route('products.create') }}" class="menu-link">Add Products</a>
          </li>
          </ul>
      </li>


        

    
    <!-- Apps & Pages -->
    <li class="menu-header small">
      <span class="menu-header-text" data-i18n="Apps & Pages">Apps &amp; Pages</span>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link" onclick="logoutConfirm()">
        <i class="icon-base ti tabler-logout tabler-file-description"></i>
        <div>Logout</div>
      </a>
    </li>
  </ul>
</aside>

