<x-filament-widgets::widget>
    @if(auth()->user() && !auth()->user()->profile_status)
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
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
                        Your matriculation number, graduation status, and delivery address must be completed before you can submit and process official transcript requests.
                    </p>
                </div>
            </div>

            {{-- Right Side: Action Button --}}
            <div class="profile-alert-right">
                <a href="{{ url('requesters/profile') }}" class="profile-alert-btn">
                    <span>Complete Profile Now</span>
                    <svg class="profile-alert-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <style>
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
            75%, 100% {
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
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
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

        .profile-alert-btn:active {
            transform: translateY(0);
        }

        .profile-alert-arrow {
            width: 16px;
            height: 16px;
            transition: transform 0.2s ease;
        }

        .profile-alert-btn:hover .profile-alert-arrow {
            transform: translateX(3px);
        }

        @media (max-width: 768px) {
            .profile-alert-card {
                padding: 16px 18px;
            }
            .profile-alert-content {
                flex-direction: column;
                align-items: stretch;
            }
            .profile-alert-left {
                align-items: flex-start;
            }
            .profile-alert-right {
                width: 100%;
                margin-top: 4px;
            }
            .profile-alert-btn {
                width: 100%;
            }
        }
    </style>
    @endif
</x-filament-widgets::widget>
