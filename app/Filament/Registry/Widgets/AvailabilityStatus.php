<?php

namespace App\Filament\Registry\Widgets;

use App\Enums\RoleEnum;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class AvailabilityStatus extends BaseWidget
{
     public static function canView(): bool
     {
        return auth()->user()->role == RoleEnum::Handler->value;
     }

    public function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->query(
                User::where('id',auth()->user()->id)
            )
            ->columns([
                // ToggleColumn::make('availability')->label('Set Availability'),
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
