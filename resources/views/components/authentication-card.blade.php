<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
            <div class="text-center mb-4 animate-fade-up">
                {{ $logo }}
            </div>
            
            <div class="card auth-card animate-fade-up shadow-lg">
                <div class="card-body p-4 p-md-5">
                    {{ $slot }}
                </div>
            </div>
            
            @if (isset($footer))
                <div class="mt-4 text-center animate-fade-up" style="animation-delay: 0.2s;">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>