@extends('layouts.dashboard')

@section('admin_content')
<div class="container-fluid">
    {{-- স্ট্যাটাস কার্ড সেকশন --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white p-3 border-0 shadow-sm">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase small">Total Posts</h6>
                        <h2 class="fw-bold mb-0">{{ $totalPosts }}</h2>
                    </div>
                    <i class="fas fa-newspaper fa-2x opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card bg-success text-white p-3 border-0 shadow-sm">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase small">Categories</h6>
                        <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <i class="fas fa-tags fa-2x opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card bg-danger text-white p-3 border-0 shadow-sm">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase small">Total Users</h6>
                        <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- রিসেন্ট পোস্ট টেবিল --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Recent Blog Posts</h5>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPosts as $post)
                        <tr>
                            <td>{{ Str::limit($post->title, 45) }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info">
                                    {{ $post->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $post->status == 'published' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($post->status ?? 'Published') }}
                                </span>
                            </td>
                            <td>{{ $post->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-light border">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- ডিলিট বাটন --}}
                                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No recent posts found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection