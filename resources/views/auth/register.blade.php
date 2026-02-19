<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
            <h3 class="fw-bold mt-3 mb-1">Create Account</h3>
            <p class="text-muted small">Join GrowSync and start farming smarter</p>
        </x-slot>

        @if ($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 small rounded-3">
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
                <label for="name" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Full Name') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="far fa-user text-muted"></i></span>
                    <input id="name" class="form-control border-start-0 ps-0" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Email Address') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0 ps-0" type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Password') }}</label>
                    <input id="password" class="form-control" type="password" name="password" required placeholder="••••••••">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Confirm') }}</label>
                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required placeholder="••••••••">
                </div>
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                        <label class="form-check-label small text-muted" for="terms">
                            {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                    'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="text-success text-decoration-none fw-bold">'.__('Terms').'</a>',
                                    'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="text-success text-decoration-none fw-bold">'.__('Privacy').'</a>',
                            ]) !!}
                        </label>
                    </div>
                </div>
            @endif

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-auth shadow-sm">
                    {{ __('Create Account') }}
                </button>
            </div>
        </form>

        <x-slot name="footer">
            <p class="text-muted small">Already have an account? <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Sign In instead</a></p>
        </x-slot>
    </x-authentication-card>
</x-guest-layout>
