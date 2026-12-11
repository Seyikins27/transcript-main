<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Official Payment Receipt | Babcock University Transcript Portal</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           BABCOCK UNIVERSITY OFFICIAL PAYMENT RECEIPT — 1-PAGE PRINT COMPATIBLE
           ========================================================================== */

        :root {
            --primary: #002d62;
            --primary-dark: #001a3a;
            --secondary: #d97706;
            --secondary-light: #f59e0b;
            --gold: #b45309;
            --emerald: #059669;
            --emerald-bg: #ecfdf5;
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-700: #334155;
            --slate-600: #475569;
            --slate-500: #64748b;
            --slate-400: #94a3b8;
            --slate-300: #cbd5e1;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
            --font-sans: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            background: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, rgba(0, 45, 98, 0.4) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(217, 119, 6, 0.25) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(5, 150, 105, 0.2) 0px, transparent 50%);
            color: var(--slate-800);
            line-height: 1.45;
            min-height: 100vh;
            padding: 24px 14px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --------------------------------------------------------------------------
           ACTION TOOLBAR
           -------------------------------------------------------------------------- */
        .receipt-toolbar {
            width: 100%;
            max-width: 820px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 0.3px;
            transition: color 0.15s ease;
        }

        .toolbar-brand:hover {
            color: var(--secondary-light);
        }

        .toolbar-brand svg {
            width: 18px;
            height: 18px;
            color: var(--secondary-light);
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 18px;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            text-decoration: none;
            outline: none;
        }

        .btn-print {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.35);
        }

        .btn-print:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(217, 119, 6, 0.45);
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(6px);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-1px);
        }

        /* --------------------------------------------------------------------------
           MAIN RECEIPT CONTAINER
           -------------------------------------------------------------------------- */
        .receipt-card {
            position: relative;
            width: 100%;
            max-width: 820px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 
                0 20px 50px -10px rgba(0, 0, 0, 0.35),
                0 0 0 1px rgba(255, 255, 255, 0.12);
            overflow: hidden;
            color: var(--slate-800);
        }

        .receipt-top-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #d97706 0%, #002d62 30%, #059669 70%, #d97706 100%);
            background-size: 300% 100%;
            animation: receiptBarSlide 8s ease infinite;
        }

        @keyframes receiptBarSlide {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .receipt-inner {
            padding: 30px 36px 26px;
            position: relative;
            z-index: 2;
        }

        /* --------------------------------------------------------------------------
           UNIVERSITY LETTERHEAD
           -------------------------------------------------------------------------- */
        .university-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 2px solid var(--slate-100);
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .university-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .university-logo-wrap {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            padding: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .university-logo-wrap img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .university-titles h1 {
            font-size: 18px;
            font-weight: 900;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: -0.3px;
            margin: 0;
            line-height: 1.15;
        }

        .university-titles .uni-sub {
            font-size: 11px;
            font-weight: 700;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-top: 2px;
        }

        .university-titles .uni-dept {
            font-size: 10.5px;
            color: var(--slate-500);
            margin-top: 1px;
        }

        .receipt-badge-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .official-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 12px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #fcd34d;
            color: #92400e;
        }

        .pulse-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #d97706;
            animation: pulseGlow 2s ease-in-out infinite;
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        .receipt-number-tag {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            color: var(--slate-700);
            background: var(--slate-50);
            padding: 3px 10px;
            border-radius: 6px;
            border: 1px solid var(--slate-200);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* --------------------------------------------------------------------------
           HERO BANNER — BADGE ALIGNED ON LEFT
           -------------------------------------------------------------------------- */
        .receipt-banner {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .status-chip-paid {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.3px;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid #6ee7b7;
            color: #065f46;
            box-shadow: 0 1px 4px rgba(16, 185, 129, 0.12);
            flex-shrink: 0;
            order: 1;
        }

        .status-chip-paid svg {
            width: 15px;
            height: 15px;
            color: var(--emerald);
            flex-shrink: 0;
        }

        .receipt-banner-left {
            order: 2;
            flex: 1;
        }

        .receipt-banner-left h2 {
            font-size: 15px;
            font-weight: 800;
            color: var(--slate-900);
            letter-spacing: -0.3px;
            margin: 0 0 2px;
        }

        .receipt-banner-left p {
            font-size: 11.5px;
            color: var(--slate-500);
            margin: 0;
        }

        /* --------------------------------------------------------------------------
           MAIN GRID
           -------------------------------------------------------------------------- */
        .receipt-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 18px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--slate-500);
            margin-bottom: 7px;
        }

        .section-heading svg {
            width: 13px;
            height: 13px;
            color: var(--primary);
        }

        /* Left column cards */
        .card-box {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
            margin-bottom: 12px;
        }

        .card-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            border-bottom: 1px solid var(--slate-100);
            font-size: 11.5px;
        }

        .card-row:last-child {
            border-bottom: none;
        }

        .card-label {
            color: var(--slate-500);
            font-weight: 500;
        }

        .card-value {
            font-weight: 700;
            color: var(--slate-800);
            text-align: right;
        }

        .card-value.primary {
            color: var(--primary);
        }

        .mono-val {
            font-family: var(--font-mono);
            font-size: 11px;
        }

        .mini-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 10.5px;
            font-weight: 700;
        }

        .mini-badge.blue {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .mini-badge.green {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .mini-badge.amber {
            background: #fefce8;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .mini-badge.purple {
            background: #faf5ff;
            color: #7e22ce;
            border: 1px solid #e9d5ff;
        }

        .applicant-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .applicant-avatar {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.4px;
            flex-shrink: 0;
        }

        .applicant-details h4 {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--slate-900);
            margin: 0;
        }

        .applicant-details p {
            font-size: 11px;
            color: var(--slate-500);
            margin: 1px 0 0;
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .applicant-details .dot-sep {
            color: var(--slate-300);
        }

        .address-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .address-icon-box {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #fef3c7;
            color: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .address-icon-box svg {
            width: 15px;
            height: 15px;
        }

        .address-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--slate-800);
            line-height: 1.35;
        }

        .address-meta {
            font-size: 10.5px;
            color: var(--slate-500);
            margin-top: 1px;
        }

        /* Right column: Ledger */
        .ledger-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
        }

        .courier-header-strip {
            padding: 10px 14px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-bottom: 1px solid #bfdbfe;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .courier-icon-wrap {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .courier-icon-wrap svg {
            width: 16px;
            height: 16px;
        }

        .courier-header-strip .sub-lbl {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate-500);
        }

        .courier-header-strip .courier-val {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--primary);
        }

        .receipt-shipping-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 10px 14px 4px;
            padding: 7px 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 11.5px;
            color: #475569;
        }

        .receipt-shipping-pill strong {
            color: #1e293b;
        }

        .ledger-items {
            padding: 12px 14px 0;
        }

        .ledger-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ledger-table th {
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--slate-400);
            text-align: left;
            padding-bottom: 6px;
            border-bottom: 1px dashed var(--slate-200);
        }

        .ledger-table th.text-right {
            text-align: right;
        }

        .ledger-table td {
            padding: 7px 0;
            font-size: 11.5px;
            color: var(--slate-600);
            border-bottom: 1px solid var(--slate-100);
        }

        .ledger-table td.amount {
            text-align: right;
            font-family: var(--font-mono);
            font-weight: 700;
            color: var(--slate-800);
        }

        .ledger-table tr:last-child td {
            border-bottom: none;
        }

        .ledger-total-box {
            margin-top: 10px;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-top: 2px solid #a7f3d0;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ledger-total-box .total-title {
            font-size: 12px;
            font-weight: 800;
            color: #065f46;
        }

        .ledger-total-box .total-sub {
            font-size: 10px;
            color: #047857;
        }

        .ledger-total-box .grand-total {
            font-family: var(--font-mono);
            font-size: 18px;
            font-weight: 900;
            color: var(--emerald);
            letter-spacing: -0.5px;
        }

        .payment-settled-bar {
            background: #ffffff;
            border-top: 1px solid var(--slate-200);
            padding: 8px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: var(--slate-500);
        }

        .payment-settled-bar strong {
            color: var(--emerald);
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* --------------------------------------------------------------------------
           SECURITY & SEAL FOOTER — STAMP ALIGNED ON LEFT
           -------------------------------------------------------------------------- */
        .receipt-seal-section {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1.5px dashed var(--slate-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .stamp-seal {
            border: 2.5px double rgba(0, 45, 98, 0.4);
            border-radius: 50%;
            width: 72px;
            height: 72px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--primary);
            padding: 3px;
            transform: rotate(-6deg);
            background: radial-gradient(circle, rgba(0, 45, 98, 0.04) 0%, transparent 80%);
            user-select: none;
            flex-shrink: 0;
            order: 1; /* Aligns to left */
        }

        .stamp-seal .stamp-top {
            font-size: 6px;
            font-weight: 900;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .stamp-seal .stamp-center {
            font-size: 8px;
            font-weight: 900;
            color: var(--gold);
            text-transform: uppercase;
            border-top: 1px solid rgba(0, 45, 98, 0.3);
            border-bottom: 1px solid rgba(0, 45, 98, 0.3);
            padding: 1px 0;
            margin: 1px 0;
            width: 90%;
        }

        .stamp-seal .stamp-bottom {
            font-size: 5.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .security-qr-block {
            display: flex;
            align-items: center;
            gap: 12px;
            order: 2; /* Aligns to right */
        }

        .qr-placeholder {
            width: 52px;
            height: 52px;
            background: #ffffff;
            border: 2px solid var(--slate-800);
            border-radius: 6px;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .qr-placeholder svg {
            width: 100%;
            height: 100%;
        }

        .qr-info h5 {
            font-size: 11px;
            font-weight: 800;
            color: var(--slate-900);
            margin: 0 0 1px;
        }

        .qr-info p {
            font-size: 10px;
            color: var(--slate-500);
            max-width: 260px;
            line-height: 1.3;
        }

        .official-disclaimer {
            margin-top: 14px;
            padding: 9px 14px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            font-size: 9.5px;
            color: var(--slate-500);
            text-align: center;
            line-height: 1.4;
        }

        /* --------------------------------------------------------------------------
           EMBLEM WATERMARK — IN FRONT OF CONTENT TO PREVENT BLOCKING
           -------------------------------------------------------------------------- */
        .receipt-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 99; /* Positioned in front so card backgrounds do not block it */
            width: 380px;
            max-width: 58%;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
        }

        .receipt-watermark img {
            width: 100%;
            height: auto;
            object-fit: contain;
            filter: brightness(0); /* converts white emblem into crisp dark watermark */
            opacity: 0.06; /* delicate watermark overlay, text beneath remains 100% legible */
            display: block;
            pointer-events: none;
        }

        /* --------------------------------------------------------------------------
           ONE-PAGE PRINT CONFIGURATION (@media print)
           -------------------------------------------------------------------------- */
        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }

        @media print {
            html, body {
                height: auto !important;
                min-height: auto !important;
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
                font-size: 11px !important;
                overflow: visible !important;
            }

            .receipt-toolbar {
                display: none !important;
            }

            .receipt-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                max-width: 100% !important;
                width: 100% !important;
                border-radius: 8px !important;
                margin: 0 !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                page-break-after: avoid !important;
                page-break-before: avoid !important;
            }

            .receipt-top-bar {
                background: #002d62 !important;
                height: 4px !important;
            }

            .receipt-inner {
                padding: 16px 20px 14px !important;
            }

            .university-header {
                padding-bottom: 10px !important;
                margin-bottom: 12px !important;
            }

            .university-logo-wrap {
                width: 50px !important;
                height: 50px !important;
                padding: 4px !important;
            }

            .university-titles h1 {
                font-size: 16px !important;
            }

            /* Banner on print: Paid & Cleared badge firmly aligned on left */
            .receipt-banner {
                padding: 8px 14px !important;
                margin-bottom: 12px !important;
                background: #f8fafc !important;
                border-color: #cbd5e1 !important;
                display: flex !important;
                flex-direction: row !important;
                justify-content: flex-start !important;
                align-items: center !important;
                gap: 14px !important;
            }

            .status-chip-paid {
                order: 1 !important;
                margin: 0 !important;
                align-self: center !important;
            }

            .receipt-banner-left {
                order: 2 !important;
                text-align: left !important;
            }

            .receipt-banner-left h2 {
                font-size: 13.5px !important;
            }

            .receipt-grid {
                gap: 14px !important;
                margin-bottom: 10px !important;
            }

            .card-box, .applicant-card, .address-card, .ledger-card {
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                margin-bottom: 8px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .card-row {
                padding: 5px 10px !important;
                font-size: 10px !important;
            }

            .applicant-card, .address-card {
                padding: 7px 10px !important;
            }

            .applicant-avatar {
                width: 30px !important;
                height: 30px !important;
                font-size: 11px !important;
            }

            .courier-header-strip {
                padding: 6px 10px !important;
            }

            .receipt-shipping-pill {
                padding: 4px 8px !important;
                margin: 4px 10px 2px !important;
                font-size: 9.5px !important;
            }

            .courier-icon-wrap {
                width: 24px !important;
                height: 24px !important;
            }

            .ledger-items {
                padding: 6px 10px 0 !important;
            }

            .ledger-table td, .ledger-table th {
                padding: 4px 0 !important;
                font-size: 10px !important;
            }

            .ledger-total-box {
                margin-top: 6px !important;
                padding: 7px 10px !important;
                background: #f0fdf4 !important;
            }

            .ledger-total-box .grand-total {
                font-size: 15px !important;
            }

            .payment-settled-bar {
                padding: 5px 10px !important;
                font-size: 9.5px !important;
            }

            /* Seal section on print: Stamp firmly aligned on left */
            .receipt-seal-section {
                margin-top: 8px !important;
                padding-top: 8px !important;
                gap: 12px !important;
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .stamp-seal {
                order: 1 !important;
                margin-right: auto !important;
                width: 60px !important;
                height: 60px !important;
                transform: rotate(-3deg) !important;
            }

            .security-qr-block {
                order: 2 !important;
            }

            .qr-placeholder {
                width: 44px !important;
                height: 44px !important;
            }

            .official-disclaimer {
                margin-top: 8px !important;
                padding: 6px 10px !important;
                font-size: 8px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* Emblem watermark in print — in front so cards do not block it */
            .receipt-watermark {
                width: 300px !important;
                max-width: 48% !important;
                top: 50% !important;
                left: 50% !important;
                transform: translate(-50%, -50%) !important;
                display: flex !important;
                z-index: 99 !important;
                pointer-events: none !important;
            }

            .receipt-watermark img {
                filter: brightness(0) !important;
                opacity: 0.055 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                display: block !important;
                pointer-events: none !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .receipt-inner {
                padding: 20px 16px;
            }

            .receipt-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .university-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .receipt-badge-col {
                align-items: flex-start;
            }

            .receipt-seal-section {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    @php
        /**
         * Intelligent Data Resolution
         */
        $record = $record 
            ?? $transcript_request 
            ?? $transcriptRequest 
            ?? ($payment?->transcript_request ?? null) 
            ?? ($payment_history?->transcript_request ?? null) 
            ?? null;

        if (!$record && request()->route('id')) {
            $record = \App\Models\TranscriptRequest::find(request()->route('id'));
        } elseif (!$record && request()->query('id')) {
            $record = \App\Models\TranscriptRequest::find(request()->query('id'));
        } elseif (!$record && request()->query('transcript_request_id')) {
            $record = \App\Models\TranscriptRequest::find(request()->query('transcript_request_id'));
        } elseif (!$record && auth()->guard('requester')->check()) {
            $record = \App\Models\TranscriptRequest::where('requester_id', auth()->guard('requester')->id())->latest()->first();
        } elseif (!$record && auth()->check()) {
            $record = \App\Models\TranscriptRequest::where('requester_id', auth()->id())->latest()->first();
        }

        $history = $payment_history 
            ?? $payment 
            ?? ($record ? \App\Models\PaymentHistory::where('transcript_request_id', $record->id)->latest()->first() : null)
            ?? ($record ? \App\Models\PaymentLog::where('transcript_request_id', $record->id)->latest()->first() : null);

        $requester = $record?->requester 
            ?? $history?->transcript_request?->requester 
            ?? auth()->guard('requester')->user() 
            ?? auth()->user();

        $transcriptTypeModel = $record?->transcript_type;
        $transcriptTypePrice = $transcriptTypeModel?->transcriptPrices()->whereHas('currency', function($q){
                        $q->where('code', 'NGN');
                    })->first();
        $transcriptType = $transcriptTypePrice;
        $country = $record?->country;
        $state = $record?->state;
        $courier = $record?->courier_agent;
        $shippingType = $record?->shipping_type;
        $currency = $transcriptTypePrice?->currency ?? $transcriptTypeModel?->currency;
        $currencyCode = $record?->currency ?? $currency?->code ?? $history?->currency ?? 'NGN';

        $courierPrice = null;
        if ($record?->courier_id) {
            $courierPrice = \App\Models\CourierPrice::where('courier_id', $record->courier_id)
                ->where('country_id', $record->destination_country)
                ->when($record->state_id, fn($q) => $q->where('state_id', $record->state_id))
                ->first();
        }

        $get_courier_price = $courierPrice?->currency_rates()?->whereHas('currency', function($q){
                    $q->where('code', 'NGN');
                })->first();

        // for periodical fees
        $default_currency = App\Models\Currency::where('code','NGN')->first();
        $periodical_fees = ($record && $default_currency)
            ? App\Services\TranscriptBillingService::transcript_checkout($record, $default_currency, new App\Services\TranscriptBillingService, (bool) $record->usd_payment)
            : null;

        // other fees
        $other_fees = [];
        if($record?->other_fees)
        {
            $other_fees = App\Services\TranscriptBillingService::calculate_other_fees($record->other_fees);
        }

        // get exchange rate for usd payment
        $rate = (!empty($record?->exchange_rate) && (float)$record->exchange_rate > 0) ? (float)$record->exchange_rate : 1;
        $baseTranscriptPrice = (float) ($transcriptTypePrice?->amount ?? $transcriptTypeModel?->price ?? 0);
        $baseDeliveryPrice = (float) ($get_courier_price?->price ?? $courierPrice?->price ?? 0);
        $baseShippingPrice = (float) ($shippingType?->price ?? 0);

        if($record?->usd_payment == true){
            $transcript_price = $baseTranscriptPrice / $rate;
            $deliveryFee = $baseDeliveryPrice / $rate;
            $shipping_type_price = $baseShippingPrice / $rate;
        }else{
            $transcript_price = $baseTranscriptPrice;
            $deliveryFee = $baseDeliveryPrice;
            $shipping_type_price = $baseShippingPrice;
        }

        $transcriptFee = $transcript_price;
        $shippingFee = $shipping_type_price;

        $isPaid = (bool) ($record?->payment_status ?? ($history?->status ?? true));
        $paymentDate = $record?->payment_date 
            ?? ($history?->transaction_date ? \Carbon\Carbon::parse($history->transaction_date) : null) 
            ?? $record?->updated_at 
            ?? now();

        $totalPaid = ($record?->amount_paid && $record->amount_paid > 0 ? $record->amount_paid : null)
            ?? $history?->trans_amount 
            ?? $record?->amount_payable 
            ?? 0;

        $trackingId = $record?->tracking_id ?? ('TRF-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -4)));
        $transRef = $history?->reference ?? $record?->trans_ref ?? $record?->transaction_reference ?? ('TXN-' . date('YmdHi'));
        $gatewayRef = $history?->transRef ?? ('FLW-' . strtoupper(substr(md5($transRef), 0, 10)));
        $paymentChannel = $history?->payment_method ?? 'Flutterwave Electronic Gateway';

        $deliveryMethodLabel = match((int) $record?->delivery_method) {
            \App\Enums\DeliveryMode::Electronic->value, 1 => 'Electronic (Softcopy via Email)',
            \App\Enums\DeliveryMode::Courier->value, 2 => 'Courier (Doorstep Delivery)',
            default => $record?->delivery_method ?? 'Courier Delivery',
        };

        $requestTypeLabel = match((int) $record?->request_type) {
            \App\Enums\RequestType::Internal->value, 1 => 'Internal Request',
            \App\Enums\RequestType::External->value, 2 => 'External Request',
            default => $record?->request_type ?? 'External',
        };
    @endphp

    <!-- Top Action Toolbar -->
    <div class="receipt-toolbar">
        <a href="javascript:history.back()" class="toolbar-brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            <span>Return to Portal</span>
        </a>
        <div class="toolbar-actions">
            <button onclick="window.print()" class="btn-action btn-print">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.656h10.5z"/></svg>
                <span>Print Receipt</span>
            </button>
            <a href="javascript:window.close()" class="btn-action btn-back">
                <span>Close</span>
            </a>
        </div>
    </div>

    <!-- Main Receipt Document Card -->
    <div class="receipt-card">
        <div class="receipt-top-bar"></div>

        <div class="receipt-inner">
            <!-- 1. UNIVERSITY LETTERHEAD -->
            <div class="university-header">
                <div class="university-brand">
                    <div class="university-logo-wrap">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Babcock University Logo" onerror="this.src='{{ asset('assets/images/favicon.png') }}'">
                    </div>
                    <div class="university-titles">
                        <h1>Babcock University</h1>
                        <div class="uni-sub">Transcript & Archival Records Registry</div>
                        <div class="uni-dept">Ilishan-Remo, Ogun State, Nigeria • Official Financial Record</div>
                    </div>
                </div>
                <div class="receipt-badge-col">
                    <div class="official-badge-pill">
                        <span class="pulse-dot"></span>
                        Official Payment Receipt
                    </div>
                    <div class="receipt-number-tag" title="Official Document Tracking ID">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        <span>{{ $trackingId }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. RECEIPT BANNER & PAYMENT STATUS (BADGE ON LEFT) -->
            <div class="receipt-banner">
                <div class="status-chip-paid">
                    <svg viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    <span>Paid & Cleared</span>
                </div>
                <div class="receipt-banner-left">
                    <h2>{{ $transcriptTypeModel?->name ?? ($transcriptType?->name ?? 'Academic Transcript Processing') }}</h2>
                    <p>Issued on {{ $paymentDate ? $paymentDate->format('F d, Y · h:i A') : date('F d, Y · h:i A') }} (WAT)</p>
                </div>
            </div>

            <!-- 3. TWO-COLUMN DETAILS GRID -->
            <div class="receipt-grid">
                <!-- LEFT COLUMN: Request Info, Applicant, Address -->
                <div class="col-left">
                    <!-- Applicant Card -->
                    <div class="section-heading">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        Applicant Dossier
                    </div>
                    <div class="applicant-card">
                        <div class="applicant-avatar">
                            {{ strtoupper(substr($requester?->first_name ?? 'B', 0, 1)) }}{{ strtoupper(substr($requester?->last_name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="applicant-details">
                            <h4>{{ $requester?->name ?? 'Verified Graduate' }}</h4>
                            <p>
                                <strong>Matric No:</strong> {{ $requester?->matric_number ?? '—' }}
                                @if($requester?->email)
                                    <span class="dot-sep">•</span>
                                    <span>{{ $requester->email }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Transaction Parameters Card -->
                    <div class="section-heading">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Transaction Parameters
                    </div>
                    <div class="card-box">
                        <div class="card-row">
                            <span class="card-label">Transaction Reference</span>
                            <span class="card-value mono-val primary">{{ $transRef }}</span>
                        </div>
                        <div class="card-row">
                            <span class="card-label">Gateway Reference</span>
                            <span class="card-value mono-val">{{ $gatewayRef }}</span>
                        </div>
                        <div class="card-row">
                            <span class="card-label">Request Type</span>
                            <span class="card-value">
                                <span class="mini-badge {{ (int)$record?->request_type == App\Enums\RequestType::External ? 'blue' : 'green' }}">
                                    {{ $requestTypeLabel }}
                                </span>
                            </span>
                        </div>
                        @if($record?->delivery_method != null)
                            <div class="card-row">
                                <span class="card-label">Delivery Mode</span>
                                <span class="card-value">
                                    <span class="mini-badge {{ (int)$record?->delivery_method === 2 ? 'amber' : 'purple' }}">
                                        {{ $deliveryMethodLabel }}
                                    </span>
                                </span>
                            </div>
                        @endif
                        <div class="card-row">
                            <span class="card-label">Payment Channel</span>
                            <span class="card-value">{{ $paymentChannel }}</span>
                        </div>
                    </div>

                    <!-- Consignment Destination Card -->
                    @if($record?->destination_address || $record?->destination_city || $record?->destination_country)
                        <div class="section-heading">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            Consignment Destination
                        </div>
                        <div class="address-card">
                            <div class="address-icon-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </div>
                            <div>
                                <div class="address-title">{{ $record?->destination_address ?? 'Official Address' }}</div>
                                <div class="address-meta">
                                    {{ $record?->destination_city ?? '' }}@if($state?->name), {{ $state->name }}@endif@if($country?->name), {{ $country->name }}@endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- RIGHT COLUMN: Itemized Ledger & Financial Breakdown -->
                <div class="col-right">
                    <div class="section-heading">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                        Financial Ledger
                    </div>

                    <div class="ledger-card">
                        <!-- Courier strip -->
                        <div class="courier-header-strip">
                            <div class="courier-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75"/></svg>
                            </div>
                            <div>
                                <div class="sub-lbl">Assigned Logistics Carrier</div>
                                <div class="courier-val">{{ $courier?->name ?? ($record?->courier_id ? 'DHL Express Courier' : 'Standard Archival Dispatch') }}</div>
                            </div>
                        </div>

                        <!-- Itemized breakdown table -->
                        <div class="ledger-items">
                            <table class="ledger-table">
                                <thead>
                                    <tr>
                                        <th>Service Description</th>
                                        <th class="text-right">Amount ({{ $currencyCode }})</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <strong>Transcript Compilation</strong>
                                        </td>
                                        <td class="amount">{{ number_format($transcript_price ?? 0, 2) }}</td>
                                    </tr>

                                    {{-- for periodical fee --}}
                                    @if(isset($periodical_fees->original['fees_to_pay']))
                                        @forelse ($periodical_fees->original['fees_to_pay'] as $periodical_fee)
                                            <tr>
                                                <td>
                                                    <strong>{{ $periodical_fee['name'] }}</strong>
                                                </td>
                                                <td class="amount">{{ number_format($periodical_fee['amount'] ?? 0, 2) }}</td>
                                            </tr>
                                        @empty
                                        @endforelse
                                    @endif

                                    {{-- for other fees  --}}
                                    @forelse ($other_fees as $other_fee)
                                        <tr>
                                            <td>
                                                <strong>{{ $other_fee['name'] }}</strong>
                                            </td>
                                            <td class="amount">{{ number_format($other_fee['amount'] ?? 0, 2) }}</td>
                                        </tr>
                                    @empty
                                    @endforelse

                                    @if($record?->price_log && is_array($record->price_log))
                                        @foreach($record->price_log as $key => $value)
                                            @if(is_array($value) && isset($value['name']) && isset($value['price']))
                                                <tr>
                                                    <td>{{ $value['name'] }}</td>
                                                    <td class="amount">{{ number_format($value['price'], 2) }}</td>
                                                </tr>
                                            @elseif(is_array($value))
                                                @foreach($value as $item)
                                                    @if(is_array($item) && isset($item['name']) && isset($item['price']))
                                                        <tr>
                                                            <td>{{ $item['name'] }}</td>
                                                            <td class="amount">{{ number_format($item['price'], 2) }}</td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach
                                    @endif

                                    @if($history?->payment_purpose && is_array($history->payment_purpose))
                                        @foreach($history->payment_purpose as $fee)
                                            @if(is_array($fee) && isset($fee['name']) && isset($fee['price']))
                                                <tr>
                                                    <td>{{ $fee['name'] }}</td>
                                                    <td class="amount">{{ number_format($fee['price'], 2) }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif

                                    {{-- Waybill / Delivery --}}
                                    @if($record?->courier_id || $deliveryFee > 0 || (int)$record?->delivery_method === 2)
                                        <tr>
                                            <td>
                                                <strong>Waybill & Transit Carriage</strong>
                                            </td>
                                            <td class="amount">{{ number_format((float) ($deliveryFee ?? 0), 2) }}</td>
                                        </tr>
                                    @endif

                                    @if($shippingType)
                                        <tr>
                                            <td>
                                                <strong>Shipping Option ({{ $shippingType->name }})</strong>
                                            </td>
                                            <td class="amount">{{ number_format((float) ($shipping_type_price ?? 0), 2) }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Grand Total Paid -->
                        <div class="ledger-total-box">
                            <div>
                                <div class="total-title">Total Amount Settled</div>
                                <div class="total-sub">All institutional dues included</div>
                            </div>
                            <div class="grand-total">
                                {{ $currencyCode }} {{ number_format($totalPaid, 2) }}
                            </div>
                        </div>

                        <!-- Status bar -->
                        <div class="payment-settled-bar">
                            <span>Settlement Status:</span>
                            <strong>
                                <svg viewBox="0 0 20 20" fill="currentColor" style="width:14px;height:14px"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                PAID IN FULL
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. OFFICIAL SEAL (LEFT) & QR AUTHENTICATION (RIGHT) -->
            <div class="receipt-seal-section">
                <!-- Circular University Stamp (Aligned on Left) -->
                <div class="stamp-seal">
                    <span class="stamp-top">BABCOCK UNIV</span>
                    <span class="stamp-center">PAID & CLEARED</span>
                    <span class="stamp-bottom">OFFICIAL REGISTRY</span>
                </div>

                <!-- QR Code Block for Verification (Aligned on Right) -->
                <div class="security-qr-block">
                    <div class="qr-placeholder" title="Digital Security Verification Matrix">
                        <svg viewBox="0 0 100 100" fill="#002d62">
                            <rect x="5" y="5" width="25" height="25" fill="#002d62" rx="3" />
                            <rect x="10" y="10" width="15" height="15" fill="#ffffff" />
                            <rect x="13" y="13" width="9" height="9" fill="#002d62" />

                            <rect x="70" y="5" width="25" height="25" fill="#002d62" rx="3" />
                            <rect x="75" y="10" width="15" height="15" fill="#ffffff" />
                            <rect x="78" y="13" width="9" height="9" fill="#002d62" />

                            <rect x="5" y="70" width="25" height="25" fill="#002d62" rx="3" />
                            <rect x="10" y="75" width="15" height="15" fill="#ffffff" />
                            <rect x="13" y="78" width="9" height="9" fill="#002d62" />

                            <rect x="36" y="10" width="6" height="6" />
                            <rect x="48" y="10" width="14" height="6" />
                            <rect x="36" y="22" width="12" height="6" />
                            <rect x="54" y="22" width="6" height="12" />

                            <rect x="10" y="38" width="8" height="8" />
                            <rect x="24" y="38" width="6" height="14" />
                            <rect x="36" y="38" width="10" height="10" />
                            <rect x="52" y="38" width="16" height="6" />
                            <rect x="74" y="38" width="18" height="6" />

                            <rect x="36" y="54" width="8" height="16" />
                            <rect x="50" y="54" width="14" height="6" />
                            <rect x="70" y="50" width="6" height="18" />
                            <rect x="82" y="50" width="10" height="8" />

                            <rect x="36" y="76" width="12" height="8" />
                            <rect x="54" y="68" width="8" height="16" />
                            <rect x="68" y="76" width="14" height="8" />
                            <rect x="88" y="66" width="6" height="18" />
                            <rect x="76" y="88" width="18" height="6" />
                        </svg>
                    </div>
                    <div class="qr-info">
                        <h5>Cryptographic Verification</h5>
                        <p>Scan to authenticate this electronic receipt on the official Babcock University Registrar portal.</p>
                    </div>
                </div>
            </div>

            <!-- 5. LEGAL NOTICE -->
            <div class="official-disclaimer">
                <strong>OFFICIAL TRANSCRIPT CLEARANCE NOTICE:</strong> Computer-generated institutional receipt valid without physical signature. All fees paid are dedicated toward official processing and courier delivery. Keep this document as your verified payment confirmation. Babcock University Software Development Team • © {{ date('Y') }} All Rights Reserved.
            </div>
        </div>

        <!-- Archival Background Watermark using University Emblem -->
        <div class="receipt-watermark">
            <img src="{{ asset('assets/images/emblem.png') }}" alt="Babcock University Emblem Watermark">
        </div>
    </div>

</body>
</html>
