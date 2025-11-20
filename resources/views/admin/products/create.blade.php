@extends('admin.layout.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
  /* 🌸 Improved Form Styling */
  .form-label { font-weight: 600; color: #334155; }
  .form-control, .form-select {
    border-radius: 10px;
    padding: 10px 14px;
    border: 1px solid #ced4da;
    transition: all 0.25s ease;
  }
  .form-control:focus, .form-select:focus {
    border-color: #6c5ce7;
    box-shadow: 0 0 0 0.2rem rgba(108, 92, 231, 0.25);
  }
  .card {
    border-radius: 14px;
    border: none;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
  }
  .btn-primary {
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    border: none;
    border-radius: 8px;
  }
  .btn-outline-primary {
    border-radius: 8px;
  }
  .shadow-sm {
    box-shadow: 0 3px 10px rgba(0,0,0,0.07)!important;
  }

  /* 🖼️ Upload Style */
  .image-upload {
    border: 2px dashed #d6d6d6;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    transition: 0.3s;
    cursor: pointer;
    color: #888;
  }
  .image-upload:hover {
    border-color: #6c5ce7;
    background: #f8f7ff;
    color: #6c5ce7;
  }
  .image-upload input { display: none; }
  .preview-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 15px;
  }
  .preview-item {
    position: relative;
    width: 100px;
    height: 100px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #ddd;
  }
  .preview-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .remove-image {
    position: absolute;
    top: 4px;
    right: 4px;
    background: rgba(0,0,0,0.6);
    border: none;
    color: white;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
  .remove-image:hover { background: rgba(255,0,0,0.8); }

  /* 🧩 Variant Box */
  .variant-row {
    background: #f8f9ff;
    border: 1px dashed #c9c9f7;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.2s ease;
  }
  .variant-row:hover {
    background: #f3f1ff;
  }
</style>

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="page-title mb-1 text-primary fw-bold">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h4>
        <p class="text-muted mb-0">Add or update product details including category, price, variants, and images.</p>
      </div>
      <a href="{{ route('products.index') }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i> Back to List
      </a>
    </div>

    <!-- Product Form -->
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <form id="create-product" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
          @csrf
          @if(isset($product) && $product->id)
            <input type="hidden" name="id" value="{{ $product->id }}">
          @endif

          <div class="row g-4">

            <!-- Product Name -->
            <div class="col-md-6">
              <label class="form-label">Product Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" placeholder="e.g., Women Denim Jeans" required>
              <div class="text-danger error name_error"></div>
            </div>

            <!-- SKU -->
            <div class="col-md-6">
              <label class="form-label">SKU (Stock Keeping Unit)</label>
              <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}" placeholder="Unique product code">
              <div class="text-danger error sku_error"></div>
            </div>

            <!-- Category -->
            <div class="col-md-6">
              <label class="form-label">Category <span class="text-danger">*</span></label>
              <select name="category_id" id="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
              <div class="text-danger error category_id_error"></div>
            </div>

            <!-- Subcategory -->
            <div class="col-md-6">
              <label class="form-label">Sub Category</label>
              <select name="sub_category_id" id="sub_category_id" class="form-select">
                <option value="">Select Subcategory</option>
                @if(isset($subcategories))
                  @foreach($subcategories as $sub)
                    <option value="{{ $sub->id }}" {{ old('sub_category_id', $product->sub_category_id ?? '') == $sub->id ? 'selected' : '' }}>
                      {{ $sub->name }}
                    </option>
                  @endforeach
                @endif
              </select>
              <div class="text-danger error sub_category_id_error"></div>
            </div>

            <!-- Brand -->
            <div class="col-md-6">
              <label class="form-label">Brand</label>
              <input type="text" name="brand" class="form-control" value="{{ old('brand', $product->brand ?? '') }}" placeholder="e.g., Zara, H&M">
              <div class="text-danger error brand_error"></div>
            </div>

            <!-- Price -->
            <div class="col-md-3">
              <label class="form-label">Regular Price (SAR) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
              <div class="text-danger error price_error"></div>
            </div>

            <!-- Discount -->
            <div class="col-md-3">
              <label class="form-label">Discount Price (SAR)</label>
              <input type="number" step="0.01" name="discount_price" class="form-control" value="{{ old('discount_price', $product->discount_price ?? '') }}">
              <div class="text-danger error discount_price_error"></div>
            </div>

            <!-- Stock -->
            <div class="col-md-3">
              <label class="form-label">Total Stock</label>
              <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}">
              <div class="text-danger error stock_error"></div>
            </div>

            <!-- Status -->
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" value="1" {{ old('status', $product->status ?? 1) ? 'checked' : '' }}>
                <label class="form-check-label">Active</label>
              </div>
            </div>

            <!-- Description -->
            <div class="col-12">
              <label class="form-label">Product Description</label>
              <textarea name="description" rows="4" class="form-control" placeholder="Enter full product details">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <!-- Thumbnail -->
            <div class="col-md-6">
              <label class="form-label">Main Thumbnail (Max Size 2 MB)</label>
              <div class="image-upload" id="thumbnailBox">
                <i class="fas fa-cloud-upload-alt fa-2x"></i>
                <p class="small">Click to upload product thumbnail</p>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
              </div>
              <div id="thumbnailPreview" class="preview-container mt-2"></div>
            </div>

            <!-- Gallery -->
            <div class="col-md-6">
              <label class="form-label">Gallery Images (Multiple) (Max Size 2 MB)</label>
              <div class="image-upload" id="galleryBox">
                <i class="fas fa-images fa-2x"></i>
                <p class="small">Click to upload gallery images</p>
                <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple>
              </div>
              <div id="galleryPreview" class="preview-container mt-2"></div>
            </div>

            <!-- Variants -->
            <div class="col-12">
              <label class="form-label">Product Variants (Size & Color)</label>
              <div id="variant-container">
                <div class="row g-2 variant-row mb-2">
                  <div class="col-md-4"><input type="text" class="form-control" name="variants[0][size]" placeholder="Size (e.g., M)"></div>
                  <div class="col-md-4"><input type="text" class="form-control" name="variants[0][color]" placeholder="Color (e.g., Blue)"></div>
                  <div class="col-md-3"><input type="number" class="form-control" name="variants[0][stock]" placeholder="Stock"></div>
                  <div class="col-md-1 d-flex align-items-center justify-content-center">
                    <button type="button" class="btn btn-danger btn-sm remove-variant"><i class="fas fa-trash"></i></button>
                  </div>
                </div>
              </div>
              <button type="button" id="add-variant" class="btn btn-outline-primary btn-sm mt-2"><i class="fas fa-plus me-1"></i> Add Variant</button>
            </div>

          </div>

          <!-- Buttons -->
          <div class="pt-5">
            <button type="submit" class="btn btn-primary me-3 px-4">
              <i class="fas fa-save me-2"></i>{{ isset($product) ? 'Update Product' : 'Save Product' }}
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">
              <i class="fas fa-times me-2"></i> Cancel
            </a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

<script>
  const saveProductUrl = "{{ route('save-product') }}";
  const getSubCategoriesUrl = "{{ url('/get-subcategories') }}/";

  // Load subcategories dynamically
  $('#category_id').on('change', function() {
    const categoryId = $(this).val();
    $('#sub_category_id').html('<option>Loading...</option>');
    if (categoryId) {
      $.get(getSubCategoriesUrl + categoryId, function(data) {
        let opts = '<option value="">Select Sub Category</option>';
        data.forEach(s => opts += `<option value="${s.id}">${s.name}</option>`);
        $('#sub_category_id').html(opts);
      });
    } else {
      $('#sub_category_id').html('<option value="">Select Sub Category</option>');
    }
  });

  // Thumbnail Preview
  $('#thumbnailBox').click(() => $('#thumbnail').click());
  $('#thumbnail').on('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = evt => $('#thumbnailPreview').html(`
      <div class="preview-item">
        <img src="${evt.target.result}">
        <button type="button" class="remove-image" onclick="removeThumbnail()">×</button>
      </div>
    `);
    reader.readAsDataURL(file);
  });
  function removeThumbnail() {
    $('#thumbnail').val('');
    $('#thumbnailPreview').html('');
  }

  // Gallery Preview
  $('#galleryBox').click(() => $('#gallery').click());
  $('#gallery').on('change', function(e) {
    const files = Array.from(e.target.files);
    $('#galleryPreview').html('');
    files.forEach((file, index) => {
      const reader = new FileReader();
      reader.onload = evt => {
        $('#galleryPreview').append(`
          <div class="preview-item" data-index="${index}">
            <img src="${evt.target.result}">
            <button type="button" class="remove-image" onclick="removeGallery(${index})">×</button>
          </div>
        `);
      };
      reader.readAsDataURL(file);
    });
  });
  function removeGallery(index) {
    let input = document.getElementById('gallery');
    let dt = new DataTransfer();
    Array.from(input.files).forEach((f, i) => i !== index && dt.items.add(f));
    input.files = dt.files;
    $(`#galleryPreview .preview-item[data-index="${index}"]`).remove();
  }

  // Variants
  $('#add-variant').click(() => {
    const index = $('#variant-container .variant-row').length;
    $('#variant-container').append(`
      <div class="row g-2 variant-row mb-2">
        <div class="col-md-4"><input type="text" class="form-control" name="variants[${index}][size]" placeholder="Size"></div>
        <div class="col-md-4"><input type="text" class="form-control" name="variants[${index}][color]" placeholder="Color"></div>
        <div class="col-md-3"><input type="number" class="form-control" name="variants[${index}][stock]" placeholder="Stock"></div>
        <div class="col-md-1 d-flex align-items-center justify-content-center">
          <button type="button" class="btn btn-danger btn-sm remove-variant"><i class="fas fa-trash"></i></button>
        </div>
      </div>`);
  });
  $(document).on('click', '.remove-variant', function() {
    $(this).closest('.variant-row').fadeOut(200, () => $(this).remove());
  });
</script>
@endsection
