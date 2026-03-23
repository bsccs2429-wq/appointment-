<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Celestia Medical Center') }} | Excellence in Care</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Vite Assets (Bootstrap + Custom CSS) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }
        html, body {
            overflow-x: hidden !important;
            width: 100%;
            position: relative;
        }
    </style>
</head>
<body style="overflow-x: hidden;">
    <div style="overflow-x: hidden; width: 100%;">
    <nav class="navbar navbar-expand-lg fixed-top glass-nav">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Celestia Health" style="height: 42px; width: auto;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link mx-2" href="#services">Departments</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="#doctors">Specialists</a></li>
                    @guest
                        <li class="nav-item"><a class="nav-link mx-2" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-primary text-white px-4 ms-lg-3" href="{{ route('register') }}">Book Appointment</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link mx-2" href="{{ route('home') }}">Dashboard</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="hero-bg-shape"></div>
        <div class="hero-circle-1"></div>

        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-duration="1000">

                    <h1 class="hero-title mb-4">
                        Healing Hands, <br>
                        <span class="text-primary position-relative d-inline-block">
                            Caring Hearts.
                            <svg class="position-absolute w-100 start-0 bottom-0 mb-n2 text-info opacity-25" style="height: 12px; z-index: -1;" fill="currentColor" viewBox="0 0 100 20" preserveAspectRatio="none">
                                <path d="M0 10 Q 50 25 100 10 L 100 20 L 0 20 Z"></path>
                            </svg>
                        </span>
                    </h1>

                    <p class="lead text-secondary mb-5 col-lg-11 lh-lg">Experience the future of healthcare today. From advanced diagnostics to personalized recovery plans, we are with you every step of the way.</p>

                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg rounded-pill shadow-lg hover-lift py-3 px-5 fw-bold d-flex align-items-center justify-content-center">
                            Book Appointment <i class="bi bi-calendar-check ms-2"></i>
                        </a>
                        <a href="tel:+1234567890" class="btn btn-outline-dark btn-lg rounded-pill shadow-sm hover-lift py-3 px-5 fw-bold d-flex align-items-center justify-content-center">
                            <i class="bi bi-telephone-fill me-2"></i> Emergency
                        </a>
                    </div>


                </div>

                <div class="col-lg-6 position-relative hero-img-container" data-aos="zoom-in" data-aos-duration="1200">
                    <div class="hero-img-wrapper position-relative d-flex justify-content-center">

                        <!-- Decorative gradient ring behind image -->
                        <div class="hero-blob-ring"></div>

                        <!-- Doctor Image -->
                        <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&q=80&w=600&h=700" alt="Caring Doctor" class="hero-main-img">

                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Why Choose Us Section -->
    <section id="about" class="py-5 position-relative overflow-hidden" style="background-color: #f8fbff;">
        <!-- Decorative bg elements -->
        <div class="position-absolute top-0 end-0 p-5 mt-5">
            <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-25 text-primary">
                <circle cx="100" cy="100" r="100" fill="currentColor" fill-opacity="0.1"/>
            </svg>
        </div>

        <div class="container py-5 position-relative">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill text-uppercase ls-1 mb-3">Core Values</span>
                    <h2 class="display-5 fw-bold mb-3">Redefining <span class="text-primary">Healthcare Standards</span></h2>
                    <p class="text-secondary lead">We combine cutting-edge technology with human compassion to bring you the best possible care experience.</p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 border-0 shadow-sm p-4 feature-card rounded-4">
                        <div class="feature-icon-wrapper bg-primary-subtle text-primary">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Safety First</h4>
                        <p class="text-muted mb-0">We adhere to the strictest international safety protocols. Your well-being involves a sterile, safe environment.</p>
                    </div>
                </div>

                <!-- Middle Top -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                     <div class="card h-100 border-0 shadow-sm p-4 feature-card rounded-4">
                        <div class="feature-icon-wrapper bg-info-subtle text-info">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4 class="fw-bold mb-3">24/7 Support</h4>
                         <p class="text-muted mb-0">Medical emergencies don't wait, and neither do we. Our team is available round the clock for you.</p>
                    </div>
                </div>

                 <!-- Right Column -->
                 <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                     <div class="card h-100 border-0 shadow-sm p-4 feature-card rounded-4">
                         <div class="feature-icon-wrapper bg-success-subtle text-success">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Expert Team</h4>
                         <p class="text-muted mb-0">Our specialists are leaders in their fields, bringing years of experience and dedication to your recovery.</p>
                    </div>
                </div>

                <!-- Bottom Row for Balance -->
                 <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card h-100 border-0 shadow-sm p-4 feature-card rounded-4">
                        <div class="feature-icon-wrapper bg-warning-subtle text-warning">
                             <i class="bi bi-hospital"></i>
                        </div>
                         <h4 class="fw-bold mb-3">Modern Facilities</h4>
                         <p class="text-muted mb-0">Equipped with the latest medical technology to ensure accurate diagnosis and effective treatment.</p>
                    </div>
                </div>

                 <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                     <div class="card h-100 border-0 shadow-sm p-4 feature-card rounded-4">
                        <div class="feature-icon-wrapper bg-danger-subtle text-danger">
                             <i class="bi bi-heart-pulse"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Advanced Care</h4>
                        <p class="text-muted mb-0">From prevention to complex surgery, we cover the full spectrum of medical needs with care.</p>
                    </div>
                </div>

                 <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                     <div class="card h-100 border-0 shadow-sm p-4 feature-card rounded-4">
                         <div class="feature-icon-wrapper bg-primary-subtle text-primary">
                             <i class="bi bi-emoji-smile"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Patient Satisfaction</h4>
                        <p class="text-muted mb-0">Our patients are our priority. We strive to make every visit comfortable, transparent, and reassuring.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section py-5">
        <div class="container py-4">
            <div class="row text-center g-4">
                <div class="col-md-3 col-6" data-aos="fade-up">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold mb-0">15+</h3>
                        <p class="opacity-75">Years Experience</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold mb-0">50+</h3>
                        <p class="opacity-75">Specialist Doctors</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold mb-0">10k+</h3>
                        <p class="opacity-75">Happy Patients</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold mb-0">24/7</h3>
                        <p class="opacity-75">Emergency Service</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Our Specialized Departments</h2>
                <p class="text-muted">Comprehensive care tailored to your specific needs.</p>
            </div>
            <div class="row g-4">
                @forelse($departments as $index => $dept)
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="card h-100 border-0 shadow-sm p-0 overflow-hidden feature-card">
                            <div class="row g-0 h-100">
                                <div class="col-7 p-4 d-flex flex-column justify-content-center">
                                    @php
                                        $icon = 'bi-hospital';
                                        $color = 'primary';
                                        $imgUrl = 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&q=80&w=600'; // Default Hospital

                                        if (stripos($dept->name, 'Cardiology') !== false) {
                                            $icon = 'bi-heart-pulse-fill';
                                            $color = 'danger';
                                            $imgUrl = 'https://plus.unsplash.com/premium_photo-1673953509975-576678fa6710?auto=format&fit=crop&q=80&w=600'; // Heart
                                        }
                                        elseif (stripos($dept->name, 'Neurology') !== false) {
                                            $icon = 'bi-activity';
                                            $color = 'info';
                                            $imgUrl = 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&q=80&w=600'; // Brain/Tech
                                        }
                                        elseif (stripos($dept->name, 'Pediatrics') !== false) {
                                            $icon = 'bi-emoji-smile-fill';
                                            $color = 'warning';
                                            $imgUrl = 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&q=80&w=600'; // Happy Kid
                                        }
                                        elseif (stripos($dept->name, 'Orthopedics') !== false) {
                                            $icon = 'bi-person-standing';
                                            $color = 'success';
                                            $imgUrl = 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&q=80&w=600'; // Bone/Xray or Physical Therapy
                                        }
                                        elseif (stripos($dept->name, 'Dermatology') !== false) {
                                            $icon = 'bi-droplet-fill';
                                            $color = 'primary';
                                            $imgUrl = 'https://images.unsplash.com/photo-1556760544-74068565f05c?auto=format&fit=crop&q=80&w=600'; // Skin/Beauty
                                        }
                                        elseif (stripos($dept->name, 'Surgery') !== false) {
                                            $icon = 'bi-bandaid-fill';
                                            $color = 'secondary';
                                            $imgUrl = 'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&q=80&w=600'; // Surgery
                                        }
                                    @endphp

                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-shape bg-{{ $color }}-subtle text-{{ $color }} rounded-circle me-3" style="width: 40px; height: 40px;">
                                            <i class="bi {{ $icon }}"></i>
                                        </div>
                                        <h4 class="fw-bold mb-0 text-dark">{{ $dept->name }}</h4>
                                    </div>
                                    <p class="text-muted small mb-3">{{ Str::limit($dept->description, 90) }}</p>
                                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-{{ $color }} small">
                                        Learn More <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                                <div class="col-5">
                                    <img src="{{ $imgUrl }}" class="w-100 h-100" style="object-fit: cover; min-height: 200px;" alt="{{ $dept->name }}">
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Fallback -->
                     <div class="col-lg-6">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <p>No Departments Found</p>
                        </div>
                     </div>
                @endforelse

            </div>
        </div>
    </section>

    <section id="doctors" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Meet Our Specialists</h2>
                <p class="text-muted">Experienced doctors dedicated to your recovery.</p>
            </div>
            <div class="row g-4">

                @forelse($doctors as $index => $doc)
                    <div class="col-md-3" data-aos="zoom-in" data-aos-delay="{{ ($index + 1) * 100 }}">
                         <div class="card h-100 border-0 shadow-sm text-center p-3 hover-lift">
                            <div class="card-body">
                                <div class="mb-3 position-relative">
                                    @php
                                        // Skip "Dr." title to get real first name
                                        $nameParts = array_filter(explode(' ', $doc->user->name));
                                        $firstName = strtolower(count($nameParts) > 1 ? array_values($nameParts)[1] : array_values($nameParts)[0]);
                                        $femaleNames = ['jane','sarah','emily','emma','anna','mary','lisa','julia','grace','sophia','olivia','ava','mia','natalie','jessica','jennifer','linda','patricia','barbara','elizabeth','helen','diana','rachel','amanda','stephanie','carol','ruth','sharon','laura','hannah','susan','karen','betty','dorothy','sandra','margaret','ashley','kimberly','donna','michelle','carol','deborah'];
                                        $isFemale = in_array($firstName, $femaleNames);

                                        $maleDoctorPhotos = [
                                            'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1622902046580-2b47f46669f5?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1638202993928-7267aad84c31?auto=format&fit=crop&q=80&w=200&h=200',
                                        ];
                                        $femaleDoctorPhotos = [
                                            'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1527613426441-4da17471b66d?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1573496799652-408c2ac9fe98?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1609207925210-c8fc8d71cc33?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1590649590531-9e1de64b8bb6?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1651008376811-b90baee60c1f?auto=format&fit=crop&q=80&w=200&h=200',
                                            'https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&q=80&w=200&h=200',
                                        ];

                                        // Use $index so each doctor in the list gets a DIFFERENT photo
                                        $pool   = $isFemale ? $femaleDoctorPhotos : $maleDoctorPhotos;
                                        $imgUrl = $pool[$index % count($pool)];

                                        if ($doc->user->profile_photo_path) {
                                            $imgUrl = asset('storage/' . $doc->user->profile_photo_path);
                                        }
                                    @endphp
                                     <img src="{{ $imgUrl }}" class="rounded-circle shadow-sm" width="100" height="100" style="object-fit: cover; border: 3px solid #f8f9fa;">
                                </div>
                                <h5 class="fw-bold mb-1">{{ $doc->user->name }}</h5>
                                <p class="text-primary small mb-2 fw-bold">{{ $doc->department->name }}</p>
                                <p class="text-muted small">{{ $doc->specialization }}</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 w-100">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Doctors if DB is empty -->
                     <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                         <div class="card h-100 border-0 shadow-sm text-center p-3 hover-lift">
                            <div class="card-body">
                                <div class="mb-3">
                                     <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&q=80&w=200&h=200" class="rounded-circle shadow-sm" width="100" height="100" style="object-fit: cover;">
                                </div>
                                <h5 class="fw-bold mb-1">Dr. James Wilson</h5>
                                <p class="text-primary small mb-2 fw-bold">Cardiology</p>
                                <p class="text-muted small">Senior Cardiologist</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 w-100">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                         <div class="card h-100 border-0 shadow-sm text-center p-3 hover-lift">
                            <div class="card-body">
                                <div class="mb-3">
                                     <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&q=80&w=200&h=200" class="rounded-circle shadow-sm" width="100" height="100" style="object-fit: cover;">
                                </div>
                                <h5 class="fw-bold mb-1">Dr. Sarah Palmer</h5>
                                <p class="text-primary small mb-2 fw-bold">Pediatrics</p>
                                <p class="text-muted small">Child Specialist</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 w-100">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                         <div class="card h-100 border-0 shadow-sm text-center p-3 hover-lift">
                            <div class="card-body">
                                <div class="mb-3">
                                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&q=80&w=200&h=200" class="rounded-circle shadow-sm" width="100" height="100" style="object-fit: cover;">
                                </div>
                                <h5 class="fw-bold mb-1">Dr. Michael Chen</h5>
                                <p class="text-primary small mb-2 fw-bold">Neurology</p>
                                <p class="text-muted small">Brain Specialist</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 w-100">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-3" data-aos="zoom-in" data-aos-delay="400">
                         <div class="card h-100 border-0 shadow-sm text-center p-3 hover-lift">
                            <div class="card-body">
                                <div class="mb-3">
                                     <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=200&h=200" class="rounded-circle shadow-sm" width="100" height="100" style="object-fit: cover;">
                                </div>
                                <h5 class="fw-bold mb-1">Dr. Emily White</h5>
                                <p class="text-primary small mb-2 fw-bold">Orthopedics</p>
                                <p class="text-muted small">Surgeon</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 w-100">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
             <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Patient Stories</h2>
                <p class="text-muted">Hear from those who have experienced our care.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="text-muted mb-4">"The level of care I received was outstanding. The doctors listened to my concerns and explained everything clearly. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Patient" class="testimonial-img me-3">
                            <div>
                                <h6 class="fw-bold mb-0">Sarah Johnson</h6>
                                <small class="text-muted">Recovered Patient</small>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="text-muted mb-4">"The facilities are state-of-the-art and the nursing staff is incredibly kind. I felt safe and well-cared for throughout my stay."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Patient" class="testimonial-img me-3">
                            <div>
                                <h6 class="fw-bold mb-0">Michael Chen</h6>
                                <small class="text-muted">Surgery Patient</small>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="testimonial-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                        <p class="text-muted mb-4">"Booking an appointment was seamless, and I didn't have to wait long. The digital records system makes follow-ups so easy."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Patient" class="testimonial-img me-3">
                            <div>
                                <h6 class="fw-bold mb-0">Emily Davis</h6>
                                <small class="text-muted">Regular Checkup</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-primary text-white text-center">
        <div class="container py-5" data-aos="zoom-in">
            <h2 class="display-5 fw-bold mb-4">Ready to Prioritize Your Health?</h2>
            <p class="lead mb-5 opacity-75 col-lg-8 mx-auto">Join thousands of satisfied patients who trust Celestia Medical Center. Book your appointment today and experience the difference.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill shadow-lg px-5 text-primary fw-bold">Book Now</a>
        </div>
    </section>

    <footer class="bg-dark text-light pt-5 pb-3">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Celestia Health" style="height: 50px; width: auto;" class="mb-3">
                    <p class="text-secondary">Providing world-class healthcare with a personal touch. We are dedicated to your well-being.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3 text-white">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#about" class="footer-link">About Us</a></li>
                        <li><a href="#services" class="footer-link">Departments</a></li>
                        <li><a href="#doctors" class="footer-link">Doctors</a></li>
                        <li><a href="#contact" class="footer-link">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3 text-white">Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="tel:+1234567890" class="footer-link">Emergency</a></li>
                        <li><a href="#services" class="footer-link">Checkups</a></li>
                        <li><a href="#services" class="footer-link">Treatment</a></li>
                        <li><a href="#services" class="footer-link">Diagnosis</a></li>
                    </ul>
                </div>
                <div id="contact" class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3 text-white">Contact Us</h5>
                   <ul class="list-unstyled text-secondary">
                        <li class="mb-2">
                            <a href="https://maps.google.com/?q=123+Health+Street,+Medical+City" target="_blank" class="footer-link d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt text-primary"></i> 123 Health Street, Medical City
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="tel:+12345678900" class="footer-link d-flex align-items-center gap-2">
                                <i class="bi bi-telephone text-primary"></i> +1 234 567 8900
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="mailto:info@celestiahealth.com" class="footer-link d-flex align-items-center gap-2">
                                <i class="bi bi-envelope text-primary"></i> info@celestiahealth.com
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary opacity-25">
             <div class="text-center">
                <p class="text-secondary mb-0 small">&copy; {{ date('Y') }} Celestia Medical Center. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- AOS Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true });

        // Navbar Scrolled State
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.glass-nav').classList.add('scrolled');
            } else {
                document.querySelector('.glass-nav').classList.remove('scrolled');
            }
        });
    </script>
    </div>
</body>
</html>
