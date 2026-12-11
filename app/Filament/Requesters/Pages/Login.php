<?php

namespace App\Filament\Requesters\Pages;


use Filament\Schemas\Schema;
use Filament\Schemas\Components\Component;
use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class Login extends \Filament\Auth\Pages\Login
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    // protected static string $view = 'filament.requesters.pages.login';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // $this->getEmailFormComponent(), 
                $this->getMatricFormComponent(), 
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
            ]);
           
    }

    protected function getMatricFormComponent(): Component 
    {
        return TextInput::make('matric_number')->label('Matric Number')->required()
                        ->autocomplete()
                        ->autofocus()
                        ->extraInputAttributes(['tabindex' => 1]);
    } 

    protected function getCredentialsFromFormData(array $data): array
    {

        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            throw ValidationException::withMessages([
                'email' => __('filament::login.messages.throttled', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]),
            ]);
        }

        $login_type = filter_var($data['matric_number'], FILTER_VALIDATE_EMAIL ) ? 'matric_number' : 'matric_number';
 
        return [
             $login_type => $data['matric_number'],
            'password'  => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    { 
        Notification::make()
                    ->title('Failed')
                    ->body('These credentials do not match our records.')
                    ->danger()
                    ->send();
        throw ValidationException::withMessages([
            'matric_number' => __('filament-panels::pages/auth/login.messages.failed'),
        ]);
    }
}
