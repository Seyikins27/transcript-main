<x-filament-widgets::widget>
    @php
        $courierAgent = auth()->guard('courier_agent')->user() ?? auth()->user();
        $courier = $courierAgent?->courier;
    @endphp

    @if ($courierAgent && !$courierAgent->profile_status)
        <div class="profile-alert-card">
            {{-- Ambient decorative background glow --}}
            <div class="profile-alert-glow"></div>

            <div class="profile-alert-content">
                {{-- Left Side: Icon and Message --}}
                <div class="profile-alert-left">
                    {{-- Icon with pulsing status indicator --}}
                    <div class="profile-alert-icon-wrapper">
                        <div class="profile-alert-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        {{-- Radar Ping Dot --}}
                        <div class="profile-alert-ping-dot"></div>
                        <div class="profile-alert-ping-pulse"></div>
                    </div>

                    {{-- Text Block --}}
                    <div class="profile-alert-text">
                        <div class="profile-alert-badge-wrap">
                            <span class="profile-alert-badge">
                                <span class="profile-alert-badge-dot"></span>
                                Action Required
                            </span>
                            <span class="profile-alert-subtag">Profile Incomplete</span>
                        </div>

                        <h3 class="profile-alert-title">
                            Complete Your Profile to Unlock Transcript Services
                        </h3>

                        <p class="profile-alert-desc">
                            Your personal information must be completed before
                            you can setup your couriers service delivery rates and monitor deliveries.
                        </p>
                    </div>
                </div>

                {{-- Right Side: Action Button --}}
                <div class="profile-alert-right">
                    <a href="{{ url(filament()->getCurrentPanel()->getPath() . '/update-profile') }}"
                        class="profile-alert-btn">
                        <span>Complete Profile Now</span>
                        <svg class="profile-alert-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- =========================================================================
             PREMIUM COURIER SERVICE SHOWCASE CARD
             ========================================================================= --}}
        <div class="courier-hero-card">
            {{-- Dual Ambient Lighting Mesh --}}
            <div class="courier-mesh-glow glow-blue"></div>
            <div class="courier-mesh-glow glow-amber"></div>

            <div class="courier-hero-container">
                {{-- Left: Brand Identity & Network Overview --}}
                <div class="courier-identity-block">
                    {{-- Logo Badge with 3D Ring Effect --}}
                    <div class="courier-logo-ring">
                        @if ($courier && !empty($courier->logo))
                            <img src="{{ portal_storage_url($courier->logo) }}"
                                alt="{{ $courier->name ?? 'Courier Service' }}" class="courier-logo-graphic" />
                        @else
                            <div class="courier-logo-default">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75A1.125 1.125 0 0013.125 2.625H4.875A1.125 1.125 0 003.75 3.75v10.5" />
                                </svg>
                            </div>
                        @endif

                        {{-- Verified Courier Seal Badge --}}
                        <div class="courier-verified-check" title="Accredited Transcript Courier">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>

                    {{-- Text Info & Capabilities --}}
                    <div class="courier-summary-info">
                        <div class="courier-tag-strip">
                            <span class="courier-live-badge">
                                <span class="courier-radar-pulse"></span>
                                Official Logistics Partner
                            </span>
                            <span class="courier-cert-tag">Courier service delivery</span>
                        </div>

                        <h2 class="courier-title-text">
                            {{ $courier->name ?? 'Verified Logistics Partner' }}
                        </h2>


                        {{-- Network Feature Pills --}}
                        {{-- <div class="courier-feature-pills">
                            <span class="feat-pill">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Priority Dispatch
                            </span>
                            <span class="feat-pill">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                24–72hr Delivery
                            </span>
                            <span class="feat-pill">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-2.48 7.442a12.06 12.06 0 01-4.27-4.27m0 0A11.952 11.952 0 014.5 12c0-6.627 5.373-12 12-12a11.952 11.952 0 016.942 2.25" /></svg>
                                Real-time Tracking
                            </span>
                        </div> --}}
                    </div>
                </div>

                {{-- Right: Status Pod & Action Stack --}}
                <div class="courier-actions-container">
                    <div class="courier-quick-links">
                        <a href="{{ url(filament()->getCurrentPanel()->getPath() . '/courier-prices') }}"
                            class="btn-sparkle-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Configure Rates</span>
                        </a>

                        <a href="{{ url(filament()->getCurrentPanel()->getPath() . '/update-profile') }}"
                            class="btn-sparkle-ghost">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.15.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.11v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Profile Settings</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @endif

    <style>
        /* Existing Alert Card Styles */
        .profile-alert-card {
            position: relative;
            background: linear-gradient(135deg, #FFFDF8 0%, #FFF9EB 45%, #FEF3C7 100%);
            border: 1.5px solid #FCD34D;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 4px 18px -2px rgba(245, 158, 11, 0.12), 0 2px 6px -1px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            font-family: inherit;
        }

        .dark .profile-alert-card {
            background: linear-gradient(135deg, #18181B 0%, #27272A 50%, #3B230B 100%);
            border-color: rgba(245, 158, 11, 0.35);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.4);
        }

        .profile-alert-glow {
            position: absolute;
            top: -40px;
            right: -40px;
            width: 170px;
            height: 170px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.22) 0%, rgba(251, 191, 36, 0) 70%);
            pointer-events: none;
            border-radius: 50%;
        }

        .profile-alert-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .profile-alert-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: 1;
            min-width: 280px;
        }

        .profile-alert-icon-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .profile-alert-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #FF9524 0%, #F59E0B 50%, #D97706 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 6px 14px rgba(245, 158, 11, 0.32);
        }

        .profile-alert-icon svg {
            width: 28px;
            height: 28px;
        }

        .profile-alert-ping-dot {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #D97706;
            border: 2px solid #FFFFFF;
            z-index: 2;
        }

        .dark .profile-alert-ping-dot {
            border-color: #18181B;
        }

        .profile-alert-ping-pulse {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #F59E0B;
            animation: profilePing 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
            z-index: 1;
        }

        @keyframes profilePing {
            0% {
                transform: scale(1);
                opacity: 0.9;
            }

            75%,
            100% {
                transform: scale(2.6);
                opacity: 0;
            }
        }

        .profile-alert-text {
            flex: 1;
        }

        .profile-alert-badge-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }

        .profile-alert-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 9999px;
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            color: #92400E;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .dark .profile-alert-badge {
            background: rgba(245, 158, 11, 0.15);
            border-color: rgba(245, 158, 11, 0.3);
            color: #FCD34D;
        }

        .profile-alert-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #D97706;
            animation: profileDotPulse 1.5s infinite ease-in-out;
        }

        @keyframes profileDotPulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.4;
                transform: scale(0.85);
            }
        }

        .profile-alert-subtag {
            font-size: 12px;
            font-weight: 600;
            color: #B45309;
        }

        .dark .profile-alert-subtag {
            color: #FBBF24;
        }

        .profile-alert-title {
            font-size: 16px;
            font-weight: 800;
            color: #1E293B;
            margin: 0 0 4px 0;
            line-height: 1.35;
        }

        .dark .profile-alert-title {
            color: #F8FAFC;
        }

        .profile-alert-desc {
            font-size: 13px;
            color: #64748B;
            margin: 0;
            line-height: 1.5;
            max-width: 640px;
        }

        .dark .profile-alert-desc {
            color: #94A3B8;
        }

        .profile-alert-right {
            flex-shrink: 0;
        }

        .profile-alert-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 12px;
            background: linear-gradient(135deg, #FF9524 0%, #F59E0B 40%, #EA580C 100%);
            color: #FFFFFF !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.28);
            transition: all 0.25s ease;
            white-space: nowrap;
            cursor: pointer;
        }

        .profile-alert-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(234, 88, 12, 0.38);
            background: linear-gradient(135deg, #F59E0B 0%, #EA580C 60%, #C2410C 100%);
            color: #FFFFFF !important;
        }

        .profile-alert-arrow {
            width: 16px;
            height: 16px;
            transition: transform 0.2s ease;
        }

        .profile-alert-btn:hover .profile-alert-arrow {
            transform: translateX(3px);
        }

        /* =========================================================================
   Showcase Card Container & Dynamic Lighting
   ========================================================================= */
        .courier-hero-card {
            position: relative;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 55%, #0F172A 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 26px 30px;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
            overflow: hidden;
            margin-bottom: 24px;
            color: #F8FAFC;
        }

        .dark .courier-hero-card {
            background: linear-gradient(135deg, #0B0F17 0%, #111827 50%, #030712 100%);
            border-color: rgba(59, 130, 246, 0.25);
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.7);
        }

        .courier-mesh-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(55px);
            pointer-events: none;
            opacity: 0.45;
        }

        .glow-blue {
            top: -60px;
            left: 20px;
            width: 220px;
            height: 180px;
            background: #3B82F6;
        }

        .glow-amber {
            bottom: -60px;
            right: 40px;
            width: 200px;
            height: 160px;
            background: #F59E0B;
        }

        .courier-hero-container {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            flex-wrap: wrap;
        }

        /* =========================================================================
   Identity Block & 3D Logo Presentation
   ========================================================================= */
        .courier-identity-block {
            display: flex;
            align-items: center;
            gap: 24px;
            flex: 1;
            min-width: 320px;
        }

        .courier-logo-ring {
            position: relative;
            width: 84px;
            height: 84px;
            border-radius: 22px;
            background: #FFFFFF;
            padding: 8px;
            box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .courier-hero-card:hover .courier-logo-ring {
            transform: translateY(-2px) scale(1.03);
        }

        .courier-logo-graphic {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 14px;
        }

        .courier-logo-default {
            width: 100%;
            height: 100%;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563EB, #1D4ED8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
        }

        .courier-logo-default svg {
            width: 36px;
            height: 36px;
        }

        .courier-verified-check {
            position: absolute;
            bottom: -4px;
            right: -4px;
            width: 24px;
            height: 24px;
            background: #10B981;
            border: 2.5px solid #0F172A;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.4);
        }

        .courier-verified-check svg {
            width: 13px;
            height: 13px;
        }

        /* =========================================================================
   Typography & Capability Badges
   ========================================================================= */
        .courier-summary-info {
            flex: 1;
        }

        .courier-tag-strip {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }

        .courier-live-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #34D399;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .courier-radar-pulse {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.35);
        }

        .courier-cert-tag {
            font-size: 12px;
            color: #94A3B8;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .courier-title-text {
            font-size: 22px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0 0 6px 0;
            line-height: 1.25;
            letter-spacing: -0.4px;
        }

        .courier-desc-text {
            font-size: 13.5px;
            color: #CBD5E1;
            margin: 0 0 14px 0;
            line-height: 1.5;
            max-width: 580px;
        }

        .courier-feature-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .feat-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #E2E8F0;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 600;
            backdrop-filter: blur(8px);
        }

        .feat-pill svg {
            width: 14px;
            height: 14px;
            color: #60A5FA;
        }

        /* =========================================================================
   Buttons & Quick Action Area
   ========================================================================= */
        .courier-actions-container {
            flex-shrink: 0;
        }

        .courier-quick-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 175px;
        }

        .btn-sparkle-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.35);
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .btn-sparkle-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.45);
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
        }

        .btn-sparkle-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #E2E8F0 !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.2s ease;
            white-space: nowrap;
            backdrop-filter: blur(8px);
        }

        .btn-sparkle-ghost:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            color: #FFFFFF !important;
            transform: translateY(-1px);
        }

        .btn-sparkle-primary svg,
        .btn-sparkle-ghost svg {
            width: 17px;
            height: 17px;
        }

        /* =========================================================================
   Responsive Adaptations
   ========================================================================= */
        @media (max-width: 860px) {
            .courier-hero-card {
                padding: 22px 24px;
            }

            .courier-hero-container {
                flex-direction: column;
                align-items: stretch;
            }

            .courier-identity-block {
                align-items: flex-start;
            }

            .courier-actions-container,
            .courier-quick-links {
                width: 100%;
            }

            .courier-quick-links {
                flex-direction: row;
            }

            .btn-sparkle-primary,
            .btn-sparkle-ghost {
                flex: 1;
            }
        }

        @media (max-width: 520px) {
            .courier-quick-links {
                flex-direction: column;
            }
        }
    </style>
</x-filament-widgets::widget>
