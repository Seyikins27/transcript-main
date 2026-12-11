<?php

namespace App\Filament\Resources\TranscriptRequestResource\Pages;

use Filament\Actions;
use App\Models\CourierAgent;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\TranscriptRequestResource;

class EditTranscriptRequest extends EditRecord
{
    protected static string $resource = TranscriptRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }

    protected function getSaveFormAction():Action
    {
        return parent::getSaveFormAction()
            ->visible(function (): bool {
                 return false; 
            });
    }

    protected function beforeFill(): void
    {
        //dd("Before Page Load");
        if(!isset(auth()->user()->school))
        {
            redirect()->intended('requesters/profile');
        }
        // Runs before the form fields are populated with their default values.
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if($data['courier_agent_id']!=null)
        {
            $courier_agent = CourierAgent::where('id',$data['courier_agent_id'])->first();
            $data['courier'] = $courier_agent->courier_id; 
        }
        return $data;
    }

    // protected function getFormActions(): array
    // {
    //     return [
    //         $this->getSaveFormAction()->hidden(function($record){
    //         if($record->draft==false)
    //         {
    //             return true;
    //         }
    //       })
    //     ];

    // }
}
