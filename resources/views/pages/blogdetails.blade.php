@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/blogpage/blogdetails.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">
    <style>
        .featured-image {
            width: 100%;
            border-radius: 15px;
            margin-bottom: 30px;
            max-height: 450px;
            object-fit: cover;
        }

        .author-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }
    </style>
@endpush

@section('content')
    @include('layouts.partials.heade')

    <section class="page-header py-4 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/blog') }}">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 20) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="blog-content">
                    <div class="blog-header mb-4">
                        <span class="badge bg-primary mb-2">{{ $post->category->name ?? 'General' }}</span>
                        <h1 class="page-title mb-3">{{ $post->title }}</h1>
                        <div class="blog-meta d-flex flex-wrap text-muted small">
                            <span class="me-4"><i class="bi bi-person me-1"></i> {{ $post->user->name ?? 'Admin' }}</span>
                            <span class="me-4">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $post->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>

                    <img src="{{ $post->image ? asset('images/blogs/' . $post->image) : 'https://via.placeholder.com/800x450' }}"
                        class="featured-image" alt="{{ $post->title }}">

                    <div class="blog-body mb-5">
                        {!! $post->description !!}
                    </div>

                    <div class="share-buttons border-top border-bottom py-3 mb-5">
                        <div class="d-flex align-items-center">
                            <strong class="me-3">Share:</strong>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank"
                                class="btn btn-outline-primary btn-sm me-2">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}" target="_blank"
                                class="btn btn-outline-info btn-sm me-2">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?url={{ url()->current() }}" target="_blank"
                                class="btn btn-outline-primary btn-sm me-2">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ url()->current() }}" target="_blank"
                                class="btn btn-outline-success btn-sm">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="author-section bg-light p-4 rounded mb-5">
                    <div class="d-flex align-items-center">
                        <img src="{{ isset($post->user->image) ? asset('storage/' . $post->user->image) : 'https://ui-avatars.com/api/?name=' . urlencode($post->user->name ?? 'Admin') . '&background=random&color=fff' }}"
                                                alt="{{ $post->user->name ?? 'Admin' }}"
                                                class="rounded-circle me-3 border shadow-sm"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                        <div>
                            <h4>{{ $post->user->name ?? 'Admin' }}</h4>
                            <p class="text-muted mb-0">Professional blogger and content creator. Passionate about sharing
                                knowledge on {{ $post->category->name ?? 'technology' }}.</p>
                        </div>
                    </div>
                </div>

                <div class="related-posts mb-5">
                    <h3 class="mb-4">Related Articles</h3>
                    <div class="row">
                        @foreach ($recent_posts->take(3) as $related)
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <img src="{{ $related->image ? asset('images/blogs/' . $related->image) : 'https://via.placeholder.com/250x150' }}"
                                        class="card-img-top" alt="Related" style="height: 150px; object-fit: cover;">
                                    <div class="card-body p-3">
                                        <h6 class="card-title" style="font-size: 0.9rem;">
                                            {{ Str::limit($related->title, 40) }}</h6>
                                        <a href="{{ route('post.show', $related->slug) }}"
                                            class="btn btn-link ps-0 btn-sm text-decoration-none">Read More</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-widget border p-4 rounded mb-4">
                    <h4 class="widget-title border-bottom pb-2 mb-3">Categories</h4>
                    <ul class="list-unstyled mb-0">
                        @forelse($categories as $category)
                            <li class="mb-2">
                                <a href="{{ url('category/' . $category->slug) }}"
                                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark py-1">
                                    <span><i class="bi bi-tag-fill text-primary me-2"></i> {{ $category->name }}</span>
                                    <span class="badge bg-primary rounded-pill">{{ $category->posts_count }}</span>
                                </a>
                            </li>
                        @empty
                            <li class="text-muted">No categories available.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="sidebar-widget border p-4 rounded">
                    <h4 class="widget-title border-bottom pb-2 mb-3">Recent Posts</h4>
                    @forelse ($recent_posts as $recent)
                        <div class="d-flex mb-3">
                            <img src="{{ $recent->image ? asset('images/blogs/' . $recent->image) : 'https://via.placeholder.com/60x60' }}"
                                alt="Recent" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                            <div class="ms-3">
                                <h6 class="mb-0" style="font-size: 0.9rem;">
                                    <a href="{{ route('post.show', $recent->slug) }}"
                                        class="text-dark text-decoration-none">{{ Str::limit($recent->title, 35) }}</a>
                                </h6>
                                <small class="text-muted">{{ $recent->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small">No recent posts available.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    @endpush
@endsection
