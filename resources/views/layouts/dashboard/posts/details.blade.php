@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-8">
            <header class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">{{ $post->category->name }}</li>
                    </ol>
                </nav>
                <h1 class="fw-bold mb-3 mt-2 display-5">{{ $post->title }}</h1>
                <div class="text-muted fst-italic mb-3">
                    <i class="far fa-calendar-alt me-1"></i> Posted on {{ $post->created_at->format('M d, Y') }} 
                    <span class="ms-3"><i class="far fa-user me-1"></i> By Admin</span>
                </div>
                <hr>
            </header>

            <figure class="mb-4">
                @if($post->image)
                    <img class="img-fluid rounded shadow-sm w-100" src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" style="max-height: 450px; object-fit: cover;" />
                @else
                    <div class="bg-light text-center py-5 rounded border">
                        <i class="far fa-image fa-4x text-muted"></i>
                        <p class="mt-2 text-muted">No header image available</p>
                    </div>
                @endif
            </figure>

            <section class="mb-5 lh-lg fs-5 text-dark" style="text-align: justify;">
                {!! nl2br(e($post->content)) !!}
            </section>
            
            <hr>
            
            <div class="d-flex justify-content-between mb-4">
                <a href="{{ url('/') }}" class="btn btn-outline-primary btn-sm">&larr; Back to Feed</a>
                <button class="btn btn-primary btn-sm"><i class="fas fa-share-alt me-1"></i> Share Post</button>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Search</div>
                <div class="card-body">
                    <div class="input-group">
                        <input class="form-control" type="text" placeholder="Enter search term..." />
                        <button class="btn btn-primary" id="button-search" type="button">Go!</button>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Related Categories</div>
                <div class="card-body">
                    <div class="row">
                        @foreach($categories as $cat)
                            <div class="col-6 mb-2">
                                <a href="#" class="text-decoration-none text-dark small"><i class="fas fa-chevron-right text-info me-1"></i> {{ $cat->name }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 bg-info-subtle">
                <div class="card-body">
                    <h5 class="fw-bold">Want to write for us?</h5>
                    <p class="small">Join our community and share your thoughts with thousands of readers.</p>
                    <a href="#" class="btn btn-info btn-sm">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection