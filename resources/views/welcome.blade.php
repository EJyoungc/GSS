<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GrowSync | Smart Farming, Powered by Data</title>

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
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <i class="fas fa-seedling text-success fa-lg animate-float"></i>
                <span class="fw-bold text-dark">GrowSync</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Team</a></li>
                    <li class="nav-item"><a class="nav-link" href="#impact">Impact</a></li>
                    @if (Route::has('login'))
                        <li class="nav-item ms-lg-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign Up</a>
                                @endif
                            @endauth
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 animate-fade-up">
                    <div class="badge bg-success bg-opacity-10 text-success mb-3 px-3 py-2 rounded-pill">
                        <i class="fas fa-magic me-2"></i> IoT Powered Agriculture
                    </div>
                    <h1 class="display-4 mb-4">Smart Farming, <br><span class="text-gradient">Powered by Data</span>
                    </h1>
                    <p class="lead text-muted mb-5">
                        Automate irrigation, monitor crop health, and optimize yields with real-time analytics from
                        Edge-based agricultural sensors. Sustainable farming for the future.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg shadow">Get Started</a>
                        <a href="#how-it-works" class="btn btn-outline-primary btn-lg">Learn More</a>
                    </div>
                    <div class="mt-5 d-flex gap-4 text-muted small">
                        <span><i class="fas fa-check-circle text-success me-1"></i> Real-time Monitoring</span>
                        <span><i class="fas fa-check-circle text-success me-1"></i> Remote Control</span>
                        <span><i class="fas fa-check-circle text-success me-1"></i> Data Analytics</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <!-- Abstract decorative circle -->
                        <div class="position-absolute top-50 start-50 translate-middle bg-success opacity-10 rounded-circle"
                            style="width: 400px; height: 400px; filter: blur(40px); z-index: -1;"></div>
                        {{-- <img src="https://images.unsplash.com/photo-1625246333195-58197bd47fd2?q=80&w=1000&auto=format&fit=crop" --}}
                        <img src="{{ asset('img/GrowSync Tech.png') }}"

                            alt="Smart Farming Dashboard"
                            class="img-fluid hero-img rounded-4 border shadow-lg animate-float"
                            style="animation-delay: 1s;">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- How It Works -->
    <section id="how-it-works" class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-success fw-bold text-uppercase">Workflow</h6>
                <h2 class="mb-3">From Sensor to Insight</h2>
                <p class="text-muted col-lg-6 mx-auto">Seamlessly connect your physical farm to digital intelligence.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <i class="fas fa-wifi fa-3x text-success mb-3 opacity-75"></i>
                        <h5>Collect</h5>
                        <p class="small text-muted">Field Nodes gather soil moisture, temp, and humidity data.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <i class="fas fa-cloud-upload-alt fa-3x text-success mb-3 opacity-75"></i>
                        <h5>Transmit</h5>
                        <p class="small text-muted">Data is securely sent to the GrowSync Cloud via MQTT/HTTP.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <i class="fas fa-chart-line fa-3x text-success mb-3 opacity-75"></i>
                        <h5>Analyze</h5>
                        <p class="small text-muted">Our system processes data to generate actionable insights.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <i class="fas fa-water fa-3x text-success mb-3 opacity-75"></i>
                        <h5>Automate</h5>
                        <p class="small text-muted">Smart irrigation triggers automatically based on needs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features -->
    <section id="features" class="section-padding">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-5">
                    <h6 class="text-success fw-bold text-uppercase">Features</h6>
                    <h2>Everything you need to grow smarter</h2>
                    <p class="text-muted">Designed for both smallholder farms and commercial operations, providing
                        enterprise-grade tools at accessible levels.</p>
                    <a href="#" class="btn btn-link text-decoration-none px-0 mt-2">View all features <i
                            class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="icon-box">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <h4>Remote Monitoring</h4>
                                <p class="text-muted small">Check your farm status from anywhere in the world using our
                                    mobile-friendly dashboard.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="icon-box">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <h4>Smart Irrigation</h4>
                                <p class="text-muted small">Save water with automated scheduling based on real-time soil
                                    moisture levels.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Instant Alerts</h4>
                        <p class="text-muted small">Get notified via SMS or email immediately when critical thresholds
                            are breached.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4>Yield Analytics</h4>
                        <p class="text-muted small">Historical data reports to help you plan future planting seasons
                            effectively.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Team Management</h4>
                        <p class="text-muted small">Collaborate with your team, assign tasks, and monitor activities
                            centrally.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Preview -->
    <section class="section-padding">
        <div class="container">
            <div class="dashboard-preview">
                <span class="badge bg-white text-success rounded-pill px-3 py-2 mb-3">Early Access</span>
                <h2 class="text-white mb-3">Control Center for Your Crops</h2>
                <p class="text-white-50 col-lg-6 mx-auto mb-4">
                    Experience a clean, intuitive interface designed to give you clarity at a glance.
                </p>

                <!-- Mockup HTML Representation -->
                <div class="dashboard-mockup p-2 p-md-4 text-start text-dark">
                    <div class="row g-3">
                        <!-- Sidebar Mock -->
                        <div class="col-md-2 d-none d-md-block">
                            <div class="bg-light h-100 rounded p-3">
                                <div class="mb-3">
                                    <div class="bg-secondary opacity-25 rounded h-2 w-75"></div>
                                </div>
                                <div class="mb-2">
                                    <div class="bg-secondary opacity-10 rounded h-1 w-100"></div>
                                </div>
                                <div class="mb-2">
                                    <div class="bg-secondary opacity-10 rounded h-1 w-100"></div>
                                </div>
                                <div class="mb-2">
                                    <div class="bg-secondary opacity-10 rounded h-1 w-100"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Main Content Mock -->
                        <div class="col-md-10">
                            <div class="d-flex justify-content-between mb-3">
                                <div class="bg-secondary opacity-25 rounded h-3 w-25"></div>
                                <div class="bg-success opacity-75 rounded-circle h-3 w-3"></div>
                            </div>
                            <!-- Widgets -->
                            <div class="row g-3 mb-3">
                                <div class="col-4">
                                    <div class="bg-light p-3 rounded text-center">
                                        <i class="fas fa-thermometer-half text-danger mb-2"></i>
                                        <div class="fw-bold">24°C</div>
                                        <small class="text-muted">Temp</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-light p-3 rounded text-center">
                                        <i class="fas fa-tint text-primary mb-2"></i>
                                        <div class="fw-bold">62%</div>
                                        <small class="text-muted">Humidity</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-light p-3 rounded text-center">
                                        <i class="fas fa-water text-info mb-2"></i>
                                        <div class="fw-bold">ON</div>
                                        <small class="text-muted">Pump</small>
                                    </div>
                                </div>
                            </div>
                            <!-- Chart Mock -->
                            <div class="bg-light p-4 rounded d-flex align-items-end justify-content-between"
                                style="height: 150px;">
                                <div class="bg-success opacity-50 rounded" style="width: 10%; height: 40%;"></div>
                                <div class="bg-success opacity-50 rounded" style="width: 10%; height: 60%;"></div>
                                <div class="bg-success opacity-50 rounded" style="width: 10%; height: 35%;"></div>
                                <div class="bg-success opacity-50 rounded" style="width: 10%; height: 80%;"></div>
                                <div class="bg-success opacity-50 rounded" style="width: 10%; height: 50%;"></div>
                                <div class="bg-success opacity-50 rounded" style="width: 10%; height: 75%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why GrowSync & Impact -->
    <section id="impact" class="section-padding bg-earth bg-opacity-10">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?q=80&w=1000&auto=format&fit=crop"
                        class="img-fluid rounded-4 shadow-sm" alt="Sustainable Farming">
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h6 class="text-success fw-bold text-uppercase">Sustainability</h6>
                    <h2 class="mb-4">Growing for a Better Tomorrow</h2>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-leaf text-success mt-1 me-3"></i>
                            <div>
                                <strong>Reduce Water Waste</strong>
                                <p class="text-muted m-0">Precision irrigation ensures not a single drop is wasted.</p>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-seedling text-success mt-1 me-3"></i>
                            <div>
                                <strong>Optimize Resources</strong>
                                <p class="text-muted m-0">Targeted fertilizer and pesticide application protects the
                                    soil.</p>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-globe-americas text-success mt-1 me-3"></i>
                            <div>
                                <strong>Support SDGs</strong>
                                <p class="text-muted m-0">Contributing to Zero Hunger (SDG 2) and Responsible
                                    Consumption (SDG 12).</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-success fw-bold text-uppercase">Our Team</h6>
                <h2 class="mb-3">Meet the Experts</h2>
                <p class="text-muted col-lg-6 mx-auto">Driven by passion, innovation, and a commitment to sustainable
                    agriculture.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Team Member 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-3 hover-shadow transition-all">
                        <div class="mx-auto mb-3 position-relative" style="width: 120px; height: 120px;">
                            <img src="https://ui-avatars.com/api/?name=Elijah+Kawinga&background=1A4D2E&color=fff&size=200"
                                class="rounded-circle img-fluid border border-4 border-white shadow-sm" alt="Tapiwa M">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Elijah Kawinga</h5>
                            <span class="badge bg-success bg-opacity-10 text-success mb-3">Lead Developer</span>
                            <p class="small text-muted mb-3">Expert in IoT systems and cloud architecture, driving the
                                technical vision of GrowSync.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-muted hover-success"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted hover-success"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-3 hover-shadow transition-all">
                        <div class="mx-auto mb-3 position-relative" style="width: 120px; height: 120px;">
                            <img src="https://ui-avatars.com/api/?name=Wyness+Yotamu&background=4F9D69&color=fff&size=200"
                                class="rounded-circle img-fluid border border-4 border-white shadow-sm" alt="John Doe">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Wyness Yotamu</h5>
                            <span class="badge bg-success bg-opacity-10 text-success mb-3">Marketing & PR</span>
                            <p class="small text-muted mb-3">Focusing on crop science integration and maximizing yield
                                potential for farmers.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-muted hover-success"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted hover-success"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-3 hover-shadow transition-all">
                        <div class="mx-auto mb-3 position-relative" style="width: 120px; height: 120px;">
                            <img src="https://ui-avatars.com/api/?name=Innocent+Bodzalekani&background=143621&color=fff&size=200"
                                class="rounded-circle img-fluid border border-4 border-white shadow-sm"
                                alt="Jane Smith">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Innocent Bodzalekani</h5>
                            <span class="badge bg-success bg-opacity-10 text-success mb-3">Agricuture & Research</span>
                            <p class="small text-muted mb-3">Crafting intuitive and accessible interfaces for seamless
                                farm management.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-muted hover-success"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted hover-success"><i class="fab fa-dribbble"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding text-center">
        <div class="container">
            <h2 class="display-5 fw-bold mb-4">Start Smart Farming Today</h2>
            <p class="lead text-muted mb-5 col-lg-7 mx-auto">Join hundreds of farmers optimizing their growth with
                GrowSync.</p>
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 shadow-lg">Create Free Account</a>
            <p class="mt-3 text-muted small">No credit card required for free tier.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3 text-white">
                        <i class="fas fa-seedling text-success"></i>
                        <span class="fw-bold h5 m-0">GrowSync</span>
                    </div>
                    <p class="small">Empowering farmers with data-driven technology for a sustainable and productive
                        future.</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1">
                    <h5>Platform</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Dashboard</a></li>
                        <li class="mb-2"><a href="#">Mobile App</a></li>
                        <li class="mb-2"><a href="#">Hardware</a></li>
                        <li class="mb-2"><a href="#">Pricing</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h5>Company</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">About Us</a></li>
                        <li class="mb-2"><a href="#">Careers</a></li>
                        <li class="mb-2"><a href="#">Blog</a></li>
                        <li class="mb-2"><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>Newsletter</h5>
                    <p class="small">Subscribe for the latest agri-tech updates.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control form-control-sm border-0" placeholder="Email address">
                        <button class="btn btn-success btn-sm" type="button">Go</button>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary mt-5 pt-4 text-center small">
                <p class="mb-0">&copy; {{ date('Y') }} GrowSync. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Simple Scroll Reveal Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-up');
                        entry.target.style.opacity = 1;
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('section, .feature-card, .step-card').forEach((el) => {
                el.style.opacity = 0; // Hide initially
                observer.observe(el);
            });
        });
    </script>
</body>

</html>
