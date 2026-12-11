<?php

namespace App\Services\Payments;

use App\Enums\FeePaymentStatus;
use App\Enums\FeeType;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentHistory;
use App\Models\TranscriptFeePayment;
use App\Models\TranscriptRequest;
use App\Services\Contracts\Log as LogPayment;
use App\Services\Contracts\PaymentGatewayInterface;
use App\Services\NotificationDispatcher;
use Carbon\Carbon;
use Exception;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class Flutterwave implements PaymentGatewayInterface
{

    protected $baseUrl;
    protected $publicKey;
    protected $secretKey;
    protected $transRef;
    protected $transaction_id;
    protected $requester_id;
    protected $code='FLW';
    public $icon = null;

    public function __construct($reference = null, $transaction_id = null)
    {
        if($reference != null){
            $this->transRef = $reference;
        }
        if($transaction_id != null){
            $this->transaction_id = $transaction_id;
        }

        $config = PaymentGateway::where('code',$this->code)->first();
        $this->icon = $config->logo;
        $this->db_config = $config;
        if($config->test_mode)
        {
            $this->baseUrl= $config->test_api_url;
        }
        else
        {
            $this->baseUrl = $config->live_api_url;
        }

        $this->publicKey = $config->api_key;
        $this->secretKey = $config->api_secret;
        $this->redirect_url = config('app.url').'/api/v1/payment/status';

    }

    public function initialize(array $data)
    {

        try{

                // $reference = $this->db_config->ref_prefix."-".$data['matric_number'].'-'.date('ymdhi').uniqid();
                $reference = $data['tx_ref'];
                $this->transRef = $reference;
                $this->requester_id = $data['requetser_id'];
                $amount = (int)$data['amount'];
                $narration = "FLW Payment ".$data['narration'];
                $additional_payload=[];
                if(isset($data['is_subaccount']) && $data['is_subaccount'] == true)
                {
                    $additional_payload=['subaccounts'=>$data['subaccounts']];
                }

                // dd($amount,$this->transRef,$data['currency']->code,$this->secretKey,$data['customer']);
                $main_payload = [
                    'amount' => $amount,
                    'tx_ref' => $this->transRef,
                    'currency' => $data['currency']->code,
                    'redirect_url' => route('payment.flw-callback'),
                    'customer' => $data['customer'],
                    'customizations' => [
                        'title' => 'Babcock University Transcript Portal',
                        'logo' => 'https://admissions.babcock.edu.ng/assets/images/logo.png',
                    ],
                    'configuration' => [
                        'session_duration' => 30,
                    ],
                    'max_retry_attempt' => 5,
                    'payment_options' => 'card,ussd,bank_transfer',
                    'link_expiration' => now()->addMinutes(20)->toIso8601String(),
                    'meta' => $data['payment_meta'],
                ];

                $payload=array_merge($main_payload);

                $response= Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->secretKey,
                    'Content-Type'  => 'application/json',
                    ])->acceptJson()
                ->post($this->baseUrl . '/payments', $payload);

                $result = $response->json();

                if(!empty($result) && $result['status'] == 'success')
                {
                    $transcript_request = TranscriptRequest::where('id',$data['payment_meta']['transcript_request_id'])->first();
                    $payment_initialization = LogPayment::initialize($data,$transcript_request->trans_ref);
                    if($payment_initialization['status'] == true){
                       return redirect()->away($response->json()['data']['link']);
                    }
                    else{
                        Notification::make()
                                ->title('Unable to initiate payment')
                                ->body('Error initiating payment,'.$payment_initialization['message'])
                                ->danger()
                                ->send();
                    }


                }else{

                     Notification::make()
                                ->title('Flutterwave Payment Initialization Failed')
                                ->body('Unable to initiate payment'.$result['message'])
                                ->danger()
                                ->send();

               }


        }
        catch(Exception $e)
        {
            Notification::make()
                        ->title('Flutterwave Payment Initialization Failed')
                        ->body('Unable to initiate payment'.$e->getMessage())
                        ->danger()
                        ->send();

        }

    }

    public function getIcon()
    {
        return $this->icon;
    }

    public function getGateway()
    {
        return $this->gateway;
    }
    public function pay()
    {
        echo "paying with flutterwave";
    }

    public function verify()
    {
        $transRef = session()->get('transRef');
        $transcript_request = TranscriptRequest::where('trans_ref',$transRef)->first();
        $config = PaymentGateway::where('id',$transcript_request->provider_id)->first();
        $response= Http::withHeaders([
            'Authorization' => 'Bearer '.$config->api_secret,
            'Content-Type'  => 'application/json',
            ])->accept('application/json')
           ->get($config->test_api_url . '/transactions/verify_by_reference',['tx_ref'=>$transRef]);

        $verified_transaction = $response->json();

        return $verified_transaction;
    }

    public function record_transaction()
    {
        $user = Auth::guard('requester')->user();
        $verified_transaction = $this->verify();
        if($verified_transaction['status'] == 'success' || isset($verified_transaction['data']['status']) && $verified_transaction['data']['status'] == 'successful')
        {
            // dd($verified_transaction['data']);
           $history = PaymentHistory::updateOrCreate(
                ['transRef' => $verified_transaction['data']['flw_ref'],],
                [
                    'transcript_request_id' => $verified_transaction['data']['meta']['transcript_request_id'],
                    'payment_gateway_id' => $verified_transaction['data']['meta']['payment_provider'],
                    'reference' => $verified_transaction['data']['tx_ref']??$this->transRef,
                    'debited_amount' => $verified_transaction['data']['charged_amount'],
                    'trans_amount' => $verified_transaction['data']['amount'],
                    'transaction_fee' => $verified_transaction['data']['app_fee'],
                    'settlement_amount' => $verified_transaction['data']['amount_settled'],
                    'payment_method_type' => $verified_transaction['data']['meta']['bankname']??"NIL",
                    'payment_method' => "FLW - ".$verified_transaction['data']['payment_type'],
                    'amount_to_be_paid' => data_get($verified_transaction, 'data.meta.amount_payable', null),
                    'transaction_date' => Carbon::parse($verified_transaction['data']['created_at'])->format('Y-m-d H:i:s') ,
                    'currency' => $verified_transaction['data']['currency'],
                    'message' => $verified_transaction['message'],
                    'fees_paid' => !empty($verified_transaction['data']['meta']['fees_paid']) ? $verified_transaction['data']['meta']['fees_paid'] : null,
                    'other_fees' => !empty($verified_transaction['data']['meta']['other_fees']) ? $verified_transaction['data']['meta']['other_fees'] : null,
                    'status' => 0
                    ]
             );
            //confirm payment here
            if($verified_transaction['data']['amount'] >= $verified_transaction['data']['meta']['amount_payable'])
            {
                //log the payment here
                LogPayment::complete($verified_transaction);
                // update transcript fee payment
                TranscriptFeePayment::where('transcript_request_id',$verified_transaction['data']['meta']['transcript_request_id'])
                                      ->update([
                                        'status' => FeePaymentStatus::Paid->value,
                                      ]);
                // update transcript request
                $transcriptRequest = TranscriptRequest::with('requester')->where('id', $verified_transaction['data']['meta']['transcript_request_id'])->first();
                if ($transcriptRequest) {
                    $transcriptRequest->update([
                        'payment_status' => true,
                        'amount_paid'=> $verified_transaction['data']['amount'],
                    ]);
                    if ($transcriptRequest->requester) {
                        NotificationDispatcher::sendActivity(
                            $transcriptRequest->requester,
                            'payment_confirmed',
                            'Transcript Payment Confirmed',
                            "Your payment for transcript request {$transcriptRequest->tracking_id} has been verified successfully.",
                            route('portal.requests.show', $transcriptRequest),
                            'Track Request',
                            ['transcript_request_id' => $transcriptRequest->id]
                        );
                    }
                }
                $history->update([
                    'status' => true,
                ]);

                return [
                    'status' => true,
                    'data' =>  $verified_transaction['data']['meta']['transcript_request_id'],
                    'message' => 'Transaction recorded successfully',
                ];

            }else{
                //log the payment here
                LogPayment::complete($verified_transaction);
                // update transcript request
                $amount_payable_left = $verified_transaction['data']['meta']['amount_payable'] - $verified_transaction['data']['amount'];
                $transcript_request = TranscriptRequest::where('id', $verified_transaction['data']['meta']['transcript_request_id'])->first();
                $transcript_request->update([
                        'incomplete_payment' => true,
                        'amount_payable' => $amount_payable_left,
                        'amount_paid'=> $transcript_request->amount_paid + $verified_transaction['data']['amount'],
                    ]);
                $history->update([
                    'status' => true,
                ]);

                return [
                    'status' => true,
                    'data' =>  $verified_transaction['data']['meta']['transcript_request_id'],
                    'message' => 'Transaction recorded successfully',
                ];

            }

        }
        else{
            //handle failed transaction
            return [
                'status' => false,
                'message' => 'Transaction not recorded successfully',
            ];
        }
    }

    public function get_transaction()
    {
        echo "getting transaction with flutterwave";
    }


}
