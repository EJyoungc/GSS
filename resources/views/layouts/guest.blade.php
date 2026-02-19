<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GrowSync') }} | Authentication</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .auth-background {
            background: linear-gradient(135deg, #f8f9fa 0%, #e8e3d7 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--gs-accent-green);
            box-shadow: 0 0 0 4px rgba(79, 157, 105, 0.1);
        }

        .auth-nav {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
        }

        .btn-auth {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
    </style>

    <!-- Styles -->
    @livewireStyles
</head>

<body>
    <div class="auth-background">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top auth-nav border-bottom">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                    <i class="fas fa-seedling text-success fa-lg animate-float"></i>
                    <span class="fw-bold text-dark">GrowSync</span>
                </a>
                <div class="ms-auto">
                    @if (Route::currentRouteName() == 'login')
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Create Account</a>
                    @elseif (Route::currentRouteName() == 'register')
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Log In</a>
                    @endif
                </div>
            </div>
        </nav>

        <main class="flex-grow-1 d-flex align-items-center py-5 mt-5">
            {{ $slot }}
        </main>

        <footer class="py-4 text-center">
            <div class="container">
                <p class="text-muted small mb-0">&copy; {{ date('Y') }} GrowSync. Sustainable Farming Solutions.</p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @livewireScripts
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <x-livewire-alert::scripts />
    @stack('scripts')
</body>

</html>
