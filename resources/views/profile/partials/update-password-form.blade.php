<section>
    <header class="mb-4">
        <h5 class="fw-bold text-dark">
            <i class="bi bi-shield-lock me-2 text-primary"></i>{{ __('Update Password') }}
        </h5>
        <p class="text-muted small">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted" for="update_password_current_password">{{ __('Current Password') }}</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="bi bi-lock-fill"></i></span>
                <input id="update_password_current_password" name="current_password" type="password" 
                    class="form-control border-0 bg-light py-2 shadow-none" 
                    autocomplete="current-password" placeholder="••••••••">
            </div>
            @if($errors->updatePassword->get('current_password'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted" for="update_password_password">{{ __('New Password') }}</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="bi bi-key-fill"></i></span>
                <input id="update_password_password" name="password" type="password" 
                    class="form-control border-0 bg-light py-2 shadow-none" 
                    autocomplete="new-password" placeholder="Enter new password">
            </div>
            @if($errors->updatePassword->get('password'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-muted" for="update_password_password_confirmation">{{ __('Confirm Password') }}</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="bi bi-check-all"></i></span>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" 
                    class="form-control border-0 bg-light py-2 shadow-none" 
                    autocomplete="new-password" placeholder="Repeat new password">
            </div>
            @if($errors->updatePassword->get('password_confirmation'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-5">
            <button type="submit" class="btn btn-warning px-4 py-2 fw-bold rounded-3 shadow-sm transition-all border-0">
                <i class="bi bi-arrow-repeat me-1"></i> {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" 
                    class="text-success small fw-bold">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ __('Saved successfully.') }}
                </div>
            @endif
        </div>
    </form>
</section>

<style>
    /* কাস্টম স্টাইলিং */
    .input-group-text {
        border-radius: 12px 0 0 12px !important;
        font-size: 1.1rem;
    }
    .form-control {
        border-radius: 0 12px 12px 0 !important;
    }
    .form-control:focus {
        background-color: #e9ecef !important;
    }
    .btn-warning {
        background: #ffc107;
        color: #212529;
    }
    .btn-warning:hover {
        background: #ffca2c;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4) !important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>