<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Schemas\Components\Tabs\Tab;
use App\Enums\RoleEnum;
use App\Models\User;
use Filament\Actions;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(function(){
                if(auth()->user()->is_superadmin == true){
                    return true;
                }
             }),
        ];
    }

    public function getTabs(): array
    {
       if(auth()->user()->role == RoleEnum::DevTeam->value){
          return [
             'Dev Teams' => Tab::make()
                ->icon('heroicon-o-users')
                ->modifyQueryUsing(function(Builder $query){
                    return $query->where(['role'=>RoleEnum::DevTeam->value]);
                })
                ->badge(function(){
                    if (auth()->user()->role == RoleEnum::DevTeam->value)
                    {
                        return User::where(['role'=>RoleEnum::DevTeam->value])->count();
                    }
              }),
              'Admin' => Tab::make()
                ->icon('heroicon-o-users')
                ->modifyQueryUsing(function(Builder $query){
                    return $query->where(['role'=>RoleEnum::Admin->value]);
                 })
                ->badge(function(){
                       return User::where(['role'=>RoleEnum::Admin->value])->count();
                  }),
            'Registry Dispatchers' => Tab::make()
                ->icon('heroicon-o-users')
                ->modifyQueryUsing(function(Builder $query){
                    return $query->where(['role'=>RoleEnum::Dispatcher->value]);
                 })
                ->badge(function(){
                     return User::where(['role'=>RoleEnum::Dispatcher->value])->count();
                 }),
            'Registry Handlers' => Tab::make()
                ->icon('heroicon-o-users')
                ->modifyQueryUsing(function(Builder $query){
                    return $query->where(['role'=>RoleEnum::Handler->value]);
                 })
                ->badge(function(){
                     return User::where(['role'=>RoleEnum::Handler->value])->count();
                 })
            
         ];
       }elseif(auth()->user()->role == RoleEnum::Admin->value){
                return [
                    'Admin' => Tab::make()
                    ->icon('heroicon-o-users')
                    ->modifyQueryUsing(function(Builder $query){
                        return $query->where(['role'=>RoleEnum::Admin->value]);
                        })
                    ->badge(function(){
                            return User::where(['role'=>RoleEnum::Admin->value])->count();
                        }),
                'Registry Dispatchers' => Tab::make()
                    ->icon('heroicon-o-users')
                    ->modifyQueryUsing(function(Builder $query){
                        return $query->where(['role'=>RoleEnum::Dispatcher->value]);
                        })
                    ->badge(function(){
                            return User::where(['role'=>RoleEnum::Dispatcher->value])->count();
                        }),
                'Registry Handlers' => Tab::make()
                    ->icon('heroicon-o-users')
                    ->modifyQueryUsing(function(Builder $query){
                        return $query->where(['role'=>RoleEnum::Handler->value]);
                        })
                    ->badge(function(){
                            return User::where(['role'=>RoleEnum::Handler->value])->count();
                        })
                
                ];

       }

    }

    
}
