<!doctype html>

<html
  lang="en"
  class="layout-wide customizer-hide"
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

    <title>{{ $title ?? 'RED Hospitality & Leisure' }}</title>


    <meta name="description" content="" />

    <!-- Favicon -->
 
<link rel="icon" type="image/png" href="{{ asset('admin/img/favicon/favicon-96x96.png') }}" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="{{ asset('admin/img/favicon/favicon.svg') }}" />
<link rel="shortcut icon"  type="image/x-icon" href="{{ asset('admin/img/favicon/favicon.ico') }}" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('admin/img/favicon/apple-touch-icon.png') }}" />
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

    <!-- Vendor -->
    <link rel="stylesheet" href="{{ asset('admin/vendor/libs/@form-validation/form-validation.css') }}" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('admin/vendor/css/pages/page-auth.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('admin/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{ asset('admin/vendor/js/template-customizer.js') }}"></script>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <script src="{{ asset('admin/js/config.js') }}"></script>
  </head>

<body style="background: black;">

    @include('admin.auth.layout.header')

    <main>
        @yield('content')
    </main>

    @include('admin.auth.layout.footer')
   

   <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/theme.js -->

    <script src="{{ asset('admin/vendor/libs/jquery/jquery.js') }}"></script>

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
    <script src="{{ asset('admin/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('admin/vendor/libs/@form-validation/auto-focus.js') }}"></script>

    <!-- Main JS -->

 
 
    <!-- Page JS -->

    <script src="{{ asset('admin/logics/auth/login.js') }}"></script>
  </body>
</html> 
