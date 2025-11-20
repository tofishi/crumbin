@extends('frontend.layout.app')

@section('content')

<style>
.filter-sidebar{background:#fff;border-radius:12px;padding:18px;box-shadow:0 4px 16px rgba(0,0,0,.05);}
.accordion-button:focus{box-shadow:none;}
.accordion-button:not(.collapsed){background:#fdf5ef;color:#f08a24;}
.subcategory-link.active{color:#f08a24;font-weight:600;}
.product-card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.05);}
.product-card img{width:100%;height:300px;object-fit:cover;}
.loading-overlay{display:flex;align-items:center;justify-content:center;min-height:280px;}
.loading-overlay .spinner-border{color:#f08a24;width:2.5rem;height:2.5rem;}
.size-btn.active,.color-swatch.active{background:#f08a24!important;color:#fff!important;border-color:#f08a24!important;}
.color-swatch{border:1px solid #ddd;border-radius:50%;width:26px;height:26px;}
</style>

<section class="py-5 bg-light text-center border-bottom" style="padding-top:140px !important; padding-bottom:40px !important;">
  <div class="container">
    <h1 class="fw-bold">Shop Collection</h1>
    <p class="text-muted">Filter instantly by category, price range</p>
  </div>
</section>

<div class="container my-5">
  <div class="row">
    <!-- FILTER SIDEBAR -->
    <aside class="col-lg-3 mb-4">
      <div class="filter-sidebar">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="mb-0">Filters</h5>
          <button id="clearAll" class="btn btn-sm btn-link text-danger">Clear</button>
        </div>

        <div class="accordion" id="catAccordion">
          @foreach($categories as $cat)
          <div class="accordion-item border-0">
            <h6 class="accordion-header" id="heading-{{ $cat->id }}">
              <button class="accordion-button " type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapse-{{ $cat->id }}">
                {{ $cat->name }}
              </button>
            </h6>
            <div id="collapse-{{ $cat->id }}" class="accordion-collapse "
                 data-bs-parent="#catAccordion">
              <div class="accordion-body py-2">
                @foreach($cat->subcategories as $sub)
                  <a href="#" class="subcategory-link d-block py-1"
                     data-sub="{{ $sub->id }}">{{ $sub->name }}</a>
                @endforeach
              </div>
            </div>
          </div>
          @endforeach
        </div>

        <hr>
        <h6 class="fw-semibold mb-2">Price (Rs)</h6>
        <div class="d-flex gap-2">
          <input type="number" id="priceMin" class="form-control form-control-sm" placeholder="Min">
          <input type="number" id="priceMax" class="form-control form-control-sm" placeholder="Max">
        </div>
        <button id="applyPrice" class="btn btn-sm btn-outline-dark w-100 mt-2">Apply</button>

        <!-- <hr>
        <h6 class="fw-semibold mb-2">Size</h6>
        <div class="d-flex flex-wrap gap-2">
          @foreach(['S','M','L','XL'] as $size)
            <button class="btn btn-sm btn-outline-dark size-btn" data-size="{{ $size }}">{{ $size }}</button>
          @endforeach
        </div>

        <hr>
        <h6 class="fw-semibold mb-2">Color</h6>
        <div class="d-flex flex-wrap gap-2">
          @foreach(['Black'=>'#111','White'=>'#fff','Beige'=>'#d8cbb5','Pink'=>'#f8b8c8','Blue'=>'#5a8ddf'] as $name=>$hex)
            <div class="color-swatch" data-color="{{ $name }}" title="{{ $name }}" style="background:{{ $hex }}"></div>
          @endforeach
        </div> -->

      </div>
    </aside>

    <!-- PRODUCT GRID -->
    <section class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <input id="searchBox" type="search" class="form-control form-control-sm w-50"
               placeholder="Search products...">
        <select id="sortSelect" class="form-select form-select-sm w-auto">
          <option value="newest">Newest</option>
          <option value="price_asc">Price: Low → High</option>
          <option value="price_desc">Price: High → Low</option>
        </select>
      </div>

      <div id="productList" class="crumbin_trending--wrapper">
                  <div class="container">
                <div class="crumbin_trending--inner">
<div class="row g-4">
        @foreach($products as $product)
        <div class="col-md-4">
          @include('frontend.p')
        </div>

        @endforeach
        </div>

      </div>
      </div>
      </div>
      <div id="paginationWrap" class="mt-3 text-center">
        {{ $products->links('pagination::bootstrap-4') }}
      </div>
    </section>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.21/lodash.min.js"></script>

<script>
$(function(){
  const state = { category_id:'', subcategory_id:'', price_min:'', price_max:'', sizes:[], colors:[], search:'', sort:'newest' };

  function fetchProducts(){
    $("#productList").html('<div class="loading-overlay"><div class="spinner-border"></div></div>');
    $.get("{{ route('shop.fetch') }}", state, function(res){
      $("#productList").html(res.html);
      $("#paginationWrap").html(res.pagination);
    });
  }

  // Subcategory click
  $(document).on('click','.subcategory-link',function(e){
    e.preventDefault();
    $('.subcategory-link').removeClass('active');
    $(this).addClass('active');
    state.subcategory_id = $(this).data('sub');
    fetchProducts();
  });

  // Price filter
  $('#applyPrice').click(function(){
    state.price_min = $('#priceMin').val();
    state.price_max = $('#priceMax').val();
    fetchProducts();
  });

  // Size filter
  $('.size-btn').click(function(){
    $(this).toggleClass('active');
    const s = $(this).data('size');
    if($(this).hasClass('active')) state.sizes.push(s);
    else state.sizes = state.sizes.filter(x=>x!==s);
    fetchProducts();
  });

  // Color filter
  $('.color-swatch').click(function(){
    $(this).toggleClass('active');
    const c = $(this).data('color');
    if($(this).hasClass('active')) state.colors.push(c);
    else state.colors = state.colors.filter(x=>x!==c);
    fetchProducts();
  });

  // Search debounce
  $('#searchBox').on('keyup', _.debounce(function(){
    state.search = $(this).val();
    fetchProducts();
  }, 400));

  // Sort
  $('#sortSelect').change(function(){
    state.sort = $(this).val();
    fetchProducts();
  });

  // Clear all
  $('#clearAll').click(function(){
    $('.subcategory-link,.size-btn,.color-swatch').removeClass('active');
    $('#priceMin,#priceMax,#searchBox').val('');
    Object.assign(state,{subcategory_id:'',price_min:'',price_max:'',sizes:[],colors:[],search:''});
    fetchProducts();
  });
});
</script>
@endsection
