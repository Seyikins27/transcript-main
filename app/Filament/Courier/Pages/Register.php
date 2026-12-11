<?php

namespace App\Filament\Courier\Pages;

use App\Models\Courier;
use Filament\Pages\Page;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class Register extends \Filament\Auth\Pages\Register
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    // protected static string $view = 'filament.courier.pages.register';
    public $first_name,$last_name,$middle_name,$email,$phone,$password,$passwordConfirmation;

    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->components([
                        TextInput::make('first_name')->required(),
                        TextInput::make('last_name')->required(),
                        TextInput::make('middle_name'),
                        TextInput::make('phone')->required(),
                        Textarea::make('address'),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])
               ),
            ];
    }

    protected function handleRegistration(array $data): Model
    {
        // dd($data);
        $user = $this->getUserModel()::create($data);
        Notification::make()
                    ->title('Registered Successfully')
                    ->body('You have successfully Registered to the portal kindly check your email to verify your profile')
                    ->success()
                    ->send();
       return $user;

    }


}
