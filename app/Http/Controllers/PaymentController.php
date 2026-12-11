<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateway;
use App\Models\TranscriptRequest;
use App\Services\Payment;
use App\Services\Payments\Flutterwave;
use App\Services\PaymentService;
use Exception;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    protected $credoPaymentService;

    public function __construct(PaymentService $credoPaymentService)
    {
        $this->credoPaymentService = $credoPaymentService;
    }

    public function flw_callback(Request $request)
    {
        $user = auth()->guard('requester')->user();
        if(empty($user))
         {
             return redirect('requesters');
         }
        $flutterwave = new Flutterwave(reference: $request->query('tx_ref'), transaction_id: $request->query('transaction_id'));
        // dd($request->query('tx_ref'));
        Session::put('transRef', $request->query('tx_ref'));
        $transaction = $flutterwave->verify();
        if($transaction['status'] == 'success' || isset($transaction['data']['status']) && $transaction['data']['status'] == 'successful'){
            $flutterwave_data = $flutterwave->record_transaction();
            $status = $flutterwave_data['status'] == true ? 'successfull' : 'failed';
            Notification::make()
                ->title('Payment'.$status)
                ->body($flutterwave_data['message'])
                ->success()
                ->send();

            if (session()->pull('payment_origin') === 'portal') {
                return redirect()->route('portal.requests.show', $flutterwave_data['data'])
                    ->with('success', $flutterwave_data['message']);
            }

            return redirect('requesters/transcript-requests/'.$flutterwave_data['data'].'/view');
        }
        else{
            Notification::make()
                ->title('Payment Failed')
                ->body('There was an error processing your payment. Please try again.')
                ->danger()
                ->send();
        }
    }

    public function verify_transaction(Request $request,$transRef)
    {
       try{
            $user = auth()->guard('requester')->user();
            if(empty($user))
            {
                return redirect('requesters');
            }
            Session::put('transRef', $transRef);
            $transaction = (new Flutterwave())->verify($transRef);
            if($transaction['status'] == 'success' || isset($transaction['data']['status']) && $transaction['data']['status'] == 'successful'){
              $flutterwave_data = (new Flutterwave())->record_transaction();
            //   dd($flutterwave_data);
              $status = $flutterwave_data['status'] == true ? 'verified' : 'failed';
              //   dd($flutterwave_data);
              Notification::make()
                    ->title('Transaction '.$status)
                    ->body($flutterwave_data['message'])
                    ->success()
                    ->send();
                if (session()->pull('payment_origin') === 'portal') {
                    return redirect()->route('portal.requests.show', $flutterwave_data['data'])
                        ->with('success', $flutterwave_data['message']);
                }
                return redirect('requesters/transcript-requests/'.$flutterwave_data['data'].'/view');
            }
            else{

                Notification::make()
                    ->title('Verification Failed')
                    ->body('Unable to verify transaction.')
                    ->danger()
                    ->send();
            }

       }
       catch(Exception $e)
       {
           Notification::make()->title('Failed')->body($e->getMessage())->danger()->send();
       }

          return back();

    }
}