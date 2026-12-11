<?php

namespace App\Filament\DevTeam\Resources\DepartmentResource\Pages;

use Filament\Actions\Action;
use Filament\Actions;
use App\Models\Department;
use App\Services\AuthService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\DevTeam\Resources\DepartmentResource;

class ManageDepartments extends ManageRecords
{
    protected static string $resource = DepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Action::make('departments')
                ->label('Synchronise Departments')
                ->color('secondary')
                ->action(function (AuthService $umisService) {
                    $resp = $umisService->apiAuth($umisService->getUrl());
                    $json = json_decode($resp, true);
                    $token = !empty($json) ? $json['access_token'] : null;
                    $surl = $umisService->geturl() . "?view=20:0";
                    $resp = $umisService->apiCall($token, $surl, 'read', '{valid:1}');
                    $result = json_decode($resp, true);
                    $arr = !empty($result) ? $result['data'] : null;

                    if($arr != null)
                    {
                        foreach ($arr as $k => $v)
                        {
        
                            $arr[$k]['id'] = $arr[$k]['departmentid'];
                            $arr[$k]['name'] = $arr[$k]['departmentname'];
                            $arr[$k]['school_id'] = $arr[$k]['schoolid'];
                            // unset($arr[$k]['keyfield']);
                            // unset($arr[$k]['schoolid']);
                            // unset($arr[$k]['org_id']);
                            // unset($arr[$k]['departmentid']);
                            // unset($arr[$k]['departmentname']);
                            Department::updateOrCreate(['code'=>$arr[$k]['departmentid']],[
                                'code'=>$arr[$k]['departmentid'],
                                'school_id'=>$arr[$k]['schoolid'],
                                'name'=>$arr[$k]['departmentname'],
                        ]);
                        }
                    Notification::make()
                                ->title('Department Updated')
                                ->body('Successfully')
                                ->success()
                                ->send();

                    }else{
                    Notification::make()
                                ->title('Department Not Updated')
                                ->body('No data returned from UMIS')
                                ->danger()
                                ->send(); 
                    }
            })
        ];
    }
}
