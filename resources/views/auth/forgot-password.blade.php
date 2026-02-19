<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
            <h3 class="fw-bold mt-3 mb-1">Reset Password</h3>
            <p class="text-muted small">Enter your email to receive a reset link</p>
        </x-slot>

        <div class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary mb-4 small rounded-3">
            <i class="fas fa-info-circle me-2"></i>
            {{ __('Forgot your password? No problem. We will email you a password reset link.') }}
        </div>

        @session('status')
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 small rounded-3">
                {{ $value }}
            </div>
        @endsession

        @if ($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 small rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Email Address') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0 ps-0" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-auth shadow-sm">
                    {{ __('Send Reset Link') }}
                </button>
            </div>
        </form>

        <x-slot name="footer">
            <a href="{{ route('login') }}" class="text-decoration-none small text-muted hover-success">
                <i class="fas fa-arrow-left me-1"></i> {{ __('Back to login') }}
            </a>
        </x-slot>
    </x-authentication-card>
</x-guest-layout>
