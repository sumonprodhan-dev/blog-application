@extends('layouts.dashboard')

@section('admin_content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Categories
                    </a>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-primary">Create New Category</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            {{-- Category Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Category Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="e.g. Web Development" value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Category Slug (Auto-generated) --}}
                            <div class="mb-4">
                                <label for="slug" class="form-label fw-bold">Category Slug</label>
                                <input type="text" name="slug" id="slug"
                                    class="form-control bg-light @error('slug') is-invalid @enderror"
                                    placeholder="web-development" value="{{ old('slug', $category->slug) }}" readonly>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-2 fw-bold">
                                    <i class="fas fa-save me-1"></i> Save Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const nameInput = document.querySelector('#name');
            const slugInput = document.querySelector('#slug');

            nameInput.addEventListener('keyup', function() {
                let text = nameInput.value.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                slugInput.value = text;
            });
        </script>
    @endpush
@endsection
