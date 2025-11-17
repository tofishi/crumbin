<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUMBIN</title>

    {{-- ✅ Laravel Asset Paths --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsoive.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('frontend/images/logo.png') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">

</head>

<body>
    {{-- ✅ Intro Animation - visible only on Home --}}
   <div id="intro" >
        <div class="logo-container {{ Request::is('/') ? '' : 'd-none' }}" id="mainLogo" >
            <img src="{{ asset('frontend/images/logo.png') }}" class="cookie" alt="cookie" />
            <div class="text" id="brand">
                <span>C</span><span>R</span><span>U</span><span>M</span><span>B</span><span>I</span><span>N</span>
            </div>
        </div>
    </div>
    {{-- ✅ Header --}}
    @include('frontend.layout.header')

    {{-- ✅ Main Page Content --}}
    @yield('content')

    {{-- ✅ Footer --}}
    @include('frontend.layout.footer')

    {{-- ✅ Login / Signup Modal --}}
    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4 rounded-4">
                <h5 class="text-center mb-3">Welcome to Crumbin</h5>
                <ul class="nav nav-tabs mb-3" id="authTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#register">Signup</a>
                    </li>
                </ul>

                <div class="tab-content">
                    {{-- Login Form --}}
                    <div class="tab-pane fade show active" id="login">
                        <form id="loginForm">
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Login</button>
                        </form>
                    </div>

                    {{-- Signup Form --}}
                    <div class="tab-pane fade" id="register">
                        <form id="signupForm">
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Sign Up</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- ✅ jQuery first --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('frontend/js/script.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.21/lodash.min.js"></script>





{{-- ✅ Bootstrap bundle (with Popper for dropdowns) --}}


{{-- ✅ AOS animations --}}
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>

{{-- ✅ Your local scripts --}}


{{-- ✅ SweetAlert2 for toast notifications --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- ✅ Initialize AOS --}}

    <script>
        // Initialize AOS Animations
        AOS.init({
            duration: 1000,
            offset: 200,
        });

        // Add to Cart AJAX
        $(document).ready(function () {
            $('.addToCart').on('click', function (e) {
                e.preventDefault();
                let productId = $(this).data('id');

                $.ajax({
                    url: "{{ url('/add-to-cart') }}/" + productId,
                    method: 'POST',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function (response) {
                        // Optional: You can add a SweetAlert instead of alert()
                        

                        // Optional: Update Cart Badge Dynamically
                        if (response.cart_count !== undefined) {
                            $('.cart-count').text(response.cart_count).show();
                        }
                    },
                    error: function () {
                        alert('Something went wrong, please try again!');
                    }
                });
            });
        });
    </script>


<script>
$('.logoutBtn').on('click', function(e){
  e.preventDefault();
  Swal.fire({
    icon: 'warning',
    title: 'Are you sure you want to logout?',
    showCancelButton: true,
    confirmButtonColor: '#491c0a',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, Logout'
  }).then((result) => {
    if (result.isConfirmed) $('#logoutForm').submit();
  });
});
</script>
<script>
$(function(){

  // 🧭 Sticky Shadow on Scroll
  $(window).on('scroll', function(){
    if($(this).scrollTop() > 40){
      $('#mainHeader').addClass('header-scrolled');
    } else {
      $('#mainHeader').removeClass('header-scrolled');
    }
  });

  // 👤 Custom Dropdown Animation
  $('.user-btn').on('click', function(e){
    e.stopPropagation();
    $('.user-dropdown-menu').not($(this).next()).removeClass('show');
    $(this).next('.user-dropdown-menu').toggleClass('show');
  });
  $(document).on('click', function(){
    $('.user-dropdown-menu').removeClass('show');
  });

  // ☰ Mobile Offcanvas Menu
  $('#menuToggle').on('click', function(){
    $('#mobileNav').addClass('open');
    $('body').css('overflow', 'hidden');
  });
  $('#closeMenu, #mobileNav .mobile-link').on('click', function(){
    $('#mobileNav').removeClass('open');
    $('body').css('overflow', 'auto');
  });
});
</script>

<script>
$(document).ready(function() {
    $('.addToCart').on('click', function(e) {
        e.preventDefault();

        let productId = $(this).data('id');

        $.ajax({
            url: "{{ url('/add-to-cart') }}/" + productId,
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
  
                const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  iconColor: '#fff',
  customClass: {
    popup: 'colored-toast'
  },
  showConfirmButton: false,
  timer: 1800,
  timerProgressBar: true
});

Toast.fire({
  icon: 'success',
  title: 'Added to cart successfully!'
});

            },
            error: function() {
                alert('Something went wrong, please try again!');
            }
        });
    });
});
</script>
 
</body>
</html>
