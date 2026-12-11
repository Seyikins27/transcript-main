<?php

namespace App\Services;

use App\Enums\AccessType;
use App\Enums\DeliveryMode;
use App\Enums\RequestType;
use App\Models\Country;
use App\Models\Courier;
use App\Models\CourierPrice;
use App\Models\PaymentGateway;
use App\Models\State;
use App\Models\TranscriptRequest;
use App\Models\TranscriptType;
use App\Services\CustomActions;
use App\Services\CustomSchema;
use App\Services\TranscriptFacades;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Enums\Alignment;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
  
class CustomSchema
{
    public static function transcript_form()
    {
        return
            Section::make()->schema([
                Select::make('other_fees')
                    ->live()
                    ->searchable()
                    ->multiple()
                    ->label('Other Fees (Optional)')
                    ->options(function ($record) {
                        if (! $record) {
                            return [];
                        }
                        return $record->transcript_type->payment_types()
                            // Join the prices table
                            ->join('payment_type_prices', 'payment_types.id', '=', 'payment_type_prices.payment_type_id')
                            // Join the currencies table to ensure it's NGN
                            ->join('currencies', 'payment_type_prices.currency_id', '=', 'currencies.id')
                            ->where('payment_types.active', true)
                            ->where('payment_types.required', false)
                            ->where('payment_types.duration', 0)
                            ->where('currencies.code', 'NGN')
                            // Use DB::raw to concat the name and the formatted price
                            ->pluck(
                                DB::raw("CONCAT(payment_types.name, ' (₦', FORMAT(payment_type_prices.amount, 2), ')') AS name_with_price"), 
                                'payment_types.id'
                            )
                            ->toArray();
                    })->visible(function(callable $get,$record){
                        if($record?->request_type == RequestType::Internal->value || $record?->delivery_method == DeliveryMode::Electronic->value){
                            return true;
                        }else{
                            if($get('destination_country') && $get('courier_id')){
                                    return true;
                            }else{
                                return false;
                            }
                        }
                    }),
                Toggle::make('usd_payment') 
                        ->label('Do you want to make payment in Dollar (USD)?')
                        ->default(false)
                        ->live()
                        ->visible(function(callable $get,$record){
                            if($record?->request_type == RequestType::Internal->value || $record?->delivery_method == DeliveryMode::Electronic->value){
                                return true;
                            }else{
                                if($get('destination_country') && $get('courier_id')){
                                        return true;
                                }else{
                                    return false;
                                }
                            }
                        })
            ])->columnSpanFull();
    }

    public static function create_request_step()
    {
        return 
        Step::make('Request for Transcript')->schema([
            Section::make()->schema([
                Placeholder::make('Transcript Description')
                            ->label('Transcript Description')
                            ->html()
                            ->columnSpanFull()
                            ->content(function(callable $get){
                                if($get('transcript_type_id')){
                                    return TranscriptType::where('id',$get('transcript_type_id'))->first()->message_template;
                                }
                        })
                        ->visible(function(callable $get){
                                if($get('transcript_type_id')){
                                    return true;
                                }else{
                                return false;
                                }
                        }),
                Select::make('transcript_type_id')
                        ->searchable()
                        ->label('Transcript Type')
                        ->preload()
                        ->live()
                        ->required()
                        ->options(function(){
                                return TranscriptType::where(['accessible_by' => auth()->user()->school->graduation_status])
                                                    ->OrWhere(['accessible_by'=>AccessType::Both->value])->pluck('name','id');
                        
                        }),
                Select::make('request_type')
                        ->label('Request Type')
                        ->searchable()
                        ->options(RequestType::class)
                        ->live()
                        ->required(),
                Select::make('delivery_method')
                        ->label('Delivery Mode')
                        ->live()
                        ->searchable()
                        ->options(DeliveryMode::class)
                        ->required()
                        ->visible(function(callable $get){
                            if(!empty($get('request_type')) && $get('request_type')->value == RequestType::Internal->value){
                                return false;
                            }else{
                                return true;
                            }
                        }),
                TextInput::make('destination_email')
                            ->live()
                            ->email()
                            ->required()
                            ->visible(function(callable $get){
                                if(!empty($get('delivery_method')) && $get('delivery_method')->value == DeliveryMode::Electronic->value || !empty($get('request_type')) && $get('request_type')->value == RequestType::Internal->value){
                                    return true;
                                }else{
                                return false;
                                }
                            })
                ])->columns(2)
            ])
            ->afterValidation(function ($livewire,$record) {
                if(empty($record))
                {
                    $livewire->data['requester_id'] = auth()->user()->id; 
                    $livewire->data['tracking_id'] = 'TRF-'.substr(auth()->user()->matric_number, -4).'-'.date('ymdhi').uniqid();
                    $request = TranscriptRequest::create($livewire->data);

                }
                else
                {
                    // dd($livewire->data['request_type'] == RequestType::Internal->value);
                    $record->update([
                        'transcript_type_id' => $livewire->data['transcript_type_id'],
                        'request_type' => $livewire->data['request_type'],
                        'delivery_method' => $livewire->data['request_type'] == RequestType::Internal->value ? null : $livewire->data['delivery_method'],
                        'destination_email' => !empty($livewire->data['destination_email']) ? $livewire->data['destination_email'] : null,
                    ]);
                    // check if request type has changed
                    if($livewire->data['request_type'] == RequestType::Internal->value || $livewire->data['delivery_method'] == DeliveryMode::Electronic->value){
                        $record->update([
                            'courier_id'          => null,
                            'destination_country' => null,
                            'state_id'            => null,
                            'destination_city'    => null,
                            'destination_address' => null,
                            'amount_payable'      => null,
                            'shipping_type_id'    => null,
                            'currency'            => null,
                            'usd_payment'         => false,
                            'exchange_rate'       => null,
                            'other_fees'          => null,
                        ]); 
                    }
                    if($livewire->data['request_type'] == RequestType::External->value || $livewire->data['delivery_method'] == DeliveryMode::Courier->value)
                    {
                        $record->update([
                            'destination_email'  => null,
                        ]);
                    }
                    $request = $record;
                }
                Notification::make()
                                ->title('Successfully')
                                ->body('Save to proceed to the next step!')
                                ->success()
                                ->send();
                if(empty($record)){
                    return redirect(filament()->getCurrentPanel()->getId().'/transcript-requests/'.$request->id.'/edit');
                }

            });
    }

    public static function request_delivery_step()
    {
        return Step::make('Delivery Information')->schema([
                Select::make('courier_id')
                    ->live()
                    ->searchable()
                    ->label('Courier Service')
                    ->options(Courier::pluck('name','id'))
                    ->required(),
                Select::make('destination_country')
                    ->preload()
                    ->live()
                    ->searchable()
                    ->label('Delivery Country')
                    ->options(function (callable $get,$record){
                            // dd($record->transcript_type);
                            $courierId = $get('courier_id');
                            if (! $courierId) {
                                return [];
                            }
                            $countryIds = CourierPrice::where('courier_id', $courierId)
                                ->pluck('country_id');
                                // $operator = match ($record?->transcript_type->payment_category) {
                                //     PaymentCategory::Domestic->value => '=',
                                //     PaymentCategory::Foreign->value  => '!=',
                                //     default => null,
                                // };
                                // if ($operator === null) {
                                //     return [];
                                // }
                                return Country::whereIn('id', $countryIds)
                                    // ->where('code', $operator, 'NG')
                                    ->pluck('name', 'id');
                        })
                    ->required()
                    ->visible(function(callable $get){
                        return $get('courier_id') != null;
                    }),
                Select::make('state_id')
                    ->live()
                    ->preload() 
                    ->searchable()
                    ->label('Delivery State')
                    ->required()
                    ->options(function (callable $get) {
                            $courierId = $get('courier_id');
                            $countryId = $get('destination_country');
                                if (! $courierId || ! $countryId) {
                                return [];
                            }
                            // Verify that the selected country is Nigeria
                            $country = Country::find($countryId);
                            if (! $country || $country->code !== 'NG') {
                                return [];
                            }
                            // Fetch states configured in CourierPrice for this courier and country
                            $stateIds = CourierPrice::where('courier_id', $courierId)
                                ->where('country_id', $countryId)
                                ->whereNotNull('state_id')
                                ->pluck('state_id');
                            return State::whereIn('id', $stateIds)->pluck('name', 'id');
                        })
                    ->visible(function(callable $get){
                                $destination_country = Country::where('id',$get('destination_country'))->first();
                                if(!empty($destination_country) && $destination_country->code == 'NG'){
                                    return true;
                                }else{
                                    return false;
                                }
                    }),
                TextInput::make('destination_city')
                        ->live()
                        ->label('Delivery City')
                        ->placeholder('Enter your Delivery City')
                        ->required()
                        ->visible(function(callable $get){
                                if($get('destination_country')){
                                return true;
                                }else{
                                    return false;
                                }
                        }),
                Textarea::make('destination_address')
                        ->live()
                        ->label('Delivery Address')
                        ->placeholder('Enter your Delivery Address')
                        ->required()
                        ->visible(function(callable $get){
                                if($get('destination_country')){
                                return true;
                                }else{
                                    return false;
                                }
                        }),
            Select::make('shipping_type_id')
                    ->label('Shipping Type')
                    ->live()
                    ->columnSpanFull()
                    ->options(function(callable $get){
                        $countryId =$get('destination_country');
                        $courierId =$get('courier_id');
                        $stateId   =$get('state_id');
                        $courierPrice = null;
                        if ($countryId && $courierId) 
                        {
                            $country = Country::find($countryId);
                            if ($country) {
                                $courierPrice = CourierPrice::query()
                                    ->where('courier_id', $courierId)
                                    ->where('country_id', $countryId)
                                    ->when($country->code === 'NG', function ($query) use ($stateId) {
                                        $query->whereNotNull('state_id')
                                            ->where('state_id', $stateId);
                                    })
                                    ->first();
                            }
                        }
                            
                        return $courierPrice?->shipping_types()->pluck('name','id');

                    })
                    ->visible(function(callable $get){
                        if($get('destination_country')){
                            return true;
                        }else{
                            return false;
                        }
                    }),

            CustomSchema::transcript_form(),

            Placeholder::make('delivery_price')
                    ->label('')
                    ->columnSpanFull()
                    ->live()
                    ->content(function (callable $get,callable $set,$record,$livewire){
                        $summaryView = TranscriptBillingService::transcript_request_summary($get,$set,$record,$livewire->data);
                        $hasDataMethod = method_exists($summaryView, 'getData');
                        if($hasDataMethod) {
                            $viewData = $summaryView->getData();
                            $price = $viewData['transcript_price'] ?? null;
                            $perodical_fee = $viewData['periodical_fees'] ?? null;
                            $rate = $viewData['rate'] ?? null;
                            $set('rate', $rate);
                            // for delivery fee
                            if($viewData['deliveryFee'] != 0){
                                $set('delivery_fee', true);
                            }else{
                                $set('delivery_fee', false);
                            }
                            $set('transcriptFee', $price);
                            if(empty($viewData['periodical_fees'])){
                                $set('periodical_fees', false);
                            }
                            elseif($perodical_fee->original['status'] == false || $perodical_fee->original['status'] == true){
                                $set('periodical_fees', true);
                            } 
                        }
                        return $summaryView;
                    })
                    ->visible(function(callable $get){
                        $courierId = $get('courier_id');
                        if (! $courierId) {
                            return [];
                        }
                        $countryIds = CourierPrice::where('courier_id', $courierId)
                            ->pluck('country_id');
                        $country = Country::whereIn('id', $countryIds)
                                            ->get();
                        if($country->count() > 0 && $get('destination_country')){
                            return true;
                        }else{
                            return false;
                        }
                        
                    }),

                Hidden::make('transcriptFee')
                    ->dehydrated(),
                Hidden::make('periodical_fees')
                    ->dehydrated(),
                Hidden::make('delivery_fee')
                    ->dehydrated(),
                Hidden::make('rate')
                    ->dehydrated(),
            
        ])->columns(2)
            ->visible(function(callable $get){
                    if($get('request_type')?->value == RequestType::Internal->value || $get('delivery_method')?->value == DeliveryMode::Electronic->value){
                        return false;
                    }else{
                    return true;
                    }  
            })
            ->afterValidation(function(callable $get,$record,$livewire,$state){
            $data = $livewire->data;
            // dd($data);
            if($data['transcriptFee'] == null  && $data['periodical_fees'] == false && $data['delivery_fee'] == false){
                Notification::make()
                    ->title('Transcript fee or other required fee not calculated!')
                    ->body('Please contact support for assistance.')
                    ->danger()
                    ->send();

                throw new Halt();
            }

            $record->update([
                'courier_id'=>$data['courier_id'],
                'destination_country'=>$data['destination_country'],
                'state_id'=>!empty($data['state_id']) ? $data['state_id'] : null,
                'destination_city'=>$data['destination_city'],
                'destination_address'=>$data['destination_address'],
                'amount_payable'=>$data['total_fee'],
                'shipping_type_id'=>$data['shipping_type_id'],
                'currency'=>$data['usd_payment'] == true ? 'USD' : 'NGN',
                'usd_payment'=>$data['usd_payment'],
                'exchange_rate'=>$data['usd_payment'] == true ? $data['rate'] : null,
                'other_fees' => $data['other_fees'] ?? null,
                // 'fees_paid'  => json_encode($get('total_amount')->getData()['periodical_fees']->original['fees_to_pay'])
            ]);

            Notification::make()
                    ->title('Delivery information saved')
                    ->body('Please proceed to make payment')
                    ->success()
                    ->send();

        });
    }

    public static function request_make_payment_step()
    {
        return Step::make('Make Payment')->schema([
            Section::make('Pay for Transcript')
                    ->description(function($record){
                        if($record && $record->payment_status == false)
                        {
                            return 'Kindly make payment by clickng the button below thank you.';
                        }else{
                                return 'Payment Completed!';
                        }
                    })
                    ->schema([
                        CustomSchema::transcript_form(),

                        Placeholder::make('total_amount')
                                    ->label('Fee Summary')
                                    ->columnSpanFull()
                                    ->content(function (callable $get,callable $set,$record,$livewire){
                                            return TranscriptBillingService::transcript_request_summary($get,$set,$record,$livewire->data);
                                        }),
                            Radio::make('provider_id')
                                ->label('Payment Provider')
                                ->options(
                                    PaymentGateway::where('active', true)->pluck('name', 'id')
                                )
                                ->descriptions(
                                    PaymentGateway::where('active', true)
                                        ->get()
                                        ->mapWithKeys(fn ($g) => [
                                            $g->id => new \Illuminate\Support\HtmlString(
                                                '<div style="margin-top: 6px;">'
                                                . ($g->logo ? '<img src="' . Storage::disk('public')->url($g->logo) . '" style="height: 32px; width: auto; object-fit: contain;" />' : '')
                                                . '</div>'
                                            )
                                        ])
                                )
                                ->columns(3)
                                ->required()
                    ])
                    // ->visible(function($record){
                    //     if(!empty($record) && $record->payment_status == false)
                    //     {
                    //         return true;
                    //     }
                    // })
                    ->footerActions([
                        CustomActions::verify_transaction(),
                        CustomActions::make_payment(),
                ])
                ->footerActionsAlignment(Alignment::End)
                ->columnSpanFull(),

        ]);

    }
}
