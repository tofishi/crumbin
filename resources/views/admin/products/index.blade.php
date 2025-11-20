@extends('admin.layout.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="page-title mb-1">Product Management</h4>
        <p class="text-muted mb-0">Manage your product inventory, pricing, and details below.</p>
      </div>
      <a href="{{ route('products.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus-circle me-2"></i> Add New Product
      </a>
    </div>

    <!-- Product Table -->
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="table-responsive">
          <table id="productTable" class="table table-striped table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Thumbnail</th>
                <th>Name</th>
                <th>Category/ Sub Cat</th>

                <th>Brand</th>
                <th>SKU</th>
                <th>Price (SAR)</th>
                <th>Discount</th>
                <th>Stock</th>
                <th>Variants</th>
                <th>Status</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>

            <tbody>
              @forelse($products as $index => $product)
                <tr>
                  <td>{{ $index + 1 }}</td>

                  <!-- Thumbnail -->
                  <td>
                    @if($product->thumbnail && file_exists(public_path('storage/'.$product->thumbnail)))
                      <img src="{{ asset('storage/'.$product->thumbnail) }}" alt="Thumbnail" width="60" class="rounded border">
                    @else
                      <span class="text-muted fst-italic">No Image</span>
                    @endif
                  </td>

                  <!-- Product Name -->
                  <td class="fw-semibold">
                    {{ Str::limit($product->name, 40) }}
                  </td>

                  <!-- Category -->
                  <td>{{ $product->category->name ?? 'N/A' }}
                  <br/>
                  {{ $product->subCategory->name ?? 'N/A' }}

                  </td>

                  <!-- Subcategory -->
                  

                  <!-- Brand -->
                  <td>{{ $product->brand ?? '—' }}</td>

                  <!-- SKU -->
                  <td>{{ $product->sku ?? '—' }}</td>

                  <!-- Price -->
                  <td>
                    <strong>{{ number_format($product->price, 2) }}</strong>
                  </td>

                  <!-- Discount -->
                  <td>
                    @if($product->discount_price)
                      <span class="text-success fw-semibold">{{ number_format($product->discount_price, 2) }}</span>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>

                  <!-- Stock -->
                  <td>
                    @if($product->stock > 10)
                      <span class="badge bg-success">{{ $product->stock }}</span>
                    @elseif($product->stock > 0)
                      <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                    @else
                      <span class="badge bg-danger">Out of Stock</span>
                    @endif
                  </td>

                  <!-- Variants -->
                  <td>
                  
                  </td>

                  <!-- Status -->
                  <td>
                    @if($product->status)
                      <span class="badge bg-success">Active</span>
                    @else
                      <span class="badge bg-secondary">Inactive</span>
                    @endif
                  </td>

                  <!-- Actions -->
                  <td class="text-center">
                    <a href="{{ route('product.edit', $product->id) }}" 
                       class="btn btn-sm btn-outline-info me-2">
                      <i class="fas fa-edit"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger" 
                            onclick="confirmDelete({{ $product->id }})">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="13" class="text-center py-4 text-muted">
                    <i class="fas fa-box-open fa-lg mb-2"></i><br>
                    No products available.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script>
  const deleteProductUrl = "{{ route('delete.product', ['id' => ':id']) }}";

  // Confirmation Prompt
  function confirmDelete(id) {
    Swal.fire({
      title: 'Are you sure?',
      text: "This product will be permanently deleted!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, delete it',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        deleteProduct(id);
      }
    });
  }

  // Delete Product
  function deleteProduct(id) {
    const url = deleteProductUrl.replace(':id', id);

    $.ajax({
      url: url,
      type: 'POST', // Laravel accepts POST + _method=DELETE
      data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        _method: 'DELETE'
      },
      success: function(response) {
        Swal.fire({
          title: 'Deleted!',
          text: response.message || 'Product deleted successfully.',
          icon: 'success',
          timer: 1500,
          showConfirmButton: false
        });
        setTimeout(() => location.reload(), 1500);
      },
      error: function(xhr) {
        console.error(xhr.responseText);
        Swal.fire({
          title: 'Error!',
          text: xhr.responseJSON?.message || 'Failed to delete product. Please try again.',
          icon: 'error',
          confirmButtonText: 'OK'
        });
      }
    });
  }
</script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />

<script>
$(document).ready(function() {
  $('#productTable').DataTable({
    pageLength: 10,
    order: [[0, 'desc']]
  });
});
</script>


@endsection
