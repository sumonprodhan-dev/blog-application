@extends('layouts.dashboard')

@section('admin_content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-12">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-0">All Blog Posts</h4>
                        <p class="text-muted small mb-0">Manage and oversee all your published and draft articles.</p>
                    </div>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus-circle me-1"></i> Create New Post
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Image</th>
                                        <th>Title & Category</th>
                                        <th>Author</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($posts as $post)
                                        <tr>
                                            <td class="ps-4">
                                                @if ($post->image && file_exists(public_path('images/blogs/' . $post->image)))
                                                    <img src="{{ asset('images/blogs/' . $post->image) }}" alt="Post Image"
                                                        class="rounded shadow-sm"
                                                        style="width: 60px; height: 45px; object-fit: cover;">
                                                @else
                                                    <img src="{{ asset('images/default-placeholder.png') }}" alt="No Image"
                                                        class="rounded shadow-sm"
                                                        style="width: 60px; height: 45px; object-fit: cover;">
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ Str::limit($post->title, 40) }}</div>
                                                <span class="badge bg-secondary-subtle text-secondary small fw-normal">
                                                    {{ $post->category->name }}
                                                </span>
                                            </td>
                                            <td>{{ $post->user->name ?? 'Admin' }}</td>
                                            <td>
                                                @if ($post->status == 'published')
                                                    <span class="badge bg-success-subtle text-success">Published</span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning">Draft</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">
                                                {{ $post->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group gap-1">
                                                    <a href="{{ route('admin.posts.edit', $post->id) }}"
                                                        class="btn btn-sm btn-outline-primary rounded" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('post.show', $post->slug) }}" class="btn btn-sm btn-outline-info rounded"
                                                        title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <form action="{{ route('admin.posts.destroy', $post->id) }}"
                                                        method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-sm btn-white rounded border"
                                                            onclick="deleteConfirm(event, this)">
                                                            <i class="fas fa-trash text-danger"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-newspaper fa-3x mb-3 opacity-25"></i>
                                                    <p>No posts found. Start by creating your first blog post!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination --}}
                    <div class="card-footer bg-white py-3">
                        @if ($posts->hasPages())
                            {{ $posts->links() }}
                        @else
                            <p class="mb-0 text-muted">Showing all posts.</p>
                        @endif
                    </div>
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
