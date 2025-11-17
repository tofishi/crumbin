@extends('admin.layout.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="page-title mb-1">{{ isset($category) ? 'Edit Category' : 'Add Category' }}</h4>
        <p class="text-muted mb-0">Add or update category details including name, description, image, and status.</p>
      </div>
      <a href="{{ route('category.index') }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i> Back to List
      </a>
    </div>

    <!-- Category Form -->
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <form id="create-category" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
          @csrf

          @if(isset($category) && $category->id)
            <input type="hidden" name="id" value="{{ $category->id }}">
          @endif

          <div class="row g-4">

            <!-- Category Name -->
            <div class="col-md-6">
              <label for="name" class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
              <input 
                type="text" 
                id="name" 
                name="name" 
                class="form-control" 
                placeholder="Enter category name" 
                value="{{ old('name', $category->name ?? '') }}" 
                required
              />
              <div class="invalid-feedback">Category name is required.</div>
              <div class="text-danger error name_error"></div>
            </div>
            <div class="col-md-6"></div>
            <!-- Description -->
            <div class="col-md-6">
              <label for="desc" class="form-label fw-semibold">Description (optional)</label>
              <textarea 
                id="desc" 
                name="desc" 
                class="form-control" 
                placeholder="Enter short description" 
                rows="3"
              >{{ old('desc', $category->desc ?? '') }}</textarea>
              <div class="text-danger error desc_error"></div>
            </div>
            <div class="col-md-6"></div>

            <!-- Image Upload -->
            <div class="col-md-6">
              <label for="image" class="form-label fw-semibold">Category Image (optional)</label>
              <input 
                type="file" 
                id="image" 
                name="image" 
                class="form-control" 
                accept="image/*"
              />
              @if(isset($category) && $category->image)
                <div class="mt-2">
                  <img 
                    src="{{ asset('storage/categories/' . $category->image) }}" 
                    alt="Category Image" 
                    width="100" 
                    class="rounded border"
                  >
                </div>
              @endif
              <div class="text-danger error image_error"></div>
            </div>
            <div class="col-md-6"></div>

            <!-- Status Switch -->
            <div class="col-md-6">
              <label class="form-label fw-semibold d-block mb-2">Status</label>
              <div class="form-check form-switch">
                <input 
                  class="form-check-input" 
                  type="checkbox" 
                  id="status" 
                  name="status" 
                  value="1"
                  {{ old('status', $category->status ?? 1) ? 'checked' : '' }}
                />
                <label class="form-check-label" for="status">Active</label>
              </div>
              <div class="text-danger error status_error"></div>
            </div>

          </div>

          <!-- Buttons -->
          <div class="pt-5">
            <button type="submit" class="btn btn-primary me-3 shadow-sm">
              <i class="fas fa-save me-2"></i>
              {{ isset($category) ? 'Update Category' : 'Save Category' }}
            </button>
            <a href="{{ route('category.index') }}" class="btn btn-outline-secondary">
              <i class="fas fa-times me-2"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Font Awesome & jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

<script>
  const saveCategoryUrl = "{{ route('save-category') }}";
</script>

@endsection
