<?php

namespace App\Filament\Registry\Pages;

use Filament\Schemas\Components\Section;
use App\Enums\RecordsOfficerType;
use App\Enums\RoleEnum;
use App\GenderEnum;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;

class Profile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.registry.pages.profile';

    public $role,$gender,$active,$phone,$email,$first_name,$last_name,$mddle_name,$new_password,$confirm_password,$availability;

    public static function shouldRegisterNavigation(): bool
    { 
        return false;
    }

    public function mount(): void
    {
 
        $this->form->fill(array_merge(
            auth()->user()->attributesToArray(),
            )
       );
    }

    protected function getFormSchema():array
    {
        return ([
            Section::make()->description('Edit Your Profile')
                    ->schema([
                        TextInput::make('first_name')->required(),
                        TextInput::make('last_name')->required(),
                        TextInput::make('middle_name'),
                        TextInput::make('email')->required()->disabled(),
                        Select::make('role')->options(RoleEnum::class)->label('Role Assigned')->disabled(),
                        Select::make('records_officer_type')->options(RecordsOfficerType::class)->label('Records Officer Profile')->placeholder('Not Assigned')->disabled(),
                        Select::make('gender')->options(GenderEnum::class)->required(),
                        Toggle::make('active')->label('Active'),
                        Toggle::make('availability'),
                        Toggle::make('update_pass')->label('Update Password?')->live(),
                        TextInput::make('new_password')->password()->revealable()->live()
                                    ->visible(function(callable $get){
                                                if($get('update_pass') == true){
                                                   return true;
                                                }else{
                                                    return false;
                                                }
                                    }),
                        TextInput::make('confirm_password')->password()->revealable()->required()->live()
                                  ->visible(function(callable $get){
                                      if($get('new_password')){
                                           if(auth()->user()->profile_status == false){
                                               return false;
                                            }else{
                                                return true;
                                            }
                                      }
                                  }),

                ])->columns(2)->columnSpanFull(),
        ]);
    }
 

    

    public function submit()
    {
        $this->validate([
            'confirm_password'  => 'same:new_password',
        ]);

        DB::transaction(function(){

            auth()->user()->update([
                  'first_name' => $this->first_name,
                  'last_name' => $this->last_name,
                  'email' => $this->email,
                  'gender' => $this->gender,
                  'middle_name' => !empty($this->middle_name) ? $this->middle_name : auth()->user()->middle_name,
                  'active' => !empty($this->active) ? $this->active : auth()->user()->active,
                  'password' => !empty($this->new_password) ? $this->new_password :auth()->user()->password,

             ]);

             Notification::make()
                        ->title('Profile updated Successfully!.')
                        ->success()
                        ->send();
        });

        // return redirect('couriers/courier-prices');
        
    }
}
