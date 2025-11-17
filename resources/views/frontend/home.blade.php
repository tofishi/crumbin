<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- ✅ Laravel Asset Paths --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('frontend/images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsoive.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>CRUMBIN</title>
    <style>
 #intro {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: #e1cfb7;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}
#intro {
  pointer-events: none;
} 
.crumbin_header--wrapper {
  background: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  z-index: 999;
  padding: 10px 0;
}

.brand-logo {
  font-family: "Poppins", sans-serif;
}

/* CART COUNT (Perfect Circle) */
.cart-count {
  position: absolute;
  top: -8px;
  right: -8px;
  background: #FE9F42;
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

/* MOBILE MENU ICON */
.mobile-menu-toggle {
  font-size: 22px;
  cursor: pointer;
  color: #333;
  transition: color 0.3s ease;
}

.mobile-menu-toggle:hover {
  color: #FE9F42;
}

/* 📱 MOBILE SIDE PANEL */
.mobile-side-menu {
  position: fixed;
  top: 0;
  left: -260px; /* hidden initially */
  width: 260px;
  height: 100vh;
  background: #fff;
  box-shadow: 2px 0 10px rgba(0,0,0,0.15);
  transition: left 0.4s ease;
  z-index: 1000;
  padding-top: 80px;
}

.mobile-side-menu.active {
  left: 0;
}

.mobile-menu-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.mobile-menu-list li {
  border-bottom: 1px solid #eee;
}

.mobile-menu-list li a {
  display: block;
  padding: 14px 20px;
  color: #333;
  text-decoration: none;
  font-family: "Poppins", sans-serif;
  font-weight: 500;
  transition: all 0.3s ease;
}

.mobile-menu-list li a:hover {
  color: #FE9F42;
  background: #f9f9f9;
}

/* Overlay */
.menu-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
  background: rgba(0,0,0,0.4);
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease;
  z-index: 900;
}

.menu-overlay.active {
  opacity: 1;
  visibility: visible;
}

/* HIDE LOGIN BUTTONS ON MOBILE */
@media (max-width: 991px) {
  .desktop-user {
    display: none !important;
  }
}


    </style>
</head>

 
<body>
    <div id="intro">
        <div class="logo-container" id="mainLogo">
            <img src="{{ asset('frontend/images/logo.png') }}" class="cookie" alt="cookie" />
            <div class="text" id="brand">
                <span>C</span><span>R</span><span>U</span><span>M</span><span>B</span><span>I</span><span>N</span>
            </div>
        </div>
    </div>
    <!-- header -->
<header class="crumbin_header--wrapper fixed-top">
  <div class="container">
    <div class="crumbin_header--inner d-flex align-items-center justify-content-between">
      
      <!-- LEFT: LOGO + MENU ICON -->
      <div class="crumbin-left d-flex align-items-center">
        <i class="fa-solid fa-bars-staggered d-lg-none mobile-menu-toggle me-2"></i>
      </div>

      <!-- RIGHT: CART + USER -->
      <div class="navbar-last d-flex align-items-center gap-3">
        @php
          $cartCount = \App\Models\Cart::where(function($q){
            if(auth()->check()) $q->where('user_id', auth()->id());
            else $q->where('session_id', session()->getId());
          })->count();
        @endphp

        <!-- CART -->
        <a href="{{ route('cart.index') }}" class="cart-btn position-relative text-dark">
          <i class="fa fa-shopping-bag fa-lg"></i>
          @if($cartCount > 0)
            <span class="cart-count">{{ $cartCount }}</span>
          @endif
        </a>

        <!-- LOGIN / USER MENU (hidden on mobile) -->
        <div class="desktop-user d-none d-lg-flex align-items-center gap-2">
          @guest
            <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm fw-semibold px-3">Login</a>
            <a href="{{ route('register') }}" class="btn btn-dark btn-sm fw-semibold px-3">Sign Up</a>
          @else
            <div class="dropdown user-menu position-relative">
              <button class="btn btn-outline-dark btn-sm d-flex align-items-center" id="userDropdown">
                <i class="fas fa-user me-2"></i> {{ Str::limit(Auth::user()->name, 12) }}
                <i class="fas fa-chevron-down ms-2 small"></i>
              </button>
              <div class="user-dropdown-menu shadow-sm">
                <a href="{{ route('dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a>
                <a href="{{ route('user.profile') }}"><i class="fa fa-user me-2"></i> Profile</a>
                <hr>
                <form id="logoutForm" action="{{ route('logout') }}" method="POST">@csrf
                  <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                </form>
              </div>
            </div>
          @endguest
        </div>
      </div>
    </div>
  </div>

  <!-- 📱 MOBILE SIDE MENU -->
  <div class="mobile-side-menu">
    <ul class="mobile-menu-list">
      <li><a href="#">Home</a></li>
      <li><a href="#">Shop</a></li>
      <li><a href="#">Product</a></li>
      <li><a href="#">Career</a></li>
      @guest
        <li class="mobile-auth"><a href="{{ route('login') }}">Login</a></li>
        <li class="mobile-auth"><a href="{{ route('register') }}">Sign Up</a></li>
      @endguest
    </ul>
  </div>

  <!-- Overlay -->
  <div class="menu-overlay"></div>
</header>



    <!-- banner section -->
    <!-- HTML -->
    <section class="crumbin_banner--wrapper hidden">
        <video id="myVideo" playsinline autoplay loop muted>
            <source src="{{ asset('frontend/images/Banner-video.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="crumbin_banner--inner">

            </div>
        </div>
    </section>
    <!-- Banner section end -->
    <main>
        <!-- Collection  section start -->
        <section class="crumbin_collection--wrapper">
            <div class="container">
                <div class="crumbin_collection--inner">
                    <div class="collection-head">
                        <h3>Most Loved Collection</h3>
                        <div class="d-flex justify-content-between row">
                            <div class="col-lg-8 col-12">
                                <p>Fashion is in the sky, in the street, fashion has to do with ideas, the way we live,
                                    what
                                    is happening. Check out our new collections!</p>
                            </div>
                            <div class="col-lg-4 col-12 text-lg-end text-start">
                                 <a href="{{ route('shop') }}"> View More Product &nbsp;<span><img src="{{ asset('frontend/images/arrow.png') }}"
                                            alt="arrow"></span>
                            </div></a>
                        </div>  
                    </div>
                    <div class="collection-cards mt-2 ">
@foreach($featuredProducts as $product)
                
 
 @include('frontend.p')
 
             
        @endforeach

                    </div>
              

                </div>
            </div>
        </section>


 
</section>

 

        <!-- collection section end -->
        <!-- know more section start -->
        <section class="crumbin_know--wrapper">
            <div class="know-video">
                <video src="{{ asset('frontend/images/vid-2.mp4') }}" muted autoplay loop></video>

            </div>
            <div class="know-data">

            </div>
            <div class="container">
                <div class="crumbin_know--inner">
                    <div class="know-para">
                        <h3>Get to Know More <br> About Us</h3>
                        <p>We believe fashion is freedom. Born from the idea of <br>individuality, Crumbin is here to
                            help
                            you create an <br> identity that no one else can copy. Be original. Be bold. Be <br>
                            unapologetically
                            you.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- know more section end -->
        <!-- Define section start -->
        <section class="crumbin_define--wrapper">
            <div class="container">
                <div class="crumbin_define--inner">

                    <div class="define-text">
                        <h2>Style That Defines You</h2>
                        <p>We design clothing that empowers. Every cut, every stitch, every fabric—crafted to
                            highlight
                            your individuality. Because real fashion doesn’t follow trends; it creates them.</p>
                        <div class="checkOutCollection mt-2">
                            <a href="{{ route('shop') }}">Check Out Collection &nbsp;<span><img src="{{ asset('frontend/images/arrow.png') }}"
                                        alt="images"></span> </a>
                        </div>
                    </div>
                    <div class="define-images">
                        <div class="define-image-1">
                            <img src="{{ asset('frontend/images/define-1.png') }}" alt="images">
                            <!-- <div class="overlay"></div> -->
                            <p>Street Wear <br> Edge</p>
                        </div>
                        <div class="define-images-2">
                            <img src="{{ asset('frontend/images/define-2.png') }}" alt="images">
                            <p>Minimal<br> Luxe</p>
                            <!-- <div class="overlay"></div>ss -->
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- define section end -->
        <!-- shop section start -->
        <section class="crumbin_shop--wrapper">
            <div class="container">
                <div class="crumbin_shop--inner">
                    <div class="shop_head  text-center ">
                        <h3>SHOP BY STYLE</h3>
                        <P>Fashion is in the sky, in the street, fashion has to do with ideas, the way we live, what is
                            <br>
                            happening. Check out our new collections!
                        </P>
                    </div>
                    <div class="shop-cards">
                        <div class="shop-card">
                            <div class="card-ls">
                                <h3>T SHIRT</h3>
                                <p>From casual tees to elegant blouses, explore tops that complete every outfit.</p>
                                <div class="mt-2">
                                    <button>Shop Tops</button>
                                </div>
                            </div>
                            <div class="card-rs">
                                <img src="{{ asset('frontend/images/shop-1.png') }}" alt="images">
                            </div>
                        </div>
                        <div class="shop-card">
                            <div class="card-ls">
                                <h3>JACKETS</h3>
                                <p>From casual tees to elegant blouses, explore tops that complete every outfit.</p>
                                <div class="mt-2">
                                    <button>Shop Bottom</button>
                                </div>
                            </div>
                            <div class="card-rs">
                                <img src="{{ asset('frontend/images/shop-2.png') }}" alt="images">
                            </div>
                        </div>
                    </div>
                    <div class="shop-cards shop-cards-2">
                        <div class="shop-card">
                            <div class="card-ls">
                                <h3>HOODIES</h3>
                                <p>From casual tees to elegant blouses, explore tops that complete every outfit.</p>
                                <div class="mt-2">
                                    <button>Shop Dresses</button>
                                </div>
                            </div>
                            <div class="card-rs">
                                <img src="{{ asset('frontend/images/shop-1.png') }}" alt="images">
                            </div>
                        </div>
                        <div class="shop-card">
                            <div class="card-ls">
                                <h3>SWEATER</h3>
                                <p>From casual tees to elegant blouses, explore tops that complete every outfit.</p>
                                <div class="mt-2">
                                    <button>Shop Accessories</button>
                                </div>
                            </div>
                            <div class="card-rs">
                                <img src="{{ asset('frontend/images/shop-2.png') }}" alt="images">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- shop section end -->
        <!-- trending section start -->
        <section class="crumbin_trending--wrapper">
            <div class="container">
                <div class="crumbin_trending--inner">
                    <div class="collection-head">
                        <h3>Trending Collection</h3>
                        <div class="d-flex justify-content-between row">
                            <div class="col-lg-8 col-12">
                                <p>Fashion is in the sky, in the street, fashion has to do with ideas, the way we live,
                                    what
                                    is happening. Check out our new collections!</p>
                            </div>
                            <div class="col-lg-4 col-12 text-lg-end text-start">
                                <a href="{{ route('shop') }}"> View More Product &nbsp;<span><img src="{{ asset('frontend/images/arrow.png') }}"
                                            alt="arrow"></span>
                            </div></a>
                        </div>
                    </div>
                    <div class="collection-cards mt-2 ">
@forelse($bestSellers as $product)
    @include('frontend.p')
                         @empty
          <p class="text-center text-muted">No best sellers found.</p>
        @endforelse
                   


                    </div>


                </div>
            </div>
        </section>
        <!-- trending section end -->
        <!-- voice section start -->
        <section class="crumbin_voices--wrapper">
            <div class="voices-underline"> </div>
            <div class="container">
                <div class="crumbin_voices--inner">
                    <div class="voices-ls">
                        <h3>Voices of Our Tribe</h3>
                        <p>Real people. Real stories. Real style. Here’s what our tribe says about their Crumbin
                            experience.</p>
                    </div>
                    <div class="voices-rs">
                        <swiper-container class="mySwiper" slides-per-view="2" space-between="1" free-mode="true"
                         breakpoints='{"0": { "slidesPerView": 1 }, "768": {"slidesPerView":2}}'>
                            <swiper-slide>,
                                <div class="voices-md">
                                    <div class="md-head">
                                        <div> <img src="{{ asset('frontend/images/photo.png') }}" alt="img"> </div>
                                        <div>
                                            <h4>Sarah Jhonson</h4>
                                            <p>San Fransisco, CA</p>
                                        </div>
                                    </div>
                                    <div class="md-bottom">
                                        <p>Super fast delivery, great <br> material, and I’m simply loving <br>it!
                                            Looking forward to my next <br> purchase.</p>
                                    </div>
                                </div>
                            </swiper-slide>
                            <swiper-slide>
                                <div class="voices-md">
                                    <div class="md-head">
                                        <div> <img src="{{ asset('frontend/images/voices-2.png') }}" alt="img"
                                                style="border-radius: 50%;">
                                        </div>
                                        <div>
                                            <h4>Emily Rose</h4>
                                            <p>Seattle, WA</p>
                                        </div>
                                    </div>
                                    <div class="md-bottom">
                                        <p>This sweater is a vibe! Haven’t <br>even washed it yet and already <br>
                                            getting compliments. Totally <br> worth it!</p>
                                    </div>
                                </div>
                            </swiper-slide>
                            <swiper-slide>
                                <div class="voices-md">
                                    <div class="md-head">
                                        <div> <img src="{{ asset('frontend/images/voices-2.png') }}" alt="img"
                                                style="border-radius: 50%;">
                                        </div>
                                        <div>
                                            <h4>Emily Rose</h4>
                                            <p>Seattle, WA</p>
                                        </div>
                                    </div>
                                    <div class="md-bottom">
                                        <p>This sweater is a vibe! Haven’t <br>even washed it yet and already <br>
                                            getting compliments. Totally <br> worth it!</p>
                                    </div>
                                </div>
                            </swiper-slide>
                            <swiper-slide>
                                <div class="voices-md">
                                    <div class="md-head">
                                        <div> <img src="{{ asset('frontend/images/voices-2.png') }}" alt="img"
                                                style="border-radius: 50%;">
                                        </div>
                                        <div>
                                            <h4>Emily Rose</h4>
                                            <p>Seattle, WA</p>
                                        </div>
                                    </div>
                                    <div class="md-bottom">
                                        <p>This sweater is a vibe! Haven’t <br>even washed it yet and already <br>
                                            getting compliments. Totally <br> worth it!</p>
                                    </div>
                                </div>
                            </swiper-slide>



                        </swiper-container>
                        <div class="voice-arrow">

                            <img src="{{ asset('frontend/images/arrow.png') }}" alt="images" class="first-arrow"
                                slot="navigation-prev">

                            <img src="{{ asset('frontend/images/arrow.png') }}" alt="images" class="second-arrow"
                                slot="navigation-next">

                        </div>
                        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>



                    </div>
                </div>
            </div>
            <div class="voices-underline"> </div>
        </section>
        <!-- voice section end -->

    </main>
    <!-- footer -->
    <footer class="crumbin_footer--wrapper">
        <div class="container">
            <div class="crumbin_footer--inner">
                <div class="footer-ls">
                    <div class="footer-logo">
                        <img src="{{ asset('frontend/images/footer-logo.png') }}" alt="logo">
                    </div>
                    <div class="footer-para">
                        <p>At Crumbin, we believe fashion is more than clothing—it’s your identity. Our collections
                            combine comfort, quality, and bold design to help you express who you truly are. </p>
                    </div>
                    <div class="footer-media">
                        <a href="#"> <img src="{{ asset('frontend/images/youtube.png') }}" alt="img"></a>
                        <a href="#"> <img src="{{ asset('frontend/images/x (1).png') }}" alt="img"></a>
                        <a href="#"> <img src="{{ asset('frontend/images/Frame 1000003727.png') }}" alt="img"></a>
                        <a href="#"> <img src="{{ asset('frontend/images/Frame 1000003728.png') }}" alt="img"></a>
                        <a href="#"> <img src="{{ asset('frontend/images/Frame 1000003729.png') }}" alt="img"></a>
                    </div>
                </div>
                <div class="footer-rs">

                    <ul>
                        <p>Contact Us</p>
                        <a href="#">
                            <li>Home</li>
                        </a>
                        <a href="#">
                            <li>Shop</li>
                        </a>
                        <a href="#">
                            <li>Product</li>
                        </a>
                        <a href="#">
                            <li>Career</li>
                        </a>
                    </ul>
                    <ul>
                        <p>Help</p>
                        <a href="#">
                            <li>How to shop</li>
                        </a>
                        <a href="#">
                            <li>FAQ</li>
                        </a>
                        <a href="#">
                            <li>Terms and Check</li>
                        </a>
                        <a href="#">
                            <li>Returns and Refunds</li>
                        </a>
                    </ul>
                    <ul>
                        <p>Contact Us</p>
                        <a href="#">
                            <li>Crumbin.com</li>
                        </a>
                        <a href="#">
                            <li>+67812309019</li>
                        </a>
                        <a href="#">
                            <li>Everyday 7/24</li>
                        </a>
                        <a href="#">
                            <li>Everyday | 08:00 - 23:00</li>
                        </a>
                    </ul>
                </div>
            </div>
            <div class="footer-last">
                <p>© Copyright 2025. All rights reserved.</p>
                <div>
                    <p>Privacy Policy</p>
                    <p>Shipping Policy</p>
                </div>
            </div>
        </div>
    </footer>
    {{-- ✅ Laravel JS Assets --}}
    <script src="{{ asset('frontend/js/script.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.js') }}"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 1000,
            offset: 300,
        });
    </script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    document.querySelectorAll('.add-cart').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
    btn.style.background = '#28a745';
    btn.style.color = '#fff';
    setTimeout(() => {
      btn.innerHTML = '<i class="fa-solid fa-cart-plus"></i> Add to Cart';
      btn.style.background = '#fff';
      btn.style.color = '#491C0B';
    }, 1500);
  });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const menuToggle = document.querySelector(".mobile-menu-toggle");
  const mobileMenu = document.querySelector(".mobile-side-menu");
  const overlay = document.querySelector(".menu-overlay");

  menuToggle.addEventListener("click", () => {
    mobileMenu.classList.toggle("active");
    overlay.classList.toggle("active");
  });

  overlay.addEventListener("click", () => {
    mobileMenu.classList.remove("active");
    overlay.classList.remove("active");
  });
});
</script>

</body>

</html>
