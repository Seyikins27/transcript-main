<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Courier;
use App\Models\CourierPrice;
use App\Models\Currency;
use App\Models\PaymentType;
use App\Models\ShippingType;
use App\Models\State;
use App\Models\TranscriptRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TranscriptBillingService
{
    /**
     * Get list of fees that are unpaid or expired for this request.
     */
    public static function getPendingFees(TranscriptRequest $request, Currency $currency,$usd_payment): Collection
    {
        // 1. Get IDs of all fees that have an active (non-expired) payment

        // $paidPaymentTypeIds = $request->activeFeePayments()
        //     ->pluck('payment_type_id')
        //     ->toArray();

        $paidPaymentTypeIds = $request->activeFeePayments()->get()
                                       ->pluck('payment_type_id')
                                       ->toArray();

        // dd($request->activeFeePayments()->get()->pluck('payment_type_id')->toArray());

        // 2. Load all active periodical payment types with their currency price
        $requiredFees = PaymentType::where(['active'=>true,'required'=>true])
            ->with(['prices' => fn ($query) => $query->where('currency_id',$currency->id)])
            ->get();
        // 3. Filter out fees already covered within their interval
        return $requiredFees->reject(function (PaymentType $fee) use ($paidPaymentTypeIds) {
            return in_array($fee->id, $paidPaymentTypeIds, true);
        })->map(function (PaymentType $fee) use ($currency,$usd_payment) {
            if($usd_payment == true){
                $price_amount = $fee->prices->first();
                $rate = self::getdollarRate();
                $price = $price_amount?->amount / $rate;
            }
            else
            {
                $price_amount = $fee->prices->first();
                $price = $price_amount?->amount;
            }

            return [
                'payment_type_id'   => $fee->id,
                'name'              => $fee->name,
                'billing_interval'  => $fee->billing_interval,
                'duration'          => $fee->duration,
                'currency'          => strtoupper($currency->code),
                'amount'            => $price ?? 0.00,
                'price_id'          => $price_amount?->id,
            ];
        })->values();
    }

    /**
     * Calculate total payable amount for unpaid fees.
     */
    public static function calculateTotalDue(TranscriptRequest $request, Currency $currency,$usd_payment): float
    {
        $pendingFees = self::getPendingFees($request, $currency,$usd_payment);
        return (float) $pendingFees->sum('amount');
    }

    /**
     * check out total payable amount.
     */

    public static function transcript_checkout(TranscriptRequest $transcriptRequest,Currency $currency,$usd_payment)
    {
        // $currency = auth()->user()->currency ?? 'NGN'; // or 'USD'
        $pendingFees = self::getPendingFees($transcriptRequest, $currency,$usd_payment);
        $totalAmount = self::calculateTotalDue($transcriptRequest, $currency,$usd_payment);
        if($pendingFees->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'All periodical fees are up-to-date. No payment required.',
                'fees_to_pay' => [],
                'total_amount'   => 0,
            ]);
        }
        return response()->json([
            'status' => true,
            'fees_to_pay'  => $pendingFees,
            'total_amount' => $totalAmount,
            'currency'     => $currency,
        ]);
    }

    public static function calculate_other_fees($data)
    {
       if (empty($data)) 
        {
        return [];
        }
        return PaymentType::query()
            ->with([
                'prices' => function ($query) {
                    $query->whereHas(
                        'currency', 
                        function ($q) {
                            $q->where('code', 'NGN');
                        }
                    );
                }
            ])
            ->whereIn('id', $data)
            ->get()
            ->map(function ($type) {
                return [
                    'name'   => $type->name,
                    'amount' => (float) (
                        $type->prices->first()?->amount ?? 0
                    ),
                ];
            })
            ->toArray();
       
    }

    public static function transcript_request_summary($get,$set,$record,$data)
    {
            $countryId = !empty($data['destination_country']) ? $data['destination_country'] : null;
            $stateId = !empty($data['state_id']) ? $data['state_id'] : null;
            $courierId = !empty($data['courier_id']) ? $data['courier_id'] : null;
            $delivery_city = !empty($data['destination_city']) ? $data['destination_city'] : null;
            $default_currency = Currency::where('code','NGN')->first();
            $country = Country::find($countryId);
            $state = $stateId != null ? State::find($stateId) : null;
            $courier = Courier::find($courierId);
            $other_fees = [];
            // Fetch configured country/state
            $courierPrice = CourierPrice::where('courier_id', $courierId)
                                        ->where('country_id', $countryId)
                                        ->when($stateId, fn ($q) => $q->where('state_id', $stateId))
                                        ->first();
            // for other fees
             if($data['other_fees']){
                $other_fees = self::calculate_other_fees($data['other_fees']);
             }
            // currency rate conversation
            $rate = self::getdollarRate();
            // get delivery price with default currency rate
            $get_courier_price = $courierPrice?->currency_rates()?->whereHas('currency', function($q){
                    $q->where('code', 'NGN');
                })->first();

            $get_transcript_price = $record?->transcript_type->transcriptPrices()->whereHas('currency', function($q){
                        $q->where('code', 'NGN');
                    })->first();

            $transcript_price = null; 
            $courier_price_rate = null;
            $other_fee_total = 0;
            // $get_courier_price != null && $country && 
            if($get_transcript_price != null)
            {
                // check for payment method
                if($get('usd_payment'))
                { 
                    // delivery usd rate
                    $courier_price_rate = $get_courier_price?->price / $rate; 
                    // for transcript usd rate
                    $transcript_price =  $get_transcript_price?->amount / $rate;
                    // get other fees usd rate
                    $other_fee_total = !empty($other_fees) ? collect($other_fees)->sum('amount') / $rate : 0;
                    $default_currency = Currency::where('code','USD')->first();

                
                }else
                {
                    $courier_price_rate = $get_courier_price?->price;
                    $transcript_price = $get_transcript_price->amount;
                    $default_currency = Currency::where('code','NGN')->first();
                    $other_fee_total = !empty($other_fees) ? collect($other_fees)->sum('amount') : 0;
                }

            }

            $periodical_fees = [];
            $usd_payment = $get('usd_payment');
            if($transcript_price != null)
            {
                $currency = Currency::where('code','NGN')->first();
                $periodical_fees = self::transcript_checkout($record,$currency,$usd_payment);
                
            }
            
             // for shipping type fees
            if(!empty($get('shipping_type_id')))
            {
               $shiping_type = ShippingType::where('id',$get('shipping_type_id'))->first();
               if($get('usd_payment'))
               {
                  $shiping_type_price = $shiping_type->price / $rate;
               }else{
                  $shiping_type_price = $shiping_type->price;
               }
            }else{
                 $shiping_type_price = 0;
                 $shiping_type = null;
            }
  
            // dd($transcript_price);
            $transcriptFee = $transcript_price != null ? $transcript_price : 0;
            $deliveryFee = $courier_price_rate ?? 0;
            
            $softCopyIncluded = true;
            $periodical_fee_total = !empty($periodical_fees) ? $periodical_fees->original['total_amount'] : 0;
            $total = $transcriptFee + $deliveryFee + $shiping_type_price + $periodical_fee_total + $other_fee_total;
            
            // Sync the calculated values into the form state
            $set('total_fee', $total);
            return view('filament.components.delivery-summary',
            [
                'courier'          => $courier,
                'country'          => $country,
                'state'            => $state,
                'currency'         => $default_currency,
                'address'          => $get('destination_address'),
                'delivery_city'    => $delivery_city,
                'periodical_fees'  => $periodical_fees,
                'transcript_price' => $transcript_price,
                'transcriptFee'    => $transcriptFee,
                'other_fees'       => $other_fees,
                'softCopyIncluded' => $softCopyIncluded,
                'deliveryFee'      => $deliveryFee,
                'total'            => $total,
                'shiping_type'    => $shiping_type,
                'rate'            => $rate,
                'user'            => auth()->user(),
                'record'          => $record,
            ]);
    }

    public static function getdollarRate()
    {
       try {
            $api = Http::timeout(3)
                ->connectTimeout(2)
                ->get('https://open.er-api.com/v6/latest/USD');

            if ($api->successful()) {
                $val = (float) (
                    $api->json('rates.NGN') ?? 0
                );

                if ($val > 0) {
                    return round($val);
                }
            }
        } catch (Throwable $e) {
            Log::warning('Exchange rate API unreachable: ' . $e->getMessage());
        }

        $dbRate = Currency::query()
            ->where('code', 'USD')
            ->value('exchange_rate');

        if ($dbRate) {
            return round((float) $dbRate);
        }

        // return 0;
    
    }

    
}