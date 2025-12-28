@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/blogpage/style.css') }}">
    <style>
        .blog-card-img {
            height: 230px;
            object-fit: cover;
            width: 100%;
            border-radius: 8px 8px 0 0;
        }

        .recent-post-img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 5px;
        }

        .blog-card {
            transition: transform 0.3s;
            border: 1px solid #eee;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .bg-primary-soft {
            background-color: rgba(13, 110, 253, 0.1);
        }
    </style>
@endpush

@section('content')

    <section class="page-header py-5 bg-light">
        <div class="container text-center">
            <h1 class="page-title fw-bold">Blog Articles</h1>
            <p class="text-muted mb-4">Discover all our articles on technology, business, design and more</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
                </ol>
            </nav>
        </div>
    </section>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="row g-4">
                    @forelse($posts as $post)
                        <div class="col-md-6">
                            <div class="blog-card h-100 bg-white d-flex flex-column shadow-sm border-0">
                                <a href="{{ route('post.show', $post->slug) }}">
                                    <img src="{{ $post->image ? asset('images/blogs/' . $post->image) : 'https://via.placeholder.com/600x400' }}"
                                        class="blog-card-img" alt="{{ $post->title }}">
                                </a>

                                <div class="card-body p-4 pb-0 flex-grow-1">
                                    <span class="badge bg-primary-soft text-primary mb-2">
                                        {{ $post->category->name ?? 'General' }}
                                    </span>

                                    <h4 class="card-title mt-2">
                                        <a href="{{ route('post.show', $post->slug) }}"
                                            class="text-dark text-decoration-none hover-primary">
                                            {{ Str::limit($post->title, 50) }}
                                        </a>
                                    </h4>

                                    <p class="blog-excerpt text-muted small mt-2 mb-0">
                                        {{ Str::limit(strip_tags($post->description), 120) }}
                                    </p>
                                </div>

                                <div class="card-footer bg-white border-0 p-4 pt-0">
                                    <hr class="my-3 opacity-10">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $post->user->image ? asset('storage/' . $post->user->image) : 'https://ui-avatars.com/api/?name=' . urlencode($post->user->name ?? 'Admin') . '&background=random&color=fff' }}"
                                                alt="{{ $post->user->name ?? 'Admin' }}"
                                                class="rounded-circle me-2 border shadow-sm"
                                                style="width: 35px; height: 35px; object-fit: cover;">

                                            <div>
                                                <p class="mb-0 fw-bold text-dark" style="font-size: 0.85rem; line-height: 1.2;">
                                                    {{ $post->user->name ?? 'Admin' }}
                                                </p>
                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                    <i class="bi bi-clock me-1"></i>{{ $post->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>

                                        <a href="{{ route('post.show', $post->slug) }}"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                            Read More <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 bg-white rounded shadow-sm">
                            <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                            <h3 class="mt-3 text-muted">No articles found</h3>
                            <p class="text-muted small">Try searching with different keywords.</p>
                            <a href="{{ route('blog') }}" class="btn btn-primary rounded-pill px-4 mt-2">Clear Search</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    {{ $posts->links('pagination::bootstrap-5') }}
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-widget border p-4 rounded mb-4 bg-white shadow-sm">
                    <h5 class="widget-title mb-3 fw-bold">Search Blog</h5>
                    <form action="{{ route('blog') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Type here..."
                                value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="sidebar-widget border p-4 rounded mb-4 bg-white shadow-sm">
                    <h5 class="widget-title mb-3 fw-bold">Recent Posts</h5>
                    @foreach ($posts->take(4) as $recent)
                        <div class="d-flex mb-3 align-items-center">
                            <img src="{{ $recent->image ? asset('images/blogs/' . $recent->image) : 'https://via.placeholder.com/100' }}"
                                class="recent-post-img" alt="{{ $recent->title }}">
                            <div class="ms-3">
                                <h6 class="mb-1" style="font-size: 0.85rem; line-height: 1.3;">
                                    <a href="{{ route('post.show', $recent->slug) }}"
                                        class="text-dark text-decoration-none fw-bold hover-primary">
                                        {{ Str::limit($recent->title, 40) }}
                                    </a>
                                </h6>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    {{ $recent->created_at->format('M d, Y') }}
                                </small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="sidebar-widget border p-4 rounded bg-white shadow-sm">
                    <h5 class="widget-title mb-3 fw-bold">Categories</h5>
                    <ul class="list-unstyled mb-0">
                        @forelse($categories as $category)
                            <li class="mb-2 border-bottom pb-2">
                                <a href="{{ route('category.posts', $category->slug) }}"
                                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark hover-primary">
                                    <span><i class="bi bi-tag text-primary me-2"></i> {{ $category->name }}</span>
                                    <span class="badge bg-light text-primary rounded-pill border">{{ $category->posts_count }}</span>
                                </a>
                            </li>
                        @empty
                            <li class="text-muted small">No categories found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection