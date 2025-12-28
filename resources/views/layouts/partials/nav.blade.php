<nav class="navbar navbar-expand-lg navbar-dark bg-info shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ url('/') }}">
            Dhaka Softwares
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->is('blog') ? 'active fw-bold' : '' }}" href="{{ route('blog') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 text-white" href="#">Contact</a>
                </li>

                @if (Route::has('login'))
                    @auth
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-dark rounded-pill px-4 shadow-sm" href="{{ url('/dashboard') }}">
                                <i class="fas fa-th-large me-1"></i> Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3">
                            <button type="button" class="btn btn-outline-light rounded-pill px-3 fw-500 shadow-sm transition-all" 
                                    data-bs-toggle="modal" data-bs-target="#loginModal">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </button>
                        </li>

                        @if (Route::has('register'))
                            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                                <a class="btn btn-white text-info bg-white rounded-pill px-3 fw-bold shadow-sm" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i> Register
                                </a>
                            </li>
                        @endif
                    @endauth
                @endif
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar-nav .nav-link {
        transition: color 0.5s ease !important;
    }
    .btn {
        transition: transform 0.5s ease, box-shadow 0.5s ease !important;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;

    }
    .btn-white:hover {
        background-color: #f8f9fa !important;
        color: #0dcaf0 !important;
    }
</style>