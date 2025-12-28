@extends('layouts.app')

@section('content')
    <div class="container mt-5 py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0" style="border-radius: 25px; overflow: hidden;">

                    <div class="card-body p-5 pb-3">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-dark">Create Account</h2>
                            <p class="text-muted small">Join Dhaka Softwares today! It only takes a minute.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm small mb-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label small fw-bold text-secondary text-uppercase">Full
                                    Name</label>
                                <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input type="text" name="name" id="name"
                                        class="form-control border-0 bg-light ps-0 shadow-none" style="height: 48px;"
                                        value="{{ old('name') }}" required autofocus placeholder="John Doe">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold text-secondary text-uppercase">Email
                                    Address</label>
                                <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email" id="email"
                                        class="form-control border-0 bg-light ps-0 shadow-none" style="height: 48px;"
                                        value="{{ old('email') }}" required placeholder="example@mail.com">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password"
                                    class="form-label small fw-bold text-secondary text-uppercase">Password</label>
                                <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" name="password" id="password"
                                        class="form-control border-0 bg-light ps-0 shadow-none" style="height: 48px;"
                                        required placeholder="••••••••">
                                    <button class="input-group-text border-0 bg-light px-3" type="button"
                                        onclick="togglePassword('password', 'eye1')">
                                        <i class="fas fa-eye text-muted" id="eye1"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation"
                                    class="form-label small fw-bold text-secondary text-uppercase">Confirm Password</label>
                                <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text border-0 bg-light">
                                        <i class="fas fa-check-double text-muted"></i>
                                    </span>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control border-0 bg-light ps-0 shadow-none" style="height: 48px;"
                                        required placeholder="••••••••">
                                    <button class="input-group-text border-0 bg-light px-3" type="button"
                                        onclick="togglePassword('password_confirmation', 'eye2')">
                                        <i class="fas fa-eye text-muted" id="eye2"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary border-0 fw-bold shadow-sm"
                                    style="border-radius: 12px; height: 50px; background: linear-gradient(45deg, #4e73df, #224abe); transition: 0.3s;">
                                    REGISTER NOW <i class="fas fa-user-plus ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="text-center text-muted mb-4 mt-0">
                        Already have an account? <a href="{{ route('home') }}"
                            class="text-primary fw-bold text-decoration-none  pb-1">Login
                            Here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, eyeId) {
            const input = document.getElementById(inputId);
            const eye = document.getElementById(eyeId);

            if (input.type === 'password') {
                input.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            }
        }
    </script>
@endsection
