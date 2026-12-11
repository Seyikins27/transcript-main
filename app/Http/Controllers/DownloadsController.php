<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloadsController extends Controller
{
     public function download()
     {
         return view('mail.courier-price-notification');
     }

     public function receipt($id)
     {
         $user = auth()->guard('requester')->user();
        if(empty($user))
        {
            return redirect('requesters');
        }
         $record = \App\Models\TranscriptRequest::findOrFail($id);
         abort_unless((int) $record->requester_id === (int) $user->id, 403);
         return view('front.downloads.payment-receipt', compact('record'));
     }
}
