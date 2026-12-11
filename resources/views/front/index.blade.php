@extends('layout.body')
@section('content')

<!-- ============================================
     HERO SECTION
     ============================================ -->
<section id="portal-hero" class="position-relative overflow-hidden">
    <!-- Hero Background with Gradient Overlay -->
    <div class="hero-backdrop" style="background-image: url('{{ asset('assets/images/hero.png') }}');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-ambient-glow"></div>

    <div class="container position-relative py-5" style="z-index: 3; min-height: 85vh; display: flex; flex-direction: column; justify-content: center;">
        <div class="row align-items-center justify-content-between py-4">
            <!-- Hero Content Left -->
            <div class="col-lg-7 col-md-12 text-start text-white mb-5 mb-lg-0">
                <div class="hero-badge d-inline-flex align-items-center mb-3">
                    <span class="badge-dot"></span>
                    <span class="badge-text">Official Babcock University Academic Portal</span>
                </div>
                
                <h1 class="hero-title text-white fw-bold mb-3">
                    Get Your University Transcript <span class="hero-gold-text">Fast & Secure</span>
                </h1>
                
                <p class="hero-subtitle mb-4 text-white-50">
                    Access your official academic milestones anytime, anywhere. Request certified electronic transcripts or international courier deliveries with real-time tracking from start to finish.
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center pt-2">
                    <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.create') : route('requester.register') }}" class="btn btn-hero-gold rounded-pill px-4 py-3 fw-bold d-inline-flex align-items-center">
                        <span>{{ auth()->guard('requester')->check() ? 'Apply for Transcript' : 'Register & Apply' }}</span>
                        <i class="bi bi-arrow-right ms-2 fs-5"></i>
                    </a>
                    
                    @if(!auth()->guard('requester')->check())
                        <a href="{{ route('requester.login') }}" class="btn btn-hero-glass rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center">
                            <i class="bi bi-person-check me-2 fs-5"></i>
                            <span>Sign In / Track Status</span>
                        </a>
                    @else
                        <a href="{{ route('portal.dashboard') }}" class="btn btn-hero-glass rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center">
                            <i class="bi bi-speedometer2 me-2 fs-5"></i>
                            <span>Go to Portal</span>
                        </a>
                    @endif
                </div>

                <!-- Trust Points Under CTA -->
                <div class="row g-3 mt-4 pt-2">
                    <div class="col-auto">
                        <div class="hero-feature-item">
                            <i class="bi bi-shield-check text-warning me-2"></i>
                            <span>100% Certified Official</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="hero-feature-item">
                            <i class="bi bi-globe-americas text-info me-2"></i>
                            <span>Worldwide Dispatch</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="hero-feature-item">
                            <i class="bi bi-clock-history text-success me-2"></i>
                            <span>Live Status Tracking</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Quick Action Card Right -->
            <div class="col-lg-5 col-md-10 mx-auto">
                <div class="portal-quick-card glass-panel p-4 p-md-5 rounded-4 shadow-lg text-white">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-light border-opacity-10">
                        <div>
                            <span class="text-uppercase text-warning fw-bold small tracking-wider">Quick Access</span>
                            <h3 class="h4 fw-bold text-white mb-0 mt-1">Start Application</h3>
                        </div>
                        <div class="portal-icon-badge">
                            <i class="bi bi-mortarboard-fill text-warning fs-3"></i>
                        </div>
                    </div>

                    <p class="text-white-50 small mb-4">
                        Graduates and current students can initiate digital or physical transcript orders in less than 3 minutes.
                    </p>

                    <div class="quick-options-list mb-4">
                        <div class="quick-option-item d-flex align-items-center p-3 rounded-3 mb-2">
                            <div class="option-icon me-3">
                                <i class="bi bi-send-check-fill text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-white small">Electronic Format (Softcopy)</div>
                                <div class="text-white-50 extra-small">Sent directly to institutions or email</div>
                            </div>
                            <span class="badge bg-warning text-dark extra-small rounded-pill">Fast</span>
                        </div>

                        <div class="quick-option-item d-flex align-items-center p-3 rounded-3">
                            <div class="option-icon me-3">
                                <i class="bi bi-truck text-info"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-white small">Hardcopy Courier Delivery</div>
                                <div class="text-white-50 extra-small">Shipped via reliable domestic & global agents</div>
                            </div>
                            <span class="badge bg-info bg-opacity-25 text-info extra-small rounded-pill">Tracked</span>
                        </div>
                    </div>

                    <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.create') : route('requester.register') }}" class="btn btn-warning w-100 py-3 rounded-pill fw-bold text-dark d-flex align-items-center justify-content-center shadow-sm">
                        <span>Get Started Now</span>
                        <i class="bi bi-chevron-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Divider Transition -->
    <div class="hero-bottom-curve">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,80C480,85,600,75,720,58.7C840,43,960,21,1080,21.3C1200,21,1320,43,1380,53.3L1440,64L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="#F8FAFC"></path>
        </svg>
    </div>
</section>

<!-- ============================================
     STATS / CREDIBILITY BAR
     ============================================ -->
<section class="stats-ribbon py-4 bg-slate-light border-bottom">
    <div class="container">
        <div class="row g-4 justify-content-center text-center">
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <h3 class="fw-bolder text-navy mb-1 display-6">100%</h3>
                    <p class="text-muted mb-0 small text-uppercase fw-semibold">Authenticated Records</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <h3 class="fw-bolder text-navy mb-1 display-6">24/7</h3>
                    <p class="text-muted mb-0 small text-uppercase fw-semibold">Online Request Portal</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <h3 class="fw-bolder text-navy mb-1 display-6">150+</h3>
                    <p class="text-muted mb-0 small text-uppercase fw-semibold">Global Destinations</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <h3 class="fw-bolder text-navy mb-1 display-6">Instant</h3>
                    <p class="text-muted mb-0 small text-uppercase fw-semibold">Status Notifications</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     STEPS SECTION (HOW IT WORKS)
     ============================================ -->
<section class="section-padding bg-slate-light position-relative">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary-subtle text-primary text-uppercase px-3 py-2 rounded-pill fw-bold mb-2">Simple Workflow</span>
                <h2 class="section-headline fw-bolder text-navy mb-3">Steps to Apply for Your Transcript</h2>
                <p class="text-secondary lead fs-6">
                    Our digital pipeline ensures your request is processed systematically, verified accurately, and delivered reliably.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Step 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="classic-step-card h-100 p-4 rounded-4 bg-white shadow-sm d-flex flex-column text-start">
                    <div class="step-header d-flex align-items-center justify-content-between mb-4">
                        <div class="step-number-circle">01</div>
                        <div class="step-icon text-primary"><i class="bi bi-person-fill-lock fs-3"></i></div>
                    </div>
                    <h3 class="h5 fw-bold text-navy mb-2">Log in / Sign Up</h3>
                    <p class="text-muted small flex-grow-1">
                        Existing users log in with their credentials or UMIS data. New alumni can quickly register with their matric number, verify their email, and set up their profile.
                    </p>
                    <div class="step-tag mt-3 pt-2 border-top extra-small text-primary fw-semibold">
                        <i class="bi bi-shield-lock me-1"></i> Secure Authentication
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="classic-step-card h-100 p-4 rounded-4 bg-white shadow-sm d-flex flex-column text-start">
                    <div class="step-header d-flex align-items-center justify-content-between mb-4">
                        <div class="step-number-circle">02</div>
                        <div class="step-icon text-primary"><i class="bi bi-file-earmark-text-fill fs-3"></i></div>
                    </div>
                    <h3 class="h5 fw-bold text-navy mb-2">Select Type & Destination</h3>
                    <p class="text-muted small flex-grow-1">
                        Choose your preferred delivery format (digital softcopy or physical hardcopy). Specify recipient details, institution email, or physical courier address.
                    </p>
                    <div class="step-tag mt-3 pt-2 border-top extra-small text-primary fw-semibold">
                        <i class="bi bi-geo-alt me-1"></i> Global Coverage
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="classic-step-card h-100 p-4 rounded-4 bg-white shadow-sm d-flex flex-column text-start">
                    <div class="step-header d-flex align-items-center justify-content-between mb-4">
                        <div class="step-number-circle">03</div>
                        <div class="step-icon text-primary"><i class="bi bi-credit-card-2-front-fill fs-3"></i></div>
                    </div>
                    <h3 class="h5 fw-bold text-navy mb-2">Make Payment</h3>
                    <p class="text-muted small flex-grow-1">
                        Review the automatically calculated transcript and courier fees. Complete your payment securely via our integrated payment gateway with instant electronic receipts.
                    </p>
                    <div class="step-tag mt-3 pt-2 border-top extra-small text-primary fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Instant Receipt
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="classic-step-card h-100 p-4 rounded-4 bg-white shadow-sm d-flex flex-column text-start">
                    <div class="step-header d-flex align-items-center justify-content-between mb-4">
                        <div class="step-number-circle">04</div>
                        <div class="step-icon text-primary"><i class="bi bi-box-seam-fill fs-3"></i></div>
                    </div>
                    <h3 class="h5 fw-bold text-navy mb-2">Processing & Dispatch</h3>
                    <p class="text-muted small flex-grow-1">
                        Your request enters the official university verification workflow. Softcopies are dispatched immediately upon approval; hardcopies are assigned tracking numbers.
                    </p>
                    <div class="step-tag mt-3 pt-2 border-top extra-small text-primary fw-semibold">
                        <i class="bi bi-radar me-1"></i> Live Real-Time Tracking
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.create') : route('requester.register') }}" class="btn btn-navy-solid rounded-pill px-5 py-3 fw-bold shadow">
                <span>Start Your Application Now</span>
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============================================
     PROMOTIONAL / FEATURE SHOWCASE BENTO
     ============================================ -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <!-- Bento Box 1 -->
            <div class="col-lg-6">
                <div class="bento-card rounded-4 p-4 p-md-5 d-flex flex-column justify-content-between h-100 text-white position-relative overflow-hidden" 
                     style="background: linear-gradient(135deg, #002B5C 0%, #004282 100%);">
                    <div class="bento-glow"></div>
                    <div class="position-relative" style="z-index: 2;">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill mb-3">Convenient Access</span>
                        <h3 class="display-6 fw-bold text-white mb-3">Order Your Transcript From Anywhere</h3>
                        <p class="text-white-50 mb-4 fs-6">
                            No physical queues, no complex paperwork. Initiate, track, and complete your transcript request from the comfort of your home or office on any device.
                        </p>
                        <ul class="list-unstyled text-white-50 small mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Available for all graduating sets & regular programs</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Direct electronic dispatch to evaluation bodies (WES, etc.)</li>
                            <li><i class="bi bi-check-circle-fill text-warning me-2"></i> Secure integrated messaging with registry handlers</li>
                        </ul>
                    </div>
                    <div class="position-relative pt-3" style="z-index: 2;">
                        <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.create') : route('requester.register') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark">
                            <span>Apply Now</span>
                            <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bento Box 2 with Visual Image -->
            <div class="col-lg-6">
                <div class="bento-card-image rounded-4 overflow-hidden h-100 shadow-sm position-relative">
                    <img src="{{ asset('assets/images/img-1.png') }}" alt="Transcript Application" class="img-fluid w-100 h-100 object-fit-cover rounded-4">
                    <div class="bento-image-badge glass-panel p-3 rounded-3 text-white">
                        <div class="d-flex align-items-center">
                            <div class="badge-icon bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                <i class="bi bi-patch-check-fill fs-5"></i>
                            </div>
                            <div>
                                <h4 class="h6 fw-bold text-white mb-0">Direct Verification</h4>
                                <span class="extra-small text-white-50">Authorized by Babcock University Registry</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bento Box 3 Image -->
            <div class="col-lg-4">
                <div class="bento-card-image rounded-4 overflow-hidden h-100 shadow-sm position-relative">
                    <img src="{{ asset('assets/images/img-2.png') }}" alt="Transcript Courier Dispatch" class="img-fluid w-100 h-100 object-fit-cover rounded-4">
                </div>
            </div>

            <!-- Bento Box 4 -->
            <div class="col-lg-8">
                <div class="bento-card rounded-4 p-4 p-md-5 d-flex flex-column justify-content-between h-100 text-white position-relative overflow-hidden" 
                     style="background: linear-gradient(135deg, #0A192F 0%, #172A45 100%);">
                    <div class="bento-glow-gold"></div>
                    <div class="position-relative" style="z-index: 2;">
                        <span class="badge bg-info bg-opacity-25 text-info fw-bold px-3 py-1 rounded-pill mb-3">End-to-End Transparency</span>
                        <h3 class="display-6 fw-bold text-white mb-3">Track Your Request in Real-Time</h3>
                        <p class="text-white-50 mb-4 fs-6">
                            Know the exact approval stage of your document. From departmental sign-off to registry seal and courier handoff, you receive updates at each milestone.
                        </p>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                    <div class="text-warning fw-bold small"><i class="bi bi-bell-fill me-1"></i> Live Notifications</div>
                                    <div class="text-white-50 extra-small">Instant status emails for every stage</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                    <div class="text-info fw-bold small"><i class="bi bi-box-seam me-1"></i> Courier Tracking</div>
                                    <div class="text-white-50 extra-small">Waybill numbers for physical shipping</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="position-relative pt-2" style="z-index: 2;">
                        <a href="{{ route('track') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                            <span>Track Your Transcript</span>
                            <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     LATEST UNIVERSITY NEWS SECTION
     ============================================ -->
<section class="section-padding bg-white border-top" id="latest-news">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary text-uppercase px-3 py-2 rounded-pill fw-bold mb-2">University Bulletin</span>
                <h2 class="section-headline fw-bolder text-navy mb-0">Latest News from Babcock University</h2>
            </div>
            <a href="{{ route('news.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                View All News <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($latestNews ?? collect() as $article)
                <div class="col-md-4">
                    <div class="card border shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                                <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $article->category }}</span>
                                <span>{{ optional($article->published_at)->format('d M, Y') }}</span>
                            </div>
                            <h3 class="h5 fw-bold text-navy mb-2">
                                <a href="{{ route('news.show', $article->slug) }}" class="text-decoration-none text-navy">{{ $article->title }}</a>
                            </h3>
                            <p class="text-secondary small flex-grow-1 mb-3">
                                {{ $article->summary ?: Str::limit(strip_tags($article->content), 115) }}
                            </p>
                            <a href="{{ route('news.show', $article->slug) }}" class="small fw-bold text-primary text-decoration-none">
                                Read Article <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-4 rounded-4 bg-slate-light text-center border">
                        <p class="text-secondary mb-2">Stay tuned for official updates from the Office of the Registrar and University Administration.</p>
                        <a href="{{ route('news.index') }}" class="btn btn-sm btn-primary rounded-pill px-4">Visit News Center</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============================================
     FREQUENTLY ASKED QUESTIONS SECTION
     ============================================ -->
<section class="section-padding bg-slate-light border-top" id="faqs">
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Left Info Column -->
            <div class="col-lg-5 text-start">
                <span class="badge bg-primary-subtle text-primary text-uppercase px-3 py-2 rounded-pill fw-bold mb-2">Help & Support</span>
                <h2 class="display-6 fw-bolder text-navy mb-3">Got Questions? We Have Answers.</h2>
                <p class="text-secondary mb-4">
                    Find quick clarifications on the transcript application workflow, payment methods, delivery durations, and verification procedures.
                </p>

                <div class="p-4 rounded-4 bg-white shadow-sm border mb-4">
                    <h4 class="h6 fw-bold text-navy mb-2"><i class="bi bi-chat-dots-fill text-primary me-2"></i> Need Special Assistance?</h4>
                    <p class="text-muted small mb-3">
                        Our Registry handlers and support team are available to guide you through any inquiries.
                    </p>
                    <a href="mailto:info@babcock.edu.ng" class="btn btn-outline-primary rounded-pill btn-sm px-4 fw-bold">
                        <i class="bi bi-envelope me-1"></i> Contact Registry Support
                    </a>
                </div>
            </div>

            <!-- Right FAQ Accordion Column -->
            <div class="col-lg-7">
                <div class="accordion custom-faq-accordion" id="accordionPortalFAQ">
                    @forelse ($faqs as $key => $faq)
                        <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                            <h2 class="accordion-header" id="heading{{ $key }}">
                                <button class="accordion-button fw-bold text-navy py-3 px-4 @if($key !== 0) collapsed @endif" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{ $key }}" 
                                        aria-expanded="{{ $key === 0 ? 'true' : 'false' }}" 
                                        aria-controls="collapse{{ $key }}">
                                    <span class="faq-q-number me-3 text-primary">{{ sprintf('%02d', $key + 1) }}</span>
                                    <span>{{ $faq->question }}</span>
                                </button>
                            </h2>
                            <div id="collapse{{ $key }}" 
                                 class="accordion-collapse collapse @if($key === 0) show @endif" 
                                 aria-labelledby="heading{{ $key }}" 
                                 data-bs-parent="#accordionPortalFAQ">
                                <div class="accordion-body px-4 py-3 text-secondary bg-white">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- Default Sample FAQs if none populated -->
                        <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                            <h2 class="accordion-header" id="heading-default-1">
                                <button class="accordion-button fw-bold text-navy py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-default-1" aria-expanded="true">
                                    <span class="faq-q-number me-3 text-primary">01</span>
                                    <span>How long does it take to process a transcript request?</span>
                                </button>
                            </h2>
                            <div id="collapse-default-1" class="accordion-collapse collapse show" data-bs-parent="#accordionPortalFAQ">
                                <div class="accordion-body px-4 py-3 text-secondary bg-white">
                                    Electronic transcript requests are typically processed within 3 to 5 business days following departmental and registry verification. Courier hardcopies vary based on destination location.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                            <h2 class="accordion-header" id="heading-default-2">
                                <button class="accordion-button fw-bold text-navy py-3 px-4 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-default-2">
                                    <span class="faq-q-number me-3 text-primary">02</span>
                                    <span>Can transcripts be sent directly to WES or foreign institutions?</span>
                                </button>
                            </h2>
                            <div id="collapse-default-2" class="accordion-collapse collapse" data-bs-parent="#accordionPortalFAQ">
                                <div class="accordion-body px-4 py-3 text-secondary bg-white">
                                    Yes. You can specify recipient institutional email addresses (such as WES, ECE, or university admissions) with your reference/reference number in the destination field.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                            <h2 class="accordion-header" id="heading-default-3">
                                <button class="accordion-button fw-bold text-navy py-3 px-4 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-default-3">
                                    <span class="faq-q-number me-3 text-primary">03</span>
                                    <span>How can I track the progress of my request?</span>
                                </button>
                            </h2>
                            <div id="collapse-default-3" class="accordion-collapse collapse" data-bs-parent="#accordionPortalFAQ">
                                <div class="accordion-body px-4 py-3 text-secondary bg-white">
                                    Once logged in to your Requester dashboard, click on your request to view the real-time milestone progress bar and correspondence updates from your designated handler.
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CALL TO ACTION (CTA) BANNER
     ============================================ -->
<section class="portal-cta-banner position-relative overflow-hidden py-5 text-white">
    <div class="cta-backdrop-glow"></div>
    <div class="container position-relative py-4" style="z-index: 2;">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-8 text-start mb-4 mb-lg-0">
                <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill mb-3">Ready to Apply?</span>
                <h2 class="display-6 fw-bold text-white mb-2">Experience Seamless Transcript Processing</h2>
                <p class="text-white-50 mb-0 fs-6">
                    Join thousands of Babcock graduates who enjoy fast, reliable, and verified academic record processing.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end text-start">
                <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.create') : route('requester.register') }}" class="btn btn-hero-gold btn-lg rounded-pill px-5 py-3 fw-bold shadow">
                    <span>Apply Today</span>
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CUSTOM CLASSIC PORTAL STYLES
     ============================================ -->
<style>
    /* Color Variables & Base Typography */
    :root {
        --portal-navy: #002B5C;
        --portal-navy-dark: #001A38;
        --portal-navy-light: #0A3A75;
        --portal-gold: #E1C96D;
        --portal-gold-hover: #D4AF37;
        --portal-slate: #F8FAFC;
    }

    body {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #334155;
    }

    .text-navy {
        color: var(--portal-navy) !important;
    }

    .bg-slate-light {
        background-color: #F8FAFC !important;
    }

    .section-padding {
        padding: 5rem 0;
    }

    .extra-small {
        font-size: 0.78rem;
    }

    /* Hero Styling */
    #portal-hero {
        background-color: var(--portal-navy-dark);
        min-height: 85vh;
    }

    .hero-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-size: cover;
        background-position: center;
        opacity: 0.35;
        filter: saturate(1.2);
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(0, 26, 56, 0.95) 0%, rgba(0, 43, 92, 0.88) 55%, rgba(0, 20, 45, 0.96) 100%);
    }

    .hero-ambient-glow {
        position: absolute;
        width: 600px;
        height: 600px;
        top: -150px;
        left: -150px;
        background: radial-gradient(circle, rgba(225, 201, 109, 0.15) 0%, rgba(0, 43, 92, 0) 70%);
        pointer-events: none;
    }

    .hero-badge {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        padding: 6px 16px;
        border-radius: 50px;
        backdrop-filter: blur(10px);
    }

    .badge-dot {
        width: 8px;
        height: 8px;
        background-color: var(--portal-gold);
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        box-shadow: 0 0 8px var(--portal-gold);
    }

    .badge-text {
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        color: #E2E8F0;
    }

    .hero-title {
        font-size: 3.2rem;
        line-height: 1.18;
        letter-spacing: -0.5px;
    }

    .hero-gold-text {
        color: var(--portal-gold);
        background: linear-gradient(120deg, #FFFFFF 0%, #F5E5A3 50%, var(--portal-gold) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        line-height: 1.6;
        max-width: 620px;
    }

    .btn-hero-gold {
        background: linear-gradient(135deg, #F3DE8A 0%, var(--portal-gold) 100%);
        color: #1A1305 !important;
        border: none;
        box-shadow: 0 8px 24px rgba(225, 201, 109, 0.35);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .btn-hero-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(225, 201, 109, 0.5);
        background: linear-gradient(135deg, #FFF0A8 0%, #D4AF37 100%);
        color: #000 !important;
    }

    .btn-hero-glass {
        background: rgba(255, 255, 255, 0.08);
        color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .btn-hero-glass:hover {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
    }

    .btn-navy-solid {
        background-color: var(--portal-navy);
        color: #FFFFFF !important;
        transition: all 0.3s ease;
    }

    .btn-navy-solid:hover {
        background-color: var(--portal-navy-light);
        transform: translateY(-2px);
    }

    .hero-feature-item {
        font-size: 0.9rem;
        font-weight: 500;
        color: #CBD5E1;
    }

    /* Glassmorphic Panel Right */
    .glass-panel {
        background: rgba(10, 37, 75, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    .quick-option-item {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.2s ease;
    }

    .quick-option-item:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .hero-bottom-curve {
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        width: 100%;
        line-height: 0;
        z-index: 2;
    }

    .hero-bottom-curve svg {
        width: 100%;
        height: 50px;
    }

    /* Steps Cards */
    .classic-step-card {
        border: 1px solid #E2E8F0;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }

    .classic-step-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 32px rgba(0, 43, 92, 0.08) !important;
        border-color: var(--portal-gold);
    }

    .step-number-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #EFF6FF;
        color: var(--portal-navy);
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        border: 2px solid #DBEAFE;
    }

    .classic-step-card:hover .step-number-circle {
        background: var(--portal-navy);
        color: var(--portal-gold);
        border-color: var(--portal-navy);
    }

    /* Bento Cards */
    .bento-card {
        min-height: 380px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .bento-glow {
        position: absolute;
        top: -50px;
        right: -50px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(225, 201, 109, 0.15) 0%, rgba(0, 43, 92, 0) 70%);
        pointer-events: none;
    }

    .bento-glow-gold {
        position: absolute;
        bottom: -50px;
        left: -50px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.2) 0%, rgba(0, 0, 0, 0) 70%);
        pointer-events: none;
    }

    .bento-card-image {
        min-height: 380px;
    }

    .bento-image-badge {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
    }

    /* FAQ Custom Accordion */
    .custom-faq-accordion .accordion-item {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0 !important;
    }

    .custom-faq-accordion .accordion-button {
        background-color: #FFFFFF;
        box-shadow: none !important;
        font-size: 1.05rem;
    }

    .custom-faq-accordion .accordion-button:not(.collapsed) {
        background-color: #EFF6FF !important;
        color: var(--portal-navy) !important;
        border-bottom: 1px solid #DBEAFE;
    }

    .faq-q-number {
        font-size: 0.95rem;
        font-weight: 800;
    }

    /* CTA Banner */
    .portal-cta-banner {
        background: linear-gradient(135deg, #001A38 0%, #002B5C 50%, #0A3A75 100%);
    }

    .cta-backdrop-glow {
        position: absolute;
        top: 0;
        left: 20%;
        width: 60%;
        height: 100%;
        background: radial-gradient(ellipse at center, rgba(225, 201, 109, 0.12) 0%, rgba(0, 43, 92, 0) 70%);
        pointer-events: none;
    }

    /* Mobile Responsiveness */
    @media (max-width: 991px) {
        .hero-title {
            font-size: 2.4rem;
        }
        .hero-subtitle {
            font-size: 1rem;
        }
        .section-padding {
            padding: 3.5rem 0;
        }
    }

    @media (max-width: 576px) {
        .hero-title {
            font-size: 1.95rem;
        }
        .btn-hero-gold, .btn-hero-glass {
            width: 100%;
            justify-content: center;
        }
    }
</style>

@endsection