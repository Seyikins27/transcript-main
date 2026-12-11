<?php

namespace App\Services\Contracts;

use App\Models\PaymentLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log as FacadesLog;

class Log
{
    public static function initialize(array $data, $reference)
    {
        try{
            $payment_log_exists = PaymentLog::where('payment_reference', $reference)->first();
             if($payment_log_exists){
                $payment_log_exists->amount=(int)$data['amount'];
                $payment_log_exists->currency=$data['currency'];
                $payment_log_exists->save();
                return [
                    'status'=>true,
                    'message'=>'Payment log updated successfully',
                ];
            }
            $payment_log_data=[
                'payment_reference'=>$reference,
                'transcript_request_id'=>$data['transcript_request_id'],
                'provider_id'=>$data['payment_provider'],
                'amount'=>$data['amount'],
                'currency'=>$data['currency'],
            ];
            $create_payment_log = PaymentLog::create($payment_log_data);
            return [
                'status'=>true,
                'message'=>'Payment log created successfully',
            ];
        }
        catch(Exception $e){
            FacadesLog::error($e->getMessage());
            return [
                'status'=>false,
                'message'=>$e->getMessage(),
            ];
        }
    }

    public static function complete($data)
    {
       try{
            $payment_log_exists = PaymentLog::where('payment_reference', $data['data']['tx_ref'])->first();
            if($payment_log_exists){
                $payment_log_exists->verified = 1;
                $payment_log_exists->amount_paid = $data['data']['amount'];
                $payment_log_exists->response = $data['message'];
                $payment_log_exists->meta_info = $data['data']['meta'];
                $payment_log_exists->transaction_date = Carbon::parse($data['data']['created_at'])->format('Y-m-d H:i:s');
                $payment_log_exists->save();
                return ['status'=>true, 'message'=>'Payment settled successfully','data'=>$data['data']['tx_ref']];

            }
            return ['status'=>false, 'message'=>'Payment could not be settled','data'=>$data['data']['tx_ref']];
       }
       catch(Exception $e){
           FacadesLog::error($e->getMessage());
            return ['status'=>false,'message'=>$e->getMessage(), 'data'=>null];
        }
    }

    public static function get_payment_log($payment_reference)
    {
        try{
            $payment_log_exists=PaymentLog::where('payment_reference', $payment_reference)->first();
            if($payment_log_exists){
                return ['status'=>true, 'message'=>'Payment log found','data'=>$payment_log_exists];
            }
            return ['status'=>false, 'message'=>'Payment log not found','data'=>null];
        }
        catch(Exception $e){
            FacadesLog::error($e->getMessage());
            return ['status'=>false,'message'=>$e->getMessage(), 'data'=>null];
        }
    }

     
}
