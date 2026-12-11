<?php

namespace App\Filament\Resources\TranscriptRequestResource\Pages;

use App\Enums\RoleEnum;
use App\Models\User;
use Filament\Actions;
use App\Models\CourierAgent;
use App\Models\TranscriptType;
use App\Models\TranscriptRequest;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\TranscriptRequestResource;

class CreateTranscriptRequest extends CreateRecord
{
    protected static string $resource = TranscriptRequestResource::class;
    protected static bool $canCreateAnother = false;
    public $handler_status = null;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            //$this->getCreateFormAction(),
           
        ];
    }


    protected function beforeFill(): void
    {
        if(!isset(auth()->user()->school))
        {
            redirect()->intended('requesters/profile');
        }
        // Runs before the form fields are populated with their default values.
    }
    

    protected function handleRecordCreation(array $data): Model
    {
        $transcript = TranscriptType::findOrFail($data['transcript_type_id']);
        $trackingId = 'TRF-' . substr((string) auth()->user()->matric_number, -4) . '-' . date('ymdhi') . uniqid();

        if (($data['delivery_method'] ?? null) == 2 && ! empty($data['courier'])) {
            $courier_agent = CourierAgent::where('courier_id', $data['courier'])->first();
            if ($courier_agent) {
                $data['courier_agent_id'] = $courier_agent->id;
            }
        }
        $data['amount_payable'] = $transcript->price;
        $data['tracking_id'] = $trackingId;
        $data['requester_id'] = auth()->user()->id;

        // Auto Assign tasks
        $handlers = User::where(['role' => RoleEnum::Handler->value, 'active' => true])->get();
        $tasks_assigned = [];

        if ($handlers->count() == 0) {
            $none_active_handlers = User::where(['role' => RoleEnum::Handler->value, 'active' => false])->get();
            if ($none_active_handlers->isNotEmpty()) {
                $data['handler'] = $none_active_handlers->random()->id;
            }
        } else {
            foreach ($handlers as $handler) {
                $requests = TranscriptRequest::where(['handler' => $handler->id, 'status' => 0])->count();
                $tasks_assigned[$handler->id] = $requests;
            }

            $get_min_value = min($tasks_assigned);
            $job_frequencies = array_count_values($tasks_assigned);

            if ($job_frequencies[$get_min_value] > 1) {
                $duplicate_value = array_diff_assoc($tasks_assigned, array_unique($tasks_assigned));
                $get_all_duplicates = array_intersect($tasks_assigned, $duplicate_value);
                $data['handler'] = array_rand($get_all_duplicates);
            } else {
                foreach ($tasks_assigned as $key => $value) {
                    if ($get_min_value == $value) {
                        $data['handler'] = $key;
                    }
                }
            }
        }

        return static::getModel()::create($data);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Transcript Request Made Successfully';
    }

}
