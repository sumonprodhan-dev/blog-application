@extends('layouts.dashboard')

@section('admin_content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-12">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-0">Categories</h4>
                        <p class="text-muted small mb-0">Manage all your blog categories here.</p>
                    </div>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus-circle me-1"></i> Create Category
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4" style="width: 80px;">SL</th>
                                        <th>Category Name</th>
                                        <th>Slug</th>
                                        <th class="text-center">Total Posts</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categories as $key => $category)
                                        <tr>
                                            <td class="ps-4 text-muted">
                                                {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-dark">{{ $category->name }}</span>
                                            </td>
                                            <td>
                                                <code class="text-primary small">{{ $category->slug }}</code>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill bg-info-subtle text-info px-3">
                                                    {{ $category->posts_count ?? 0 }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group shadow-sm" role="group">
                                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                        class="btn btn-sm btn-white border" title="Edit">
                                                        <i class="fas fa-edit text-primary"></i>
                                                    </a>

                                                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                                        method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-sm btn-white border"
                                                            onclick="deleteConfirm(event, this)">
                                                            <i class="fas fa-trash text-danger"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                                <p>No categories found. Click "Create Category" to add one.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination if needed --}}
                    @if ($categories->hasPages())
                        <div class="card-footer bg-white py-3">
                            {{ $categories->links() }}
                        </div>
                    @else
                        <div class="card-footer bg-white py-3">
                            <p class="mb-0">No categories found.</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function deleteConfirm(event, button) {
                event.preventDefault();
                let form = button.closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This category and its posts might be affected!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, keep it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3085d6',
                    timer: 3000
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: "{{ session('error') }}",
                });
            @endif
        </script>
    @endpush
@endsection
