<nav class="navbar navbar-expand navbar-admin rounded-3 mb-4 px-3 shadow-sm bg-white">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1 text-secondary">Dashboard Overview</span>
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
                <div class="d-flex align-items-center" role="button" id="profileDropdown" data-bs-toggle="dropdown"
                    aria-expanded="false" style="cursor: pointer;">
                    
                    <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                         class="rounded-circle border shadow-sm"
                         width="40" height="40" style="object-fit: cover;" alt="Profile">
                    
                    <span class="ms-2 fw-semibold d-none d-md-inline">
                        {{ explode(' ', trim(Auth::user()->name))[0] }}
                    </span>
                    
                    <i class="fas fa-chevron-down ms-2 small text-muted"></i>
                </div>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>
                            Profile</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2"></i>
                            Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>