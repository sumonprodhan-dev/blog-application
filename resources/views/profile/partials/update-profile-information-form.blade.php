<section>
    <header class="mb-4">
        <h5 class="fw-bold text-dark">
            <i class="bi bi-person-circle me-2 text-primary"></i>{{ __('Profile Information') }}
        </h5>
        <p class="text-muted small">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted" for="name">{{ __('Full Name') }}</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-person"></i></span>
                <input id="name" name="name" type="text" 
                    class="form-control border-0 bg-light py-2 shadow-none" 
                    value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            </div>
            @if($errors->get('name'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first('name') }}</div>
            @endif
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted" for="email">{{ __('Email Address') }}</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-envelope"></i></span>
                <input id="email" name="email" type="email" 
                    class="form-control border-0 bg-light py-2 shadow-none" 
                    value="{{ old('email', $user->email) }}" required autocomplete="username">
            </div>
            
            @if($errors->get('email'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first('email') }}</div>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 rounded-3" style="background-color: #fff4e5; border-left: 4px solid #ffa117;">
                    <p class="small text-dark mb-1">
                        <i class="bi bi-patch-exclamation-fill text-warning me-1"></i>
                        {{ __('Your email address is unverified.') }}
                    </p>
                    <button form="send-verification" class="btn btn-link p-0 text-decoration-none small fw-bold text-primary">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-success small fw-bold">
                            <i class="bi bi-send-check-fill me-1"></i> {{ __('A new verification link has been sent.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-5">
            <button type="submit" class="btn btn-primary px-4 py-2 fw-bold rounded-3 shadow-sm transition-all border-0">
                <i class="bi bi-check-circle me-1"></i> {{ __('Save Information') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" 
                    class="text-success small fw-bold">
                    <i class="bi bi-stars me-1"></i> {{ __('Profile Updated!') }}
                </div>
            @endif
        </div>
    </form>
</section>

<style>
    /* ড্যাশবোর্ড স্টাইল সামঞ্জস্য */
    .input-group-text {
        border-radius: 12px 0 0 12px !important;
        font-size: 1rem;
    }
    .form-control {
        border-radius: 0 12px 12px 0 !important;
    }
    .form-control:focus {
        background-color: #f8f9fa !important;
    }
    .btn-primary {
        background: linear-gradient(45deg, #0d6efd, #0b5ed7);
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4) !important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>