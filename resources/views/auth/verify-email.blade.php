<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
            <h3 class="fw-bold mt-3 mb-1">Verify Email</h3>
            <p class="text-muted small">Almost there! Just one more step.</p>
        </x-slot>

        <div class="text-center mb-4">
            <div class="bg-success bg-opacity-10 p-4 rounded-circle d-inline-block mb-3">
                <i class="far fa-paper-plane text-success fa-2x animate-float"></i>
            </div>
            <p class="small text-muted">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?') }}
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 small rounded-3">
                <i class="fas fa-check-circle me-2"></i>
                {{ __('A new verification link has been sent to your email address.') }}
            </div>
        @endif

        <div class="d-grid gap-2 mb-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-auth w-100 shadow-sm">
                    {{ __('Resend Verification Email') }}
                </button>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <a href="{{ route('profile.show') }}" class="text-decoration-none small text-muted hover-success">
                <i class="far fa-user-circle me-1"></i> {{ __('Edit Profile') }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none small text-danger p-0 fw-medium">
                    <i class="fas fa-sign-out-alt me-1"></i> {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </x-authentication-card>
</x-guest-layout>
