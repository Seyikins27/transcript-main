<?php

namespace App\Filament\DevTeam\Widgets;

use App\Enums\RoleEnum;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class StaffsAvailability extends BaseWidget
{
    protected static ?int $sort = 3;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::where(['role'=>RoleEnum::Handler->value])
             )
            ->columns([
                ToggleColumn::make('availability')->label('Set Handlers Availability'),
                TextColumn::make('status')->label('Status')
                            ->color(function($record){
                                if($record->availability == true){
                                    return "success";
                                }else{
                                    return "danger";
                                }   
                            })
                          ->getStateUsing(function($record){
                              if($record->availability == true){
                                  return "Available";
                              }else{
                                  return "Offline";
                              }
                          }),
            ]);
    }
}
