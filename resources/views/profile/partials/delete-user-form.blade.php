<section class="danger-card">
    <div class="danger-body">
        <div class="danger-header">
            <div class="danger-info">
                <div class="danger-icon">
                    <i class="bi bi-shield-slash-fill"></i>
                </div>
                <div>
                    <h5>{{ __('Danger Zone') }}</h5>
                    <p>{{ __('Permanently remove your account and all associated data. This action cannot be undone.') }}</p>
                </div>
            </div>

            <button 
                class="danger-btn"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            >
                <i class="bi bi-trash3"></i>
                {{ __('Delete Account') }}
            </button>
        </div>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <div class="modal-wrap">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="warning-wrap">
                        <span class="pulse"></span>
                        <i class="bi bi-exclamation-octagon"></i>
                    </div>

                    <h3>{{ __('Are you absolutely sure?') }}</h3>
                    <p>{{ __('This action is irreversible. Please confirm by entering your password.') }}</p>

                    <div class="password-box">
                        <i class="bi bi-key-fill"></i>
                        <input 
                            type="password"
                            name="password"
                            placeholder="{{ __('Enter your password') }}"
                        />
                    </div>

                    @if($errors->userDeletion->get('password'))
                        <div class="error-text">
                            <i class="bi bi-info-circle"></i>
                            {{ $errors->userDeletion->first('password') }}
                        </div>
                    @endif

                    <div class="action-buttons">
                        <button type="button" class="btn-cancel" x-on:click="$dispatch('close')">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn-delete">
                            {{ __('Delete Forever') }}
                        </button>
                    </div>
                </form>
            </div>
        </x-modal>
    </div>
</section>
