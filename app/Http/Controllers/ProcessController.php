<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProcessController extends Controller
{
    public function payment_callback(Request $request)
    {
        dd($request->query());
        $response = Http::acceptJson()->withHeaders([
            'Authorization' => env('CREDO_DEMO_PUBLIC_KEY'),
        ])->get(env('CREDO_DEMO').'/transaction/'.$trans_ref.'/verify', []);
        $response->successful();
        
    }
}
