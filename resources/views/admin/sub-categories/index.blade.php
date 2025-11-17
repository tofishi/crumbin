@extends('admin.layout.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="page-title mb-1">Sub Category Management</h4>
                <p class="text-muted mb-0">Manage your sub categories efficiently below.</p>
            </div>
            <a href="{{ route('sub-category.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus-circle me-2"></i> Add New Sub Category
            </a>
        </div>

        <!-- Category Table -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="categoryTable" class="table table-striped table-hover align-middle w-100">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $index => $category)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $category->name ?? 'N/A' }}</td>
                                    <td>{{ $category->desc ?? 'N/A' }}</td>
                                    <td>
                                        @if($category->image && file_exists(public_path('storage/sub-categories/' . $category->image)))
                                            <img src="{{ asset('storage/sub-categories/' . $category->image) }}" 
                                                 alt="Category Image" width="70" class="rounded border">
                                        @else
                                            <span class="text-muted fst-italic">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($category->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('sub-category.edit', $category->id) }}" 
                                           class="btn btn-sm btn-outline-info me-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmDelete({{ $category->id }})">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fas fa-folder-open fa-lg mb-2"></i><br>
                                        No categories available.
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
    const deleteCategoryUrl = "{{ route('delete.sub-category', ['id' => ':id']) }}";

    // Confirmation prompt
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This category and its data will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteCategory(id);
            }
        });
    }

    // Delete request
    function deleteCategory(id) {
        const url = deleteCategoryUrl.replace(':id', id);

        $.ajax({
            url: url,
            type: 'POST', // ✅ Laravel doesn't accept DELETE from jQuery by default — use POST with _method
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'DELETE'
            },
            success: function(response) {
                Swal.fire({
                    title: 'Deleted!',
                    text: response.message || 'Category deleted successfully.',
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
                    text: xhr.responseJSON?.message || 'Failed to delete category. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }
</script>

@endsection
