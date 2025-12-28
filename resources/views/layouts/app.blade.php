<!DOCTYPE html>
<html lang="en">
@vite(['resources/css/app.css', 'resources/js/app.js'])
@include('layouts.partials.heade')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<body class="font-sans antialiased">
    @include('layouts.partials.nav')

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 25px; overflow: hidden;">

                <div class="modal-header border-bottom-0 pb-0">
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-5 pt-0">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-dark">Welcome Back</h2>
                        <p class="text-muted small">Enter your credentials to access your account</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary text-uppercase">Email Address</label>
                            <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                <span class="input-group-text border-0 bg-light">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email"
                                    class="form-control border-0 bg-light ps-0 shadow-none" style="height: 48px;"
                                    placeholder="name@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary text-uppercase">Password</label>
                            <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                <span class="input-group-text border-0 bg-light">
                                    <i class="fas fa-lock text-black"></i>
                                </span>
                                <input type="password" name="password" id="passwordInput"
                                    class="form-control border-0 bg-light ps-0 shadow-none" style="height: 48px;"
                                    placeholder="••••••••" required>
                                <span class="input-group-text border-0 bg-light" id="togglePassword"
                                    style="cursor: pointer;">
                                    <i class="fas fa-eye text-muted" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input shadow-none" type="checkbox" name="remember"
                                    id="remember_me">
                                <label class="form-check-label small text-muted" for="remember_me">Keep me logged
                                    in</label>
                            </div>
                            <a href="#" class="small text-decoration-none fw-bold text-primary">Forgot
                                Password?</a>
                        </div>

                        <button class="w-100 btn btn-primary border-0 fw-bold shadow-sm" type="submit"
                            style="border-radius: 12px; height: 50px; background: linear-gradient(45deg, #4e73df, #224abe); transition: 0.3s;">
                            SIGN IN <i class="fas fa-arrow-right ms-2"></i>
                        </button>

                        <div class="text-center mt-4">
                            <p class="small text-muted mb-0">Don't have an account?
                                <a href="{{ route('register') }}"
                                    class="text-primary fw-bold text-decoration-none">Create One</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('togglePassword');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    const passwordInput = document.getElementById('passwordInput');
                    const eyeIcon = document.getElementById('eyeIcon');
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    eyeIcon.classList.toggle('fa-eye');
                    eyeIcon.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
