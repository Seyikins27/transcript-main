<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    @php
        $record = $getRecord();
        $requester = $record?->requester;
        $transcriptType = $record?->transcript_type->transcriptPrices()->whereHas('currency', function($q){
                        $q->where('code', 'NGN');
                    })->first();
        $country = $record?->country;
        $state = $record?->state;
        $courier = $record?->courier_agent;
        $shippingType = $record?->shipping_type;
        $currency = $transcriptType?->currency;
        $currencyCode = $record?->currency ?? 'NGN';
        $courierPrice = \App\Models\CourierPrice::where('courier_id', $record->courier_id)
                                ->where('country_id', $record->destination_country)
                                ->when($record->state_id, fn($q) => $q->where('state_id', $record->state_id))
                                ->first();

        $get_courier_price = $courierPrice?->currency_rates()?->whereHas('currency', function($q){
                    $q->where('code', 'NGN');
                })->first();
        // for periodical fees
        $default_currency = App\Models\Currency::where('code','NGN')->first();
        $periodical_fees = App\Services\TranscriptBillingService::transcript_checkout($record,$default_currency,new App\Services\TranscriptBillingService,$record->usd_payment);
        // other fees
        $other_fees = [];
        if($record->other_fees)
        {
            $other_fees = App\Services\TranscriptBillingService::calculate_other_fees($record->other_fees);
        }
        // get exchange rate for usd payment
        if($record->usd_payment == true){
            $transcript_price = $transcriptType->amount / $record->exchange_rate;
            $deliveryFee = $get_courier_price->price / $record->exchange_rate;
            $shipping_type_price = $shippingType?->price / $record->exchange_rate;
        }else{
            $transcript_price = $transcriptType?->amount;
            $deliveryFee = $get_courier_price?->price;
            $shipping_type_price = $shippingType?->price;
        }

        // Resolve delivery method label
        $deliveryMethodLabel = match((int) $record?->delivery_method) {
            1 => 'Electronic (Softcopy)',
            2 => 'Courier (Doorstep Delivery)',
            default => $record?->delivery_method ?? '',
        };

        // Resolve request type label
        $requestTypeLabel = match((int) $record?->request_type) {
            1 => 'Internal',
            2 => 'External',
            default => $record?->request_type ?? '—',
        };

        // Payment status
        $isPaid = (bool) $record?->payment_status;
    @endphp

    <div class="trs-container">
        {{-- Animated gradient top bar --}}
        <div class="trs-top-bar"></div>

        {{-- ========== HEADER ========== --}}
        <div class="trs-header">
            <div class="trs-header-left">
                <div class="trs-badge">
                    <span class="trs-badge-dot"></span>
                    Transcript Request Summary
                </div>
                <h2 class="trs-main-title">{{ $transcriptType?->name ?? 'Official Transcript Request' }}</h2>
                <p class="trs-subtitle">
                    Review all request details, delivery route, and verified fee charges for your official transcript request.
                </p>
            </div>
            <div class="trs-header-right">
                <div class="trs-status-chip {{ $isPaid ? 'trs-status-paid' : 'trs-status-pending' }}">
                    <span class="trs-status-icon">
                        @if($isPaid)
                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        @else
                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                        @endif
                    </span>
                    {{ $isPaid ? 'Payment Verified' : 'Awaiting Payment' }}
                </div>
                @if($record?->tracking_id)
                    <div class="trs-tracking-id">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        <span>{{ $record->tracking_id }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- ========== MAIN GRID ========== --}}
        <div class="trs-grid">
            {{-- ---- LEFT: Request Details ---- --}}
            <div class="trs-col">
                <div class="trs-section-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Request Details
                </div>

                <div class="trs-detail-card">
                    <div class="trs-detail-row">
                        <div class="trs-detail-label">Transcript Type</div>
                        <div class="trs-detail-value trs-highlight">{{ $record?->transcript_type->name ?? '—' }}</div>
                    </div>
                    <div class="trs-detail-row">
                        <div class="trs-detail-label">Request Type</div>
                        <div class="trs-detail-value">
                            <span class="trs-inline-badge {{ $record?->request_type == App\Enums\RequestType::External->value ? 'trs-badge-external' : 'trs-badge-internal' }}">
                                {{ $requestTypeLabel }}
                            </span>
                        </div>
                    </div>
                    @if($record?->delivery_method != null)
                        <div class="trs-detail-row">
                            <div class="trs-detail-label">Delivery Mode</div>
                            <div class="trs-detail-value">
                                <span class="trs-inline-badge {{ $record?->delivery_method == App\Enums\DeliveryMode::Courier->value ? 'trs-badge-courier' : 'trs-badge-electronic' }}">
                                    @if($record?->delivery_method == App\Enums\DeliveryMode::Courier->value)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                    @endif
                                    {{ $deliveryMethodLabel }}
                                </span>
                            </div>
                        </div>
                    @endif
                    @if($record?->destination_email)
                    <div class="trs-detail-row">
                        <div class="trs-detail-label">Destination Email</div>
                        <div class="trs-detail-value">{{ $record->destination_email }}</div>
                    </div>
                    @endif
                    @if($record?->created_at)
                    <div class="trs-detail-row trs-detail-row-last">
                        <div class="trs-detail-label">Request Date</div>
                        <div class="trs-detail-value">{{ $record->created_at->format('M d, Y · h:i A') }}</div>
                    </div>
                    @endif
                </div>

                {{-- Delivery Address Card --}}
                @if($record?->destination_address || $record?->destination_city)
                <div class="trs-section-label" style="margin-top: 16px">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    Delivery Destination
                </div>

                <div class="trs-address-card">
                    <div class="trs-address-icon-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    </div>
                    <div class="trs-address-content">
                        <div class="trs-address-line">{{ $record?->destination_address ?? 'Address not provided' }}</div>
                        <div class="trs-address-sub">
                            {{ $record?->destination_city ?? '' }}@if($state?->name), {{ $state->name }}@endif@if($country?->name), {{ $country->name }}@endif
                        </div>
                    </div>
                </div>
                @endif

                {{-- Requester Info --}}
                @if($requester)
                <div class="trs-section-label" style="margin-top: 16px">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    Applicant Information
                </div>
                <div class="trs-requester-card">
                    <div class="trs-requester-avatar">
                        {{ strtoupper(substr($requester->first_name ?? 'U', 0, 1)) }}{{ strtoupper(substr($requester->last_name ?? 'N', 0, 1)) }}
                    </div>
                    <div class="trs-requester-info">
                        <div class="trs-requester-name">{{ $requester->name }}</div>
                        <div class="trs-requester-meta">
                            <span>{{ $requester->matric_number ?? '—' }}</span>
                            @if($requester->email)<span class="trs-meta-sep">·</span><span>{{ $requester->email }}</span>@endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- ---- RIGHT: Fee Summary ---- --}}
            <div class="trs-col">
                <div class="trs-section-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                   @if($record->request_type == App\Enums\RequestType::External->value && $record->delivery_method == App\Enums\DeliveryMode::Courier->value) Consignment & @endif Fee Summary 
                </div>

                <div class="trs-fee-card">
                    {{-- Courier Info Banner --}}
                    @if($record->request_type == App\Enums\RequestType::External->value && $record->delivery_method == App\Enums\DeliveryMode::Courier->value)

                        <div class="trs-courier-banner">
                            <div class="trs-courier-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75"/></svg>
                            </div>
                            <div>
                                <div class="trs-courier-label">Assigned Courier Service</div>
                                <div class="trs-courier-name">{{ $courier?->name ?? ($record?->courier_agent?->name ?? 'Standard Dispatch') }}</div>
                            </div>
                        </div>

                        @if($shippingType)
                        <div class="trs-shipping-pill">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            <span>Shipping: <strong>{{ $shippingType->name }}</strong></span>
                        </div>
                        @endif

                    @endif

                    {{-- Price Breakdown --}}
                    <div class="trs-price-section">
                        <div class="trs-price-label">Price Breakdown</div>

                        <div class="trs-price-row">
                            <span>Transcript Compilation</span>
                            <span class="trs-price-amount">{{ $currencyCode }} 
                               {{ number_format($transcript_price ?? 0, 2) }}
                            </span>
                        </div>

                        {{-- for periodical fee --}}
                        @forelse (json_decode($record?->fees_paid) ?? [] as $periodical_fee)
                            <div class="trs-price-row">
                                <span>{{ $periodical_fee['name'] }}</span>
                                <span class="trs-price-amount">{{ $currencyCode }} 
                                {{ number_format($periodical_fee['amount'] ?? 0, 2) }}
                                </span>
                            </div>
                        @empty
                        @endforelse

                        {{-- for other fees  --}}
                        @forelse ($other_fees as $other_fee)
                            <div class="trs-price-row">
                                <span>{{ $other_fee['name'] }}</span>
                                <span class="trs-price-amount">{{ $currencyCode }} 
                                {{ number_format($other_fee['amount'] ?? 0, 2) }}
                                </span>
                            </div>
                        @empty
                        @endforelse

                        @if($record?->price_log && is_array($record->price_log))
                            @foreach($record->price_log as $key => $value)
                                @if(is_array($value))
                                    @foreach($value as $item)
                                        @if(is_array($item) && isset($item['name']) && isset($item['price']))
                                            <div class="trs-price-row">
                                                <span>{{ $item['name'] }}</span>
                                                <span class="trs-price-amount">{{ $currencyCode }} {{ number_format($item['price'], 2) }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                        @endif

                        {{-- Waybill / Delivery --}}
                        @if($record?->courier_id)

                        <div class="trs-price-row">
                            <span>Waybill & Transit</span>
                            <span class="trs-price-amount">{{ $currencyCode }} {{ number_format((float) ($deliveryFee ?? 0), 2) }}</span>
                        </div>
                        @endif

                        @if($shippingType)
                        <div class="trs-price-row">
                            <span>Shipping ({{ $shippingType->name }})</span>
                            <span class="trs-price-amount">{{ $currencyCode }} {{ number_format($shipping_type_price ?? 0, 2) }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Total --}}
                    <div class="trs-total-section">
                        <div>
                            <div class="trs-total-label">Total Payable</div>
                            <div class="trs-total-sub">All verified charges included</div>
                        </div>
                        {{-- {{ dd($record) }} --}}
                        <div class="trs-total-amount">{{ $currencyCode }} {{ number_format($record?->amount_payable ?? 0, 2) }}</div>
                    </div>

                    {{-- Payment confirmation --}}
                    @if($isPaid)
                    <div class="trs-paid-banner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
                        <div>
                            <strong>Payment Confirmed</strong>
                            @if($record?->payment_date)
                                <span>{{ $record->payment_date->format('M d, Y · h:i A') }}</span>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if($record?->amount_paid && $record->amount_paid > 0)
                    <div class="trs-amount-paid-row">
                        <span>Amount Paid</span>
                        <span class="trs-amount-paid-value">{{ $currencyCode }} {{ number_format($record->amount_paid, 2) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Decorative watermark --}}
        <div class="trs-watermark">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5" opacity="0.06"><path d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>
        </div>
    </div>

    <style>
        /* =========================================
           TRANSCRIPT REQUEST SUMMARY — PREMIUM
           ========================================= */

        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        .trs-container {
            position: relative;
            width: 100%;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 32px;
            box-shadow:
                0 1px 3px rgba(0, 0, 0, 0.04),
                0 8px 24px -4px rgba(0, 0, 0, 0.06),
                0 20px 48px -8px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }

        .dark .trs-container {
            color: #e2e8f0;
            background: linear-gradient(145deg, #0f172a 0%, #131c2e 50%, #111827 100%);
            border-color: #1e293b;
            box-shadow:
                0 1px 3px rgba(0, 0, 0, 0.2),
                0 8px 24px -4px rgba(0, 0, 0, 0.4),
                0 20px 48px -8px rgba(0, 0, 0, 0.2);
        }

        /* Animated gradient top bar */
        .trs-top-bar {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #3b82f6, #8b5cf6, #10b981, #f59e0b);
            background-size: 300% 100%;
            animation: trs-gradient-slide 6s ease infinite;
        }

        @keyframes trs-gradient-slide {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ---- Header ---- */
        .trs-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .trs-header-left { flex: 1; min-width: 200px; }
        .trs-header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .trs-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #fde68a;
            color: #92400e;
            margin-bottom: 10px;
        }
        .dark .trs-badge {
            background: linear-gradient(135deg, rgba(245,158,11,0.15) 0%, rgba(245,158,11,0.1) 100%);
            border-color: rgba(245,158,11,0.3);
            color: #fcd34d;
        }

        .trs-badge-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #d97706;
            animation: trs-pulse 2s ease-in-out infinite;
        }
        .dark .trs-badge-dot { background: #f59e0b; }

        @keyframes trs-pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        .trs-main-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px 0;
            letter-spacing: -0.5px;
            line-height: 1.3;
        }
        .dark .trs-main-title { color: #f8fafc; }

        .trs-subtitle {
            font-size: 13px;
            color: #64748b;
            margin: 0;
            line-height: 1.6;
            max-width: 500px;
        }
        .dark .trs-subtitle { color: #94a3b8; }

        /* Status chip */
        .trs-status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .trs-status-icon svg { width: 15px; height: 15px; }

        .trs-status-paid {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #6ee7b7;
            color: #065f46;
        }
        .dark .trs-status-paid {
            background: linear-gradient(135deg, rgba(16,185,129,0.15) 0%, rgba(16,185,129,0.1) 100%);
            border-color: rgba(16,185,129,0.4);
            color: #6ee7b7;
        }

        .trs-status-pending {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #fcd34d;
            color: #92400e;
        }
        .dark .trs-status-pending {
            background: linear-gradient(135deg, rgba(245,158,11,0.15) 0%, rgba(245,158,11,0.1) 100%);
            border-color: rgba(245,158,11,0.3);
            color: #fcd34d;
        }

        .trs-tracking-id {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            padding: 4px 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .trs-tracking-id svg { width: 14px; height: 14px; }
        .dark .trs-tracking-id {
            color: #94a3b8;
            background: rgba(30,41,59,0.6);
            border-color: #334155;
        }

        /* ---- Grid ---- */
        .trs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .trs-col {
            display: flex;
            flex-direction: column;
        }

        .trs-section-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #64748b;
            margin-bottom: 8px;
        }
        .trs-section-label svg { width: 15px; height: 15px; opacity: 0.7; }
        .dark .trs-section-label { color: #94a3b8; }

        /* Detail Card */
        .trs-detail-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .dark .trs-detail-card {
            background: rgba(30,41,59,0.5);
            border-color: #334155;
            box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        }

        .trs-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s ease;
        }
        .trs-detail-row:hover { background: #f8fafc; }
        .dark .trs-detail-row { border-bottom-color: rgba(51,65,85,0.5); }
        .dark .trs-detail-row:hover { background: rgba(30,41,59,0.4); }

        .trs-detail-row-last { border-bottom: none; }

        .trs-detail-label {
            font-size: 12.5px;
            color: #64748b;
            font-weight: 500;
        }
        .dark .trs-detail-label { color: #94a3b8; }

        .trs-detail-value {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            text-align: right;
        }
        .dark .trs-detail-value { color: #e2e8f0; }
        .trs-highlight { color: #3b82f6 !important; font-weight: 700; }
        .dark .trs-highlight { color: #60a5fa !important; }

        /* Inline badges */
        .trs-inline-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        .trs-badge-external {
            background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe;
        }
        .dark .trs-badge-external {
            background: rgba(37,99,235,0.12); color: #60a5fa; border-color: rgba(37,99,235,0.3);
        }
        .trs-badge-internal {
            background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;
        }
        .dark .trs-badge-internal {
            background: rgba(22,163,74,0.12); color: #4ade80; border-color: rgba(22,163,74,0.3);
        }
        .trs-badge-courier {
            background: #fefce8; color: #ca8a04; border: 1px solid #fde68a;
        }
        .dark .trs-badge-courier {
            background: rgba(202,138,4,0.12); color: #facc15; border-color: rgba(202,138,4,0.3);
        }
        .trs-badge-electronic {
            background: #faf5ff; color: #7c3aed; border: 1px solid #ddd6fe;
        }
        .dark .trs-badge-electronic {
            background: rgba(124,58,237,0.12); color: #a78bfa; border-color: rgba(124,58,237,0.3);
        }

        /* Address Card */
        .trs-address-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .dark .trs-address-card {
            background: rgba(30,41,59,0.5);
            border-color: #334155;
        }

        .trs-address-icon-wrap {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .trs-address-icon-wrap svg { width: 20px; height: 20px; }
        .dark .trs-address-icon-wrap {
            background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(245,158,11,0.1));
            color: #f59e0b;
        }

        .trs-address-line {
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.4;
        }
        .dark .trs-address-line { color: #f1f5f9; }

        .trs-address-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .dark .trs-address-sub { color: #94a3b8; }

        /* Requester Card */
        .trs-requester-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .dark .trs-requester-card {
            background: rgba(30,41,59,0.5);
            border-color: #334155;
        }

        .trs-requester-avatar {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 800;
            flex-shrink: 0;
            letter-spacing: 0.5px;
        }

        .trs-requester-name {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }
        .dark .trs-requester-name { color: #f1f5f9; }

        .trs-requester-meta {
            font-size: 12px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
            margin-top: 2px;
        }
        .dark .trs-requester-meta { color: #94a3b8; }
        .trs-meta-sep { color: #cbd5e1; }
        .dark .trs-meta-sep { color: #475569; }

        /* ---- Fee Card ---- */
        .trs-fee-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
        }
        .dark .trs-fee-card {
            background: rgba(30,41,59,0.5);
            border-color: #334155;
            box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        }

        .trs-courier-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-bottom: 1px solid #bfdbfe;
        }
        .dark .trs-courier-banner {
            background: linear-gradient(135deg, rgba(37,99,235,0.08) 0%, rgba(37,99,235,0.04) 100%);
            border-bottom-color: rgba(59,130,246,0.2);
        }

        .trs-courier-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            flex-shrink: 0;
        }
        .trs-courier-icon svg { width: 20px; height: 20px; }
        .dark .trs-courier-icon {
            background: rgba(30,41,59,0.8);
            border-color: rgba(59,130,246,0.3);
            color: #60a5fa;
        }

        .trs-courier-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .dark .trs-courier-label { color: #94a3b8; }

        .trs-courier-name {
            font-size: 15px;
            font-weight: 800;
            color: #1e40af;
            margin-top: 1px;
        }
        .dark .trs-courier-name { color: #60a5fa; }

        .trs-shipping-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 18px;
            padding: 10px 14px;
            background: #f1f5f9;
            border-radius: 8px;
            font-size: 12.5px;
            color: #475569;
            margin-top: 14px;
        }
        .dark .trs-shipping-pill {
            background: rgba(30,41,59,0.6);
            color: #cbd5e1;
        }
        .trs-shipping-pill strong { color: #1e293b; }
        .dark .trs-shipping-pill strong { color: #f1f5f9; }

        /* Price Breakdown */
        .trs-price-section {
            padding: 16px 18px 0;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .trs-price-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #e2e8f0;
        }
        .dark .trs-price-label { border-bottom-color: #334155; }

        .trs-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            font-size: 13px;
            color: #475569;
            border-bottom: 1px solid #f8fafc;
        }
        .trs-price-row:last-child { border-bottom: none; }
        .dark .trs-price-row { color: #cbd5e1; border-bottom-color: rgba(51,65,85,0.3); }

        .trs-price-amount {
            font-weight: 700;
            color: #1e293b;
            font-variant-numeric: tabular-nums;
        }
        .dark .trs-price-amount { color: #f8fafc; }

        /* Total section */
        .trs-total-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 18px;
            margin: 12px 0 0;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border-top: 2px solid #86efac;
        }
        .dark .trs-total-section {
            background: linear-gradient(135deg, rgba(16,185,129,0.08) 0%, rgba(16,185,129,0.04) 100%);
            border-top-color: rgba(16,185,129,0.3);
        }

        .trs-total-label {
            font-size: 14px;
            font-weight: 800;
            color: #065f46;
        }
        .dark .trs-total-label { color: #a7f3d0; }

        .trs-total-sub {
            font-size: 11px;
            color: #6b7280;
            margin-top: 1px;
        }
        .dark .trs-total-sub { color: #94a3b8; }

        .trs-total-amount {
            font-size: 22px;
            font-weight: 900;
            color: #059669;
            letter-spacing: -0.5px;
            font-variant-numeric: tabular-nums;
        }
        .dark .trs-total-amount { color: #34d399; }

        /* Paid banner */
        .trs-paid-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border-top: 1px solid #bbf7d0;
            color: #065f46;
        }
        .dark .trs-paid-banner {
            background: linear-gradient(135deg, rgba(16,185,129,0.08) 0%, rgba(16,185,129,0.04) 100%);
            border-top-color: rgba(16,185,129,0.2);
            color: #6ee7b7;
        }
        .trs-paid-banner svg { width: 22px; height: 22px; flex-shrink: 0; color: #10b981; }
        .dark .trs-paid-banner svg { color: #34d399; }
        .trs-paid-banner strong { font-size: 13px; font-weight: 700; display: block; }
        .trs-paid-banner span { font-size: 11.5px; color: #6b7280; display: block; margin-top: 1px; }
        .dark .trs-paid-banner span { color: #94a3b8; }

        .trs-amount-paid-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 18px;
            font-size: 13px;
            color: #64748b;
            border-top: 1px solid #f1f5f9;
        }
        .dark .trs-amount-paid-row { color: #94a3b8; border-top-color: #334155; }
        .trs-amount-paid-value {
            font-weight: 700;
            color: #059669;
        }
        .dark .trs-amount-paid-value { color: #34d399; }

        /* Watermark */
        .trs-watermark {
            position: absolute;
            bottom: -20px;
            right: -20px;
            pointer-events: none;
        }
        .trs-watermark svg { width: 180px; height: 180px; }

        /* ---- Responsive ---- */
        @media (max-width: 820px) {
            .trs-grid { grid-template-columns: 1fr; }
            .trs-header { flex-direction: column; }
            .trs-header-right { align-items: flex-start; }
            .trs-container { padding: 20px 16px; }
        }
    </style>
</x-dynamic-component>
