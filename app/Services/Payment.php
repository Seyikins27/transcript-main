<?php

namespace App\Services;

use App\Models\CredoPaymentHistory;
use App\Models\PaymentHistory;
use App\Models\TranscriptRequest;
use Exception;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

  class Payment
  {
      
    private $amount=0;

    private $amount_to_be_paid=0;

    public $data_items;

    public $transcript_id;

    public $credo_history_id;

    public $credo_ref;

    public $credo_message;

    public $currency;

    public $debited_amount;

    public $transaction_fee;

    public $settlement_amount;

    public $payment_method_type;

    public $transaction_date;

    public $transaction_meta_data;

    public $customer_details;

    public function __construct($transcript_id)
    {
        $this->transcript_id=$transcript_id;
    }

    public function process()
    {
       $payment_service=new PaymentService;
       $payment_data=[ 
            "amount"=>$this->amount_to_be_paid*100,
            "bearer"=>0,
            "callbackUrl"=>route('payment_callback'),
            "channels"=>["card", "bank"],
            "currency"=>"NGN",
            "customerFirstName"=>$this->customer_details->first_name,
            "customerLastName"=>$this->customer_details->last_name,
            "customerPhoneNumber"=>$this->customer_details->phone,
            "email"=>$this->customer_details->email,
            "metadata"=>[
                "transcript_id"=>$this->transcript_id,
                "customFields"=>[["variable_name"=>"matric_number", "value"=>$this->customer_details->matric, "display_name"=>"Matric Number"],
            ["variable_name"=>"name", "value"=>$this->customer_details->name, "display_name"=>"Customer Full Name"]]
            ],
            "reference"=>"crpym_".str()->random(5),
       ];
       $payment_process=$payment_service->initializePayment($payment_data);
       //dd($payment_process);
       if($payment_process==null)
       {
         return back()->withErrors('Unable to process payment : Client Error');
       }
       else
       {
        if($payment_process!=null && $payment_process['status']=="200")
        {  
            $this->create_local_transaction_record();
            return redirect()->away($payment_process['data']['authorizationUrl']);
        }
        elseif($payment_process!=null && $payment_process['status']=="400"){
            Notification::make()->title('Failed')->body('Unable to process payment : Client Error : '.$payment_process['message'])->danger()->send();
        }
        elseif($payment_process!=null && $payment_process['status']=="500"){
            Notification::make()->title('Failed')->body('Unable to process payment: Server Error : '.$payment_process['message'])->danger()->send();
        }
        else
        {
            Notification::make()->title('Failed')->body('Unable to process payment: Payment gateway unreachable')->danger()->send();
        }
       }
    } 

    public function save_transactions($credo_transaction)
    {
        try{
           
            $credo_transaction_data=$credo_transaction['data'];
            if($credo_transaction_data!=null)
            {
                DB::beginTransaction();
                $this->credo_ref=$credo_transaction_data['transRef'];
                $this->amount=$credo_transaction_data['transAmount'];
                $this->debited_amount=$credo_transaction_data['debitedAmount'];
                $this->transaction_fee=$credo_transaction_data['transFeeAmount'];
                $this->settlement_amount=$credo_transaction_data['settlementAmount'];
                $this->transaction_date=$credo_transaction_data['transactionDate'];
                $this->currency=$credo_transaction_data['currencyCode'];
                $this->transaction_meta_data=$credo_transaction_data;
                $this->credo_message=$credo_transaction['message'];
                $this->credo_transaction_record();
                $this->update_local_transaction_record();
                // dd([
                //     'amount'=>$this->amount,
                //     'to_be_paid'=>$this->amount_to_be_paid
                // ]);
                if($this->amount >=$this->amount_to_be_paid)
                {
                    $transcript_request=TranscriptRequest::findOrFail($this->transcript_id);
                    $transcript_request->update([
                        'transaction_reference'=>$credo_transaction_data['transRef'],
                        'amount_payable'=>$this->amount_to_be_paid,
                        'amount_paid'=>$credo_transaction_data['transAmount'],
                        'payment_date'=>$credo_transaction_data['transactionDate'],
                        'payment_status'=>1,
                    ]);
                }
                DB::commit();
            }
        }
        catch(Exception $e)
        {
            DB::rollback();
            throw new Exception('Error saving transaction locally : '.$e->getMessage());
        }
       
    }

    public function customer_info($data)
    {
        $this->customer_details=$data;
        return $this;
    }

    public function items($data=[])
    {
       $this->data_items=$data;
       foreach($data as $item=>$price)
       {
           $price=floatval($price);
           $this->amount_to_be_paid+=$price;
       }
       return $this;
    }

    public function update_local_transaction_record()
    {
        $payable_record=PaymentHistory::where('transcript_request_id',$this->transcript_id)->get();
        $transaction_complete=false;
        if($payable_record!=null && $payable_record->count()>=1)
        {
           $full_payment=$this->amount;
           $amount_left=$full_payment;
           foreach($payable_record as $record)
           {
              if($amount_left>$record->amount_to_be_paid)
              {
                $transaction_complete=true;
                $amount_to_be_paid=$record->amount_to_be_paid;
                 $record->update([
                    'transaction_reference'=>$this->credo_ref,
                    'amount_paid'=>$amount_to_be_paid,
                    'transaction_date'=>$this->transaction_date,
                    'transaction_complete'=>$transaction_complete,
                 ]);
                 $amount_left-=$amount_to_be_paid;
              }
              else
              {
                $amount_to_be_paid=$record->amount_to_be_paid;
                 $record->update([
                    'transaction_reference'=>$this->credo_ref,
                    'amount_paid'=>$amount_left,
                    'transaction_date'=>$this->transaction_date,
                    'transaction_complete'=>$transaction_complete,
                 ]);
              }
              $this->amount_to_be_paid+=$record->amount_to_be_paid;
           }
        }
        else
        {
          throw new Exception("No existing record for payable items");
        }
       
    }

   public function create_local_transaction_record()
   {
      
       if(!isset($this->data_items) || empty($this->data_items))
       {
          throw new Exception("No Payabale items are available");
       }
       $transaction_complete=false;
       foreach($this->data_items as $key=>$value)
       {
           if($key=="transcript")
           {
            $exists=PaymentHistory::where([ 'transcript_request_id'=>$this->transcript_id, 'is_transcript_payment'=>true])->first();
            if($exists==null)
            {
                PaymentHistory::create([
                    'transcript_request_id'=>$this->transcript_id,
                    'payment_type_id'=>null,
                    'credo_payment_history_id'=>null,
                    'reference'=>'trns_'.str()->random(5),
                    'is_transcript_payment'=>true,
                    'transaction_reference'=>null,
                    'amount_to_be_paid'=>$value,
                    'amount_paid'=>null,
                    'transaction_date'=>null,
                    'transaction_complete'=>$transaction_complete,
                    'items_meta'=>$this->data_items
                   ]);
            }
              
           }
           elseif($key=="courier")
           {
            $exists=PaymentHistory::where([ 'transcript_request_id'=>$this->transcript_id])->where('reference', 'like', '%cour%')->first();
            if($exists==null)
            {
                PaymentHistory::create([
                    'transcript_request_id'=>$this->transcript_id,
                    'payment_type_id'=>null,
                    'credo_payment_history_id'=>null,
                    'reference'=>'cour_'.str()->random(5),
                    'is_transcript_payment'=>false,
                    'transaction_reference'=>null,
                    'amount_to_be_paid'=>$value,
                    'amount_paid'=>null,
                    'transaction_date'=>null,
                    'transaction_complete'=>$transaction_complete,
                    'items_meta'=>$this->data_items
                ]);
            }
                
           }
           else
           {
            $payment_type=explode(":",$key);
            $exists=PaymentHistory::where([ 'transcript_request_id'=>$this->transcript_id,'payment_type_id'=>$payment_type[1]])->first();
            if($exists==null)
            {
                PaymentHistory::create([
                    'transcript_request_id'=>$this->transcript_id,
                    'payment_type_id'=>$payment_type[1],
                    'credo_payment_history_id'=>null,
                    'reference'=>'paym_'.$payment_type[1].'_'.str()->random(5),
                    'is_transcript_payment'=>false,
                    'transaction_reference'=>null,
                    'amount_to_be_paid'=>$value,
                    'amount_paid'=>null,
                    'transaction_date'=>null,
                    'transaction_complete'=>$transaction_complete,
                    'items_meta'=>$this->data_items
                ]);
            }
           }
       }
       return $this;
   }

   public function credo_transaction_record()
   {
       $credo_payment=CredoPaymentHistory::create([
        'transcript_request_id'=>$this->transcript_id,
        'reference'=>'credo_'.str()->random(5),
        'transRef'=>$this->credo_ref,
        'trans_amount'=>$this->amount,
        'message'=>$this->credo_message,
        'currency'=>$this->currency,
        'debited_amount'=>$this->debited_amount,
        'transaction_fee'=>$this->transaction_fee,
        'settlement_amount'=>$this->settlement_amount,
        'transaction_date'=>$this->transaction_date,
        'payment_method_type'=>$this->payment_method_type,
        'transaction_meta_data'=>$this->transaction_meta_data,
        'status'=>true
       ]);
       $this->credo_history_id=$credo_payment->id;
       return $this;
   }

  }