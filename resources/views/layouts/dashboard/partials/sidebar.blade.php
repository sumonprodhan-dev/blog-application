<div class="sidebar d-flex flex-column">
    <div class="p-4 text-center border-bottom border-secondary">
        <h4 class="fw-bold mb-0">AdminPanel</h4>
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" 
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
               <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.posts.index') }}" 
               class="nav-link {{ request()->routeIs('admin.posts.index') ? 'active' : '' }}">
               <i class="fas fa-file-alt me-2"></i> All Posts
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.posts.create') }}" 
               class="nav-link {{ request()->routeIs('admin.posts.create') ? 'active' : '' }}">
               <i class="fas fa-plus-circle me-2"></i> Create Post
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.categories.index') }}" 
               class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
               <i class="fas fa-list me-2"></i> Categories
            </a>
        </li>

        <li class="nav-item mt-auto">
            <a href="{{ url('/') }}" class="nav-link text-warning">
                <i class="fas fa-external-link-alt me-2"></i> View Website
            </a>
        </li>
    </ul>
</div>