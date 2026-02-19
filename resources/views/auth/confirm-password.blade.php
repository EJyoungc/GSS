<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
            <h3 class="fw-bold mt-3 mb-1">Secure Area</h3>
            <p class="text-muted small">Please confirm your password to continue</p>
        </x-slot>

        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark mb-4 small rounded-3">
            <i class="fas fa-shield-alt me-2 text-warning"></i>
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 small rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Password') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password" class="form-control border-start-0 ps-0" type="password" name="password" required autocomplete="current-password" autofocus placeholder="••••••••" />
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-auth shadow-sm">
                    {{ __('Confirm') }}
                </button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
