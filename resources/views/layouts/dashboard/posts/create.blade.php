@extends('layouts.dashboard')

@section('admin_content')
    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
        <style>
            trix-editor {
                min-height: 250px !important;
                max-height: 400px;
                overflow-y: auto;
                background-color: #ffffff;
            }

            #imagePreview {
                display: none;
                border-radius: 5px;
                margin-top: 10px;
            }
            /* নিশ্চিত করা যে error message লাল দেখাবে */
            .invalid-feedback {
                display: block; 
            }
        </style>
    @endpush

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header text-black py-3">
                        <h5 class="mb-0 fw-bold">Create New Blog Post</h5>
                    </div>
                    <div class="card-body p-4">

                        <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    {{-- Title --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Post Title</label>
                                        <input type="text" name="title" id="title"
                                            class="form-control @error('title') is-invalid @enderror"
                                            placeholder="Enter post title" value="{{ old('title') }}">
                                        @error('title')
                                            <div class="invalid-feedback text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Slug --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Slug (URL)</label>
                                        <input type="text" name="slug" id="slug"
                                            class="form-control bg-light @error('slug') is-invalid @enderror"
                                            placeholder="post-url-slug" readonly value="{{ old('slug') }}">
                                        @error('slug')
                                            <div class="invalid-feedback text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Category Selection --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Select Category</label>
                                        <select name="category_id"
                                            class="form-select @error('category_id') is-invalid @enderror">
                                            <option value="" disabled selected>-- Choose Category --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        {{-- এখানে আগে 'category' ছিল, সেটি 'category_id' হবে --}}
                                        @error('category_id')
                                            <div class="invalid-feedback text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Feature Image</label>
                                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="imageInput"
                                        accept="image/*">
                                    
                                    @error('image')
                                        <div class="invalid-feedback text-danger">{{ $message }}</div>
                                    @enderror

                                    <div>
                                        <img id="imagePreview" src="#" alt="Image Preview"
                                            style="display: none; width: 100%; height: 150px; object-fit: cover;">
                                    </div>
                                </div>
                            </div>

                            {{-- Content / Description --}}
                            <div class="form-group mb-4">
                                <label for="summernote" class="fw-bold mb-2">Blog Content</label>
                                <div class="@error('description') border border-danger rounded @enderror">
                                    <textarea id="summernote" name="description" class="form-control">{{ old('description') }}</textarea>
                                </div>
                                @error('description')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="submit" name="status" value="draft" class="btn btn-outline-primary px-5 fw-bold">Draft</button>
                                <button type="submit" name="status" value="published" class="btn btn-primary px-5 fw-bold">Publish Post</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#summernote').summernote({
                    placeholder: 'Write your contents...',
                    height: 300,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link']],
                        ['view', ['codeview', 'help']]
                    ]
                });
            });
        </script>
        <script>
            // Slug Generator
            const title = document.querySelector('#title');
            const slug = document.querySelector('#slug');

            title.addEventListener('keyup', function() {
                let text = title.value.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                slug.value = text;
            });

            // Image Preview
            const imageInput = document.getElementById('imageInput');
            const imagePreview = document.getElementById('imagePreview');

            imageInput.onchange = (e) => {
                const [file] = imageInput.files;
                if (file) {
                    imagePreview.src = URL.createObjectURL(file);
                    imagePreview.style.display = 'block';
                }
            };
        </script>
    @endpush
@endsection