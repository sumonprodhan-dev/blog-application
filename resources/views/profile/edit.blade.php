@extends('layouts.dashboard')

@section('admin_content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/profile/editprofile.css') }}">
        
    @endpush

    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-xl-11">
                <h3 class="fw-bold mb-4 text-dark">Profile Settings</h3>

                <div class="row">
                    <div class="col-lg-7">
                        <div class="card rounded shadow-sm border-0">
                            <div class="card-header-custom">
                                <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge text-primary"></i>Personal Information
                                </h5>
                            </div>
                            <div class="card-body p-5">
                                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('patch')

                                    <div class="avatar-upload">
                                        <div class="avatar-edit">
                                            <input type='file' name="image" id="imageUpload" accept=".png, .jpg, .jpeg"
                                                class="d-none" onchange="previewImage(this)" />
                                            <label for="imageUpload" class="edit-icon shadow-sm"><i
                                                    class="bi bi-camera-fill"></i></label>
                                        </div>
                                        <div class="avatar-preview">
                                            <img id="imagePreview"
                                                src="{{ auth()->user()->image ? asset('storage/' . auth()->user()->image) : 'https://ui-avatars.com/api/?name=' . auth()->user()->name }}"
                                                alt="User">
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small fw-bold">Full Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" name="name" class="form-control form-control-custom"
                                                value="{{ old('name', auth()->user()->name) }}" required>
                                        </div>
                                    </div>

                                    <div class="mb-5">
                                        <label class="form-label small fw-bold">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" class="form-control form-control-custom"
                                                value="{{ old('email', auth()->user()->email) }}" required>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-save-profile">Save Information</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card rounded shadow-sm border-0 mb-4">
                            <div class="card-header-custom">
                                <h5 class="mb-0 fw-bold"><i class="bi bi-key-fill text-warning"></i>Security Settings</h5>
                            </div>
                            <div class="card-body p-4">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 18px; background: #fff;">
                            <div class="p-1" style="background: #dc3545;"></div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <div class="d-flex align-items-center">
                                        <div class="delete-icon-box me-3">
                                            <i class="bi bi-trash3-fill text-danger fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-dark fw-bold mb-0" style="letter-spacing: -0.5px;">Delete
                                                Account</h6>
                                            <small class="text-danger fw-medium opacity-75">
                                                <i class="bi bi-exclamation-circle-fill me-1"></i>Permanent action
                                            </small>
                                        </div>
                                    </div>

                                    <div class="delete-action">
                                        @include('profile.partials.delete-user-form')
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
