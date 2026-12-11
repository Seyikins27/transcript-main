<?php

namespace App\Filament\DevTeam\Resources\ProgramResource\Pages;

use Filament\Actions\Action;
use Filament\Actions;
use App\Models\Program;
use App\Services\AuthService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use App\Filament\DevTeam\Resources\ProgramResource;

class ListPrograms extends ListRecords
{
    protected static string $resource = ProgramResource::class;

    protected function getHeaderActions(): array
    {
        
        return [
           Actions\CreateAction::make(),
           Action::make('programs')
                ->label('Synchronise Programs')
                ->color('secondary')
                ->action(function (AuthService $umisService) {
                    $resp = $umisService->apiAuth($umisService->getUrl());
                    $json = json_decode($resp, true);
                    $token = !empty($json) ? $json['access_token'] : null;
                    //get active semesters
                    // for active programs &where=is_active=true
                    $surl = $umisService->geturl() . "?view=10:0";
                    $resp = $umisService->apiCall($token, $surl, 'read', '{valid:1}');
                    $result = json_decode($resp, true);
                    $arr = !empty($result) ? $result['data'] : null;
                    if($arr != null)
                    {
                        foreach ($arr as $k => $v) {
                            $arr[$k]['code'] = $arr[$k]['majorid'];
                            $arr[$k]['name'] = $arr[$k]['majorname'];
                            $arr[$k]['department_id'] = $arr[$k]['departmentid'];
                            Program::updateOrCreate(['code'=>$arr[$k]['majorid']],[
                                'code'=>$arr[$k]['majorid'],
                                'department_id'=>$arr[$k]['departmentid'],
                                'name'=>$arr[$k]['majorname'],
                        ]);
                            
                        }
                       // Program::upsert($arr, ['code'], ['name']);
                        Notification::make()
                                ->title('Program updated')
                                ->body('Successfully')
                                ->success()
                                ->send();

                    }else{
                        Notification::make()
                                ->title('Program not updated')
                                ->body('Failed')
                                ->danger()
                                ->send();
                    }

                    
                })
        ];
     
    }
}
