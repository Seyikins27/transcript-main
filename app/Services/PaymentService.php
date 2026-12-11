<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class PaymentService
{
    protected $apiUrl;
    protected $publicApiKey;
    protected $secretApiKey;

    public function __construct()
    {
        if(app()->environment("production"))
        {
            $this->apiUrl = config('payment.credo.api_url');
            $this->publicApiKey = config('payment.credo.public_api_key');
            $this->secretApiKey = config('payment.credo.secret_api_key');
        }
        elseif(app()->environment("local"))
        {
            $this->apiUrl = config('payment.credo.demo_api_url');
            $this->publicApiKey = config('payment.credo.demo_public_api_key');
            $this->secretApiKey = config('payment.credo.demo_secret_api_key');
        }
    }

    public function initializePayment($data)
    {
        try{
            $response=Http::acceptJson()->withHeaders([
                'Authorization' => $this->publicApiKey
            ])->post("{$this->apiUrl}/transaction/initialize",$data);  
            return $response->json();  
        }
        catch(Exception $e)
        {
            return ["status"=>400,"message"=>"Payment Gateway Unreachable"];
        }
    
    }

    public function verifyPaymentStatus($transRef)
    {
        $response = Http::acceptJson()->withHeaders([
            'Authorization' => $this->secretApiKey,
        ])->get("{$this->apiUrl}/transaction/{$transRef}/verify", []);
  
        return $response->json();
    }
}