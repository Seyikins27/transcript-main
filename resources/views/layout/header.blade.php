<header id="header" class="header-size-custom">
    <div id="header-wrap" class="bg-white border-bottom shadow-sm">
        <div class="container">
            <div class="header-row d-flex align-items-center justify-content-between position-relative">
                <!-- Logo Branding -->
                <div id="logo" class="py-1 d-flex align-items-center">
                    <a href="{{ url('/') }}" class="d-inline-flex align-items-center text-decoration-none">
                        <img class="portal-logo" 
                             src="{{ asset('assets/images/logo.png') }}" 
                             alt="Babcock University Logo" 
                             width="150" 
                             height="44">
                        <span class="portal-brand-divider d-none d-md-inline-block mx-3"></span>
                        <span class="portal-brand-tag d-none d-md-inline-block">
                            <span class="portal-brand-title">Transcript Portal</span>
                            <span class="portal-brand-sub">Academic Records & Verification</span>
                        </span>
                    </a>
                </div>

                <!-- Mobile Hamburger Button Trigger -->
                <button id="portal-mobile-menu-trigger" 
                        class="mobile-menu-btn d-lg-none" 
                        type="button" 
                        aria-label="Toggle navigation" 
                        aria-expanded="false"
                        onclick="togglePortalMobileMenu(event)">
                    <i class="bi bi-list menu-open-icon fs-2"></i>
                    <i class="bi bi-x-lg menu-close-icon fs-4 d-none"></i>
                </button>

                <!-- Navigation Menu -->
                <nav id="primary-menu" class="primary-menu">
                    <ul class="menu-container d-flex align-items-center mb-0 gap-1 gap-lg-2">
                        <li class="menu-item">
                            <a class="menu-link portal-nav-link {{ request()->routeIs('index') ? 'text-primary fw-bold' : '' }}" href="{{ route('index') }}">
                                <div><i class="bi bi-house me-1"></i> Home</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a class="menu-link portal-nav-link {{ request()->routeIs('news.*') ? 'text-primary fw-bold' : '' }}" href="{{ route('news.index') }}">
                                <div><i class="bi bi-newspaper me-1"></i> News</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a class="menu-link portal-nav-link {{ request()->routeIs('track') ? 'text-primary fw-bold' : '' }}" href="{{ route('track') }}">
                                <div><i class="bi bi-radar me-1"></i> Track</div>
                            </a>
                        </li>

                        @if(!auth()->guard('requester')->check())
                            <li class="menu-item">
                                <a class="menu-link portal-nav-link {{ request()->routeIs('requester.login') ? 'text-primary fw-bold' : '' }}" href="{{ route('requester.login') }}">
                                    <div><i class="bi bi-person me-1"></i> Sign In</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a class="menu-link portal-nav-link {{ request()->routeIs('requester.register') ? 'text-primary fw-bold' : '' }}" href="{{ route('requester.register') }}">
                                    <div><i class="bi bi-person-plus me-1"></i> Register</div>
                                </a>
                            </li>
                            <li class="menu-item ms-lg-2">
                                <a href="{{ route('requester.register') }}" class="btn btn-portal-apply rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center">
                                    <span>Apply Now</span>
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </li>
                        @else
                            <li class="menu-item">
                                <a class="menu-link portal-nav-link {{ request()->routeIs('portal.dashboard') ? 'text-primary fw-bold' : '' }}" href="{{ route('portal.dashboard') }}">
                                    <div><i class="bi bi-speedometer2 me-1"></i> Portal</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a class="menu-link portal-nav-link {{ request()->routeIs('portal.messages.*') ? 'text-primary fw-bold' : '' }}" href="{{ route('portal.messages.index') }}">
                                    <div><i class="bi bi-chat-dots me-1"></i> Messages</div>
                                </a>
                            </li>
                            <li class="menu-item ms-lg-2">
                                <a href="{{ route('portal.requests.create') }}" class="btn btn-portal-apply rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center">
                                    <span>New Request</span>
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="header-wrap-clone"></div>
</header>

<style>
    /* Precise Header & Clone Height to prevent overlap or white gaps */
    #header {
        position: relative !important;
        background-color: transparent !important;
        border-bottom: none !important;
        height: 68px !important;
        min-height: 68px !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    #header-wrap {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 68px !important;
        min-height: 68px !important;
        background-color: #FFFFFF !important;
        border-bottom: 1px solid rgba(0, 43, 92, 0.08) !important;
        box-shadow: 0 2px 12px rgba(0, 43, 92, 0.04) !important;
        z-index: 999 !important;
        margin: 0 !important;
        padding: 0 !important;
        transition: all 0.2s ease-in-out;
    }

    .header-row {
        height: 68px !important;
        min-height: 68px !important;
        max-height: 68px !important;
    }

    .header-wrap-clone {
        display: block !important;
        height: 68px !important;
        min-height: 68px !important;
        max-height: 68px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
    }

    /* Razor Sharp Logo */
    .portal-logo {
        height: 44px !important;
        width: auto !important;
        max-width: 160px;
        object-fit: contain;
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
        filter: contrast(1.06) brightness(0.98);
        transform: translateZ(0);
        backface-visibility: hidden;
        transition: transform 0.2s ease;
    }

    .portal-logo:hover {
        transform: scale(1.02);
    }

    .portal-brand-divider {
        width: 1px;
        height: 28px;
        background-color: #E2E8F0;
    }

    .portal-brand-tag {
        display: flex;
        flex-direction: column;
        line-height: 1.15;
    }

    .portal-brand-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #002B5C;
        letter-spacing: -0.2px;
    }

    .portal-brand-sub {
        font-size: 0.68rem;
        font-weight: 600;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Menu Link Styling on Desktop */
    .portal-nav-link {
        color: #334155 !important;
        font-size: 0.9rem !important;
        font-weight: 600 !important;
        padding: 8px 14px !important;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .portal-nav-link:hover {
        color: #002B5C !important;
        background-color: #F1F5F9;
    }

    /* Header Apply Button */
    .btn-portal-apply {
        background: linear-gradient(135deg, #F3DE8A 0%, #E1C96D 100%) !important;
        color: #1A1305 !important;
        font-size: 0.85rem !important;
        letter-spacing: 0.2px;
        border: none !important;
        box-shadow: 0 4px 12px rgba(225, 201, 109, 0.35);
        transition: all 0.25s ease;
    }

    .btn-portal-apply:hover {
        background: linear-gradient(135deg, #FFF0A8 0%, #D4AF37 100%) !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(225, 201, 109, 0.45);
        color: #000000 !important;
    }

    /* Mobile Hamburger Button & Menu Styling */
    @media (max-width: 991.98px) {
        #header {
            height: 62px !important;
            min-height: 62px !important;
        }

        #header-wrap {
            height: 62px !important;
            min-height: 62px !important;
        }

        .header-row {
            height: 62px !important;
            min-height: 62px !important;
            max-height: 62px !important;
        }

        .header-wrap-clone {
            height: 62px !important;
            min-height: 62px !important;
            max-height: 62px !important;
        }

        .portal-logo {
            height: 38px !important;
        }

        .mobile-menu-btn {
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: #F1F5F9;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            color: #002B5C;
            cursor: pointer;
            padding: 0;
            transition: all 0.2s ease;
            z-index: 1002;
        }

        .mobile-menu-btn:hover,
        .mobile-menu-btn:focus {
            background: #E2E8F0;
            color: #001A38;
            outline: none;
        }

        .primary-menu {
            display: none !important;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            width: 100%;
            background-color: #FFFFFF !important;
            border-bottom: 2px solid #E2E8F0;
            box-shadow: 0 16px 30px rgba(0, 43, 92, 0.12);
            padding: 1rem 1.25rem;
            z-index: 1000;
        }

        .primary-menu.menu-is-open {
            display: block !important;
            animation: slideDownMobileNav 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .primary-menu .menu-container {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.5rem !important;
            padding: 0;
        }

        .primary-menu .menu-item {
            width: 100%;
            margin: 0 !important;
        }

        .primary-menu .portal-nav-link {
            display: block !important;
            padding: 12px 16px !important;
            font-size: 0.95rem !important;
            border-radius: 8px;
            background-color: #F8FAFC;
        }

        .primary-menu .portal-nav-link:hover {
            background-color: #EFF6FF;
        }

        .btn-portal-apply {
            margin-top: 8px;
            width: 100%;
            justify-content: center;
            padding: 12px 16px !important;
            font-size: 0.95rem !important;
        }
    }

    @keyframes slideDownMobileNav {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    function togglePortalMobileMenu(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        var menu = document.getElementById('primary-menu');
        var trigger = document.getElementById('portal-mobile-menu-trigger');
        if (!menu || !trigger) return;

        var isCurrentlyOpen = menu.classList.contains('menu-is-open');
        var openIcon = trigger.querySelector('.menu-open-icon');
        var closeIcon = trigger.querySelector('.menu-close-icon');

        if (isCurrentlyOpen) {
            menu.classList.remove('menu-is-open');
            trigger.setAttribute('aria-expanded', 'false');
            if (openIcon) openIcon.classList.remove('d-none');
            if (closeIcon) closeIcon.classList.add('d-none');
        } else {
            menu.classList.add('menu-is-open');
            trigger.setAttribute('aria-expanded', 'true');
            if (openIcon) openIcon.classList.add('d-none');
            if (closeIcon) closeIcon.classList.remove('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Close menu when clicking outside
        document.addEventListener('click', function (e) {
            var menu = document.getElementById('primary-menu');
            var trigger = document.getElementById('portal-mobile-menu-trigger');
            if (menu && trigger && menu.classList.contains('menu-is-open')) {
                if (!menu.contains(e.target) && !trigger.contains(e.target)) {
                    menu.classList.remove('menu-is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                    var openIcon = trigger.querySelector('.menu-open-icon');
                    var closeIcon = trigger.querySelector('.menu-close-icon');
                    if (openIcon) openIcon.classList.remove('d-none');
                    if (closeIcon) closeIcon.classList.add('d-none');
                }
            }
        });
    });
</script>
