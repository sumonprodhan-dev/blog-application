<!DOCTYPE html>
<html lang="en">
@include('layouts.dashboard.partials.header')
@stack('styles')

<body>
    @include('layouts.dashboard.partials.sidebar')

    <div class="main-content">
        @include('layouts.dashboard.partials.topbar')

        @yield('admin_content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000
            });
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>