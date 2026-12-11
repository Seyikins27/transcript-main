<div class="summary-receipt-card">
    <div class="summary-top-notch"></div>

    <div class="summary-header">
        <div class="summary-badge-pill">
            <span class="summary-live-dot"></span>
            Order &amp; Dispatch Review
        </div>
        <h3 class="summary-title"> @if($country != null) Consignment &amp; @endif  Fee Summary</h3>
        @if($country != null)  <p class="summary-subtitle">Review items, designated route, and verified carriage charges.</p> @endif
    </div>

    <div class="summary-grid">
        {{-- Left Column: Transcripts and Service Meta --}}
        <div class="summary-col">
            <div class="summary-section-label">Babcock University Academic Transcripts</div>
            <div class="summary-panel-box">
                <div class="transcript-row">
                    <div class="transcript-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                        </svg>
                    </div>
                    <div class="transcript-meta">
                        <div class="transcript-name">
                            {{ $user?->school?->program?->name ?? 'Official Academic Record' }}</div>
                        <div class="transcript-sub">
                            {{ $user?->school?->name ?? 'Verified Transcript Registry' }}</div>
                    </div>
                </div>
            </div>

            <div class="summary-chips-row">
                <div class="summary-mini-stat">
                    <span class="mini-stat-label">Digital Soft Copy</span>
                    @if ($softCopyIncluded)
                        <span class="mini-stat-value green">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Included
                        </span>
                    @else
                        <span class="mini-stat-value muted">Not Included</span>
                    @endif
                </div>

                @if($country != null)
                 <div class="summary-mini-stat">
                    <span class="mini-stat-label">Assigned Courier</span>
                    <div class="courier-mini-brand">
                        <div class="courier-mini-thumb">
                            @if ($courier && !empty($courier->logo))
                                <img src="{{ portal_storage_url($courier->logo) }}" 
                                    alt="{{ $courier->name ?? 'Courier' }}"
                                    class="courier-mini-img" />
                            @else
                                <div class="courier-mini-fallback">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75A1.125 1.125 0 0013.125 2.625H4.875A1.125 1.125 0 003.75 3.75v10.5" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <span class="mini-stat-value blue">{{ $courier?->name ?? 'Standard Dispatch' }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Address and Price Breakdown --}}
        {{-- {{ dd($record) }} --}}
        <div class="summary-col">
            @if($record?->delivery_method == App\Enums\DeliveryMode::Courier->value)
                <div class="summary-section-label">Consignment Destination</div>
                <div class="summary-panel-box address-box">
                    <div class="address-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="address-street">{{ $address ?: 'Enter your Address' }}</div>
                        <div class="address-country">
                            {{ $delivery_city ?: 'Enter your Delivery City' }} ,
                            @if ($state)
                                {{ $state->name }},
                            @endif
                            {{ $country?->name ?: 'Select Country' }}
                        </div>
                    </div>
                </div>
            @endif

            <div class="summary-section-label" style="margin-top: 14px;">Price Breakdown</div>
            @if($transcriptFee == 0 && empty($periodical_fees) && $deliveryFee == 0)
              <div class="summary-section-label" style="margin-top: 14px;color:red;">Transcript fee or other required fee not calculated! 
               <br> <span style="text-transform:capitalize !important;"> contact support on</span> <a style="color:blue;" target="_blank" href="https://support.babcock.edu.ng/">click here to log your complaint</a>
            </div>
            @endif
            <div class="summary-panel-box pricing-ledger">
                <div class="pricing-row">
                    <span>Transcript Compilation:</span>
                    <strong>{{ $currency?->code }}{{ number_format($transcriptFee, 2) }}</strong>
                </div>

                {{-- @if(!empty($periodical_fees) && $$periodical_fees->original['fees_to_pay']['status'] == false)
                    <div class="pricing-row">
                        <span>{{ $fee['name'] }}:</span>
                        <span>Biling Interval - {{ $fee['billing_interval'] }}: </span>
                        <strong>{{ $fee['currency'] }}{{ number_format($fee['amount'], 2) }}</strong>
                    </div> 
                @endif --}}
                
                @if(!empty($periodical_fees))
                   <div class="pricing-divider"></div>
                    @forelse($periodical_fees->original['fees_to_pay'] as $fee)
                        <div class="pricing-row">
                            <span>{{ $fee['name'] }}:</span>
                            <span>Biling Interval - {{ $fee['billing_interval'] }}: </span>
                            <strong>{{ $fee['currency'] }}{{ number_format($fee['amount'], 2) }}</strong>
                        </div>
                    @empty
                    @endforelse
                @endif
                
                @forelse(collect($other_fees) as $other_fee)
                   <div class="pricing-divider"></div>
                    <div class="pricing-row">
                        <span>{{ $other_fee['name'] }}:</span>
                        <strong>
                            @if($currency?->code == 'USD')
                                {{ $currency?->code }}{{ number_format($other_fee['amount']/$rate, 2) }}
                            @else
                                {{ $currency?->code }}{{ number_format($other_fee['amount'], 2) }}
                            @endif
                        </strong>
                    </div>
                @empty
                @endforelse

                @if($deliveryFee != 0)
                    <div class="pricing-divider"></div> 
                    <div class="pricing-row">
                        <span>Waybill &amp;Transit:</span>
                        <strong>{{ $currency?->code }}{{ number_format($deliveryFee, 2) }}</strong>
                    </div>
                @endif

                @if($shiping_type != null)
                    <div class="pricing-divider"></div>
                    <div class="pricing-row">
                        <span>Shipping Type ({{ $shiping_type->name }}) :</span>
                        <strong>{{ $currency?->code }}{{ number_format($shiping_type->price, 2) }}</strong>
                    </div>
                @endif

                @if($currency?->code == 'USD')
                   <div class="pricing-divider"></div>
                    <div class="pricing-row">
                        <span>Exchange Rate </span>
                        <strong>{{ 'NGN'.number_format($rate) }}</strong>
                    </div>
                @endif

                <div class="pricing-divider"></div>

                <div class="pricing-row total">
                    <div>
                        <div class="total-label">Total Payable</div>
                        {{-- <div class="total-sub">All taxes &amp; duties included</div> --}}
                    </div>
                    <div class="total-amount">{{ $currency?->code }} {{ number_format($total, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .courier-mini-brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 2px;
    }

    .courier-mini-thumb {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .dark .courier-mini-thumb {
        background: #1e293b;
        border-color: #334155;
    }

    .courier-mini-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 4px;
    }

    .courier-mini-fallback {
        width: 100%;
        height: 100%;
        border-radius: 4px;
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
    }

    .courier-mini-fallback svg {
        width: 13px;
        height: 13px;
    }

    .summary-receipt-card {
        position: relative;
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        font-family: inherit;
    }

    .dark .summary-receipt-card {
        background: linear-gradient(145deg, #18181b 0%, #0f172a 100%);
        border-color: #334155;
        box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.5);
    }

    .summary-top-notch {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #f59e0b 0%, #3b82f6 50%, #10b981 100%);
    }

    .summary-header {
        margin-bottom: 20px;
    }

    .summary-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 9999px;
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .dark .summary-badge-pill {
        background: rgba(245, 158, 11, 0.15);
        border-color: rgba(245, 158, 11, 0.3);
        color: #fcd34d;
    }

    .summary-live-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #d97706;
    }

    .dark .summary-live-dot {
        background: #f59e0b;
    }

    .summary-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px 0;
        letter-spacing: -0.3px;
    }

    .dark .summary-title {
        color: #f8fafc;
    }

    .summary-subtitle {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .dark .summary-subtitle {
        color: #94a3b8;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .summary-col {
        display: flex;
        flex-direction: column;
    }

    .summary-section-label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .dark .summary-section-label {
        color: #94a3b8;
    }

    .summary-panel-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .dark .summary-panel-box {
        background: rgba(30, 41, 59, 0.6);
        border-color: #334155;
    }

    .transcript-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
    }

    .transcript-row:not(:last-child) {
        border-bottom: 1px dashed #e2e8f0;
    }

    .dark .transcript-row:not(:last-child) {
        border-bottom-color: #334155;
    }

    .transcript-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dark .transcript-icon {
        background: rgba(37, 99, 235, 0.15);
        color: #60a5fa;
    }

    .transcript-icon svg {
        width: 17px;
        height: 17px;
    }

    .transcript-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
    }

    .dark .transcript-name {
        color: #e2e8f0;
    }

    .transcript-sub {
        font-size: 12px;
        color: #64748b;
    }

    .dark .transcript-sub {
        color: #94a3b8;
    }

    /* Stack each mini-stat as its own full-width row */
    .summary-chips-row {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
    }

    .summary-mini-stat {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }

    .dark .summary-mini-stat {
        background: rgba(30, 41, 59, 0.6);
        border-color: #334155;
    }

    .mini-stat-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .dark .mini-stat-label {
        color: #94a3b8;
    }

    .mini-stat-value {
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .mini-stat-value svg {
        width: 14px;
        height: 14px;
    }

    .mini-stat-value.green {
        color: #059669;
    }

    .dark .mini-stat-value.green {
        color: #34d399;
    }

    .mini-stat-value.blue {
        color: #2563eb;
    }

    .dark .mini-stat-value.blue {
        color: #60a5fa;
    }

    .mini-stat-value.muted {
        color: #94a3b8;
    }

    .address-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .address-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #fef3c7;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dark .address-icon {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
    }

    .address-icon svg {
        width: 18px;
        height: 18px;
    }

    .address-street {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
    }

    .dark .address-street {
        color: #f1f5f9;
    }

    .address-country {
        font-size: 12px;
        color: #64748b;
    }

    .dark .address-country {
        color: #94a3b8;
    }

    .pricing-ledger {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .pricing-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        color: #475569;
    }

    .dark .pricing-row {
        color: #cbd5e1;
    }

    .pricing-row strong {
        font-weight: 700;
        color: #1e293b;
    }

    .dark .pricing-row strong {
        color: #f8fafc;
    }

    .pricing-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 4px 0;
    }

    .dark .pricing-divider {
        background: #334155;
    }

    .pricing-row.total {
        align-items: flex-end;
        margin-top: 4px;
    }

    .total-label {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .dark .total-label {
        color: #f8fafc;
    }

    .total-sub {
        font-size: 11px;
        color: #64748b;
    }

    .dark .total-sub {
        color: #94a3b8;
    }

    .total-amount {
        font-size: 20px;
        font-weight: 900;
        color: #059669;
        letter-spacing: -0.5px;
    }

    .dark .total-amount {
        color: #34d399;
    }

    @media (max-width: 820px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>