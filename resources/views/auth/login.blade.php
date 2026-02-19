<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
            <h3 class="fw-bold mt-3 mb-1">Welcome Back</h3>
            <p class="text-muted small">Please enter your details to sign in</p>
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

        @session('status')
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 small rounded-3">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Email Address') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0 ps-0" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label for="password" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Password') }}</label>
                    @if (Route::has('password.request'))
                        <a class="text-decoration-none small text-success fw-medium" href="{{ route('password.request') }}">
                            {{ __('Forgot?') }}
                        </a>
                    @endif
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password" class="form-control border-start-0 ps-0" type="password" name="password" required placeholder="••••••••">
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label small text-muted" for="remember_me">{{ __('Keep me signed in') }}</label>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-auth shadow-sm">
                    {{ __('Sign In') }}
                </button>
            </div>
        </form>

        <x-slot name="footer">
            <p class="text-muted small">Don't have an account? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Create one for free</a></p>
        </x-slot>
    </x-authentication-card>
</x-guest-layout>
