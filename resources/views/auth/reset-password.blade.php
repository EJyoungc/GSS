<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
            <h3 class="fw-bold mt-3 mb-1">Set New Password</h3>
            <p class="text-muted small">Secure your account with a new password</p>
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

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Email Address') }}</label>
                <input id="email" class="form-control bg-light" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('New Password') }}</label>
                <input id="password" class="form-control" type="password" name="password" required autofocus autocomplete="new-password" placeholder="••••••••">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label small fw-semibold text-uppercase tracking-wider text-muted">{{ __('Confirm New Password') }}</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-auth shadow-sm">
                    {{ __('Update Password') }}
                </button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
