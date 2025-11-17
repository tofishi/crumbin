<!doctype html>

<html
  lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-skin="default"
data-assets-path="{{ asset('admin') }}"
  data-template="vertical-menu-template"
  data-bs-theme="light">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Crumbin - Admin</title>

    <meta name="description" content="" />

    <!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('admin/img/favicon/favicon-96x96.png') }}" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="{{ asset('admin/img/favicon/favicon.svg') }}" />
<link rel="shortcut icon"  type="image/x-icon" href="{{ asset('admin/img/favicon/favicon.ico') }}" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('admin/img/favicon/apple-touch-icon.png') }}" />
<!-- <link rel="manifest" href="/site.webmanifest" /> -->

<meta name="apple-mobile-web-app-title" content="Red Leisure" />
<link rel="manifest" href="{{ asset('admin/img/favicon/site.webmanifest') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/iconify-icons.css') }}" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->

    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/node-waves/node-waves.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/pickr/pickr-themes.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/demo.css') }}" />

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <!-- endbuild -->

    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/apex-charts/apex-charts.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/swiper/swiper.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/flag-icons.css') }}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('admin/vendor/css/pages/cards-advance.css') }}" />

       <link rel="stylesheet" href="{{ asset('admin/vendor/libs/flatpickr/flatpickr.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/select2/select2.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('admin/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <!-- <script src="{{ asset('admin/vendor/js/template-customizer.js') }}"></script> -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <script src="{{ asset('admin/js/config.js') }}"></script>
   
  </head>
 
  <body>
@include('admin.layout.header')



    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

@include('admin.layout.sidebar')
        <div class="menu-mobile-toggler d-xl-none rounded-1">
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
            <i class="ti tabler-menu icon-base"></i>
            <i class="ti tabler-chevron-right icon-base"></i>
          </a>
        </div>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
@include('admin.layout.header')

          
          <!-- / Navbar -->

    <main>
        @yield('content')
    </main>



         <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>

      <!-- Drag Target Area To SlideIn Menu On Small Screens -->
      <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->
    @include('admin.layout.footer')
   
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
    $(document).ready(function () {
        $('#reportTable').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']], // Order by S.No. (ID) descending
            language: {
                // Customize pagination, search, etc. messages if needed
                search: "Search logs:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    });
</script>

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/theme.js -->

 
    <script src="{{ asset('admin/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('admin/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/node-waves/node-waves.js') }}"></script>

    <script src="{{ asset('admin/vendor/libs/@algolia/autocomplete-js.js') }}"></script>

    <script src="{{ asset('admin/vendor/libs/pickr/pickr.js') }}"></script>

    <script src="{{ asset('admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('admin/vendor/libs/hammer/hammer.js') }}"></script>

    <script src="{{ asset('admin/vendor/libs/i18n/i18n.js') }}"></script>

    <script src="{{ asset('admin/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('admin/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/swiper/swiper.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
  <script src="{{ asset('admin/vendor/libs/cleave-zen/cleave-zen.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/select2/select2.js') }}"></script>

    <!-- Main JS -->

    <script src="{{ asset('admin/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('admin/js/dashboards-analytics.js') }}"></script>

    <!-- Page JS -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     
    <script src="{{ asset('admin/js/form-layouts.js') }}"></script>
    <script src="{{ asset('admin/logics/report/create_report.js') }}"></script> 
    <script src="{{ asset('admin/logics/categories/index.js') }}"></script> 
    <script src="{{ asset('admin/logics/sub-categories/index.js') }}"></script> 
    <script src="{{ asset('admin/logics/products/index.js') }}"></script> 
        

    <script>
  function logoutConfirm() {
    Swal.fire({
      title: 'Are you sure?',
      text: "You want to logout!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, logout',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "{{ route('admin.logout') }}";
      }
    });
  }
</script>

  </body>
</html>

 
 
 
 
 
 
 
 
 

 