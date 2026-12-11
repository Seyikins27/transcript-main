<?php

namespace App\Jobs;

use App\Models\NotificationSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\CourierPriceNotification;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendCourierPriceNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    // private $courier_agent_email,$courier_agent_name,$destination_country,$destination_state;

    /**
     * Create a new job instance.
     */
    public function __construct(private $courier_agent_email, private $courier_agent_name, private $destination_country,private $destination_state)
    {
        // $this->courier_agent_email = $courier_agent_email;
        // $this->courier_agent_name = $courier_agent_name;
        // $this->destination_country = $destination_country;
        // $this->destination_state = $destination_state;
        // dd($this->courier_agent_email,$this->courier_agent_name,$this->destination_country,$this->destination_state);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (! NotificationSetting::isEmailEnabled('courier_price_requested')) {
            return;
        }

        Mail::to($this->courier_agent_email)->send(new CourierPriceNotification($this->courier_agent_name,$this->destination_country,$this->destination_state)); 
    }
}
