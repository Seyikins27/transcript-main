<?php

namespace App\Services;

use App\Enums\DeliveryMode;
use App\Enums\FeePaymentStatus;
use App\Enums\RequestType;
use App\Models\Currency;
use App\Models\PaymentGateway;
use App\Models\PaymentLog;
use App\Models\PaymentType;
use App\Models\TranscriptFeePayment;
use App\Services\Payments\Flutterwave;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Facades\Http;


 
class CustomActions
{
    public static function updateExchangeRate()
    {
         return Action::make('update')
                ->label('Update Exchange Rate')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->action(function ($record) {
                    $response = Http::get('https://open.er-api.com/v6/latest/USD');
                    $rate = $response->json('rates.NGN');
                    $record->update(['exchange_rate' => $rate]);

                    Notification::make()
                                  ->title('Exchange Rate Updated')
                                  ->body('Exchange Rate Updated Successfully')
                                  ->success()
                                  ->send();
                })
                ->visible(function($record){
                    if(strtoupper($record->code) == 'USD'){
                        return true;
                    }
                    return false;
                });
    }

    public static function verify_transaction()
    {
        return Action::make('Verify Transaction')
                ->color('warning')->outlined()
                ->action(function ($record,callable $get,callable $set,$livewire)
                {
                    return redirect('/payment/verification/'.$livewire->data['trans_ref']);
                })
                ->visible(function($record){
                    if($record?->payment_status == true)
                    {
                        return false;
                    }
                    else{
                        $requestId = $record?->id;
                        $logExists = PaymentLog::where('transcript_request_id', $requestId)->exists();
                        if($logExists){
                            return true;
                        }else{
                            return false;
                        }
                    }
                });
    }

    public static function make_payment()
    {
       return Action::make('Make Payment')
            ->action(function ($record,callable $get,callable $set,$livewire){
                    $livewire->validate();
                    //  check if all fees where calculated
                    if($get('total_amount')->getData()['transcript_price'] == null && empty($get('total_amount')->getData()['periodical_fees'])){
                        Notification::make()
                            ->title('Transcript fee or other required fee not calculated!')
                            ->body('Please contact support for assistance.')
                            ->danger()
                            ->send();

                        throw new Halt();
                    }

                    //   dd($get('total_amount')->getData());
                    //  $amount_to_pay = $livewire->data['amount_payable'];
                    $amount_to_pay = $get('total_amount')->getData()['total'];
                    $payment_provider = PaymentGateway::where('id',$livewire->data['provider_id'])->first();
                    if($record->usd_payment == true){
                    $currency = Currency::where('code','USD')->first();
                    }else{
                    $currency = Currency::where('code','NGN')->first();
                    }
                    $transRef = $payment_provider->ref_prefix."-".substr($record->requester->matric_number, -4).'-'.date('ymdhi').uniqid();
                    // add trans_ref for if null
                if($record->trans_ref == null){
                    $record->update([
                            'trans_ref'=> $transRef,
                    ]); 
                }
                // update trans-ref for incomplete payment
                if($record->incomplete_payment == true && !str_starts_with($record->trans_ref, 'TRN-INC')){
                    $record->update([
                            'trans_ref'=> "TRN-INC-".substr($record->requester->matric_number, -4).'-'.date('ymdhi').uniqid(),
                    ]); 
                }
                // payment payload
                    $data = [
                        'tx_ref' => $record->trans_ref,
                        'transcript_request_id'=>$record->id,
                        'payment_provider'=>$livewire->data['provider_id'],
                        'matric_number' => $record->requester->matric_number,
                        'requester_name' => $record->requester->name,
                        'amount' => $amount_to_pay,
                        'email' => $record->requester->email,
                        'phone' => $record->requester->phone,
                        'currency' => $currency,
                        'narration'=>'Transcript fee for '.$record->requester->matric_number,
                        'requetser_id' => $record->requester_id,
                        'customer' => [
                            'email'        => $record->requester->email,
                            'phone_number' => $record->requester->phone,
                            'name'         => $record->requester->name,
                        ],
                        'payment_meta'=>[
                            'amount_payable'=>$amount_to_pay,
                            'transcript_request_id'=>$record->id,
                            'payment_provider'=>$livewire->data['provider_id'],
                            'other_fees'=>json_encode($get('total_amount')->getData()['other_fees']),
                            'fees_paid'=>json_encode($get('total_amount')->getData()['periodical_fees']->original['fees_to_pay']),
                        ]   
                    ];
                    
                // $response = (new Flutterwave())->initialize($data);
                $record->update([
                    'request_date' => now(),
                    'provider_id'  => $livewire->data['provider_id'], 
                ]); 
                // for internal and electronic request
                if($record?->request_type == RequestType::Internal->value || $record?->delivery_method == DeliveryMode::Electronic->value){
                    $record->update([
                        'other_fees' => $livewire->data['other_fees'] ?? null,
                        'fees_paid' => json_encode($get('total_amount')->getData()['periodical_fees']->original['fees_to_pay']),
                        'exchange_rate'=>$livewire->data['usd_payment'] == true ? $get('total_amount')->getData()['rate'] : null,
                        'usd_payment'  => $livewire->data['usd_payment'], 
                        'amount_payable'=>$amount_to_pay,
                    ]); 
                }
                //  for external and Courier Delivery requests
                if($record?->request_type == RequestType::External->value || $record?->delivery_method == DeliveryMode::Courier->value){
                    $record->update([ 
                        'fees_paid'  => json_encode($get('total_amount')->getData()['periodical_fees']->original['fees_to_pay']), 
                    ]);
                }
                // check for requesters paying periodical fees
                if(!empty($get('total_amount')->getData()['periodical_fees']) && $get('total_amount')->getData()['periodical_fees']->original['status'] == true ){
                    foreach ($get('total_amount')->getData()['periodical_fees']->original['fees_to_pay'] as $item)
                    {
                        $paymentType = PaymentType::findOrFail($item['payment_type_id']);
                        // Calculate expires_at (e.g. now + 30 days or now + 1 year)
                        $expiresAt = $paymentType->calculateExpiryFrom(now());
                        TranscriptFeePayment::updateOrCreate(
                            ['reference' => $record->trans_ref],
                            [
                            'transcript_request_id' => $record->id,
                            'payment_type_id'       => $paymentType->id,
                            'payment_type_price_id' => $item['price_id'],
                            'currency'              => $currency->code,
                            'amount_paid'           => $item['amount'],
                            'transRef'              => $record->trans_ref,
                            'status'                => FeePaymentStatus::Pending->value,
                            'paid_at'               => now(),
                            'expires_at'            => $expiresAt,
                        ]);
                    }

                }

                if($payment_provider->code =='FLW')
                {
                    $response = (new Flutterwave())->initialize($data);
                }

            });
    }
}