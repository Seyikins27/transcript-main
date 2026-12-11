<?php

namespace App\Filament\Courier\Pages;

use App\Models\Country;
use App\Models\Courier;
use App\Models\State;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

class UpdateProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user';
    protected string $view = 'filament.courier.pages.update-profile';
    protected static ?int $navigationSort = 4;
    protected static ?int $sort = 2;
    protected static ?string $title = 'User Profile Management';

    public ?array $data = [];

    public static function shouldRegisterNavigation(): bool
    { 
        return false;
    }

    public function mount(): void
    {
        $courierAgent = auth()->guard('courier_agent')->user();

        // Fill through the schema instance matching public function schema()
        $this->schema->fill(
            $courierAgent?->attributesToArray() ?? []
        );
    }

    public function schema(Schema $schema): Schema
    {
        $courierAgent = auth()->guard('courier_agent')->user();

        return $schema
            ->statePath('data')
            ->components([
                Section::make()
                    ->description(function () use ($courierAgent) {
                        return (! $courierAgent?->profile_status) 
                            ? 'Complete your Profile to Proceed!, Thank you' 
                            : 'Edit Your Profile';
                    })
                    ->schema([
                        TextInput::make('first_name')->required(),
                        TextInput::make('last_name')->required(),
                        TextInput::make('email')->required()->disabled(),
                        Select::make('courier_id')
                            ->label('Courier Service')
                            ->required()
                            ->hint(function(callable $get){
                                if($get('courier_id') == null){
                                  return new HtmlString('<span style="color:red;font-weight:semi-bold;"> Contact the Admin to Assign courier service before you can proceed </span>');
                                }
                            })
                            ->disabled()
                            ->options(Courier::where('active', true)->pluck('name', 'id')),
                        TextInput::make('phone')
                            ->numeric()
                            ->minLength(10)
                            ->maxLength(15)
                            ->required(),
                        Select::make('country_id')
                            ->searchable()
                            ->label('Choose your Country of Residence')
                            ->options(Country::pluck('name', 'id'))
                            ->live()
                            ->required(),
                        Select::make('state_id')
                            ->searchable()
                            ->options(State::pluck('name', 'id'))
                            ->label('Residence State')
                            ->live()
                            ->required()
                            ->visible(function (callable $get) {
                                // Corrected from 'country_of_residence' to 'country_id'
                                $country = Country::where('id', $get('country_id'))->first();
                                return !empty($country) && $country->code === 'NG';
                            }),
                        TextInput::make('city')->required()->label('City of Residence'),
                        Textarea::make('address')
                            ->required()
                            ->label('Address of Residence')
                            ->columnSpanFull(),
                        Section::make()->schema([
                            TextInput::make('password')
                                    ->password()
                                    ->revealable()
                                    ->live(),

                            TextInput::make('confirm_password')
                                        ->label('Confirm Password')
                                        ->password()
                                        ->revealable()
                                        ->required(fn (callable $get) => filled($get('password')))
                                        ->rules([
                                            fn (callable $get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                                if ($value !== $get('password')) {
                                                    $fail('The confirmation password does not match the new password.');
                                                }
                                            },
                                        ])
                                        ->visible(fn (callable $get) => filled($get('password'))),
                        ])
                        ->columns(2)
                        ->columnSpanFull()
                        ->visible(fn () => (bool) $courierAgent?->profile_status),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public function submit()
    {
        
        $courierAgent = auth()->guard('courier_agent')->user();
        // $formData = $this->data;
        $formData = $this->schema->getState();
        $updatePayload = [
            'first_name' => $formData['first_name'] ?? null,
            'last_name'  => $formData['last_name'] ?? null,
            'address'    => $formData['address'] ?? null,
            'phone'      => $formData['phone'] ?? null,
            'city'       => $formData['city'] ?? null,
            'country_id' => $formData['country_id'] ?? null,
            'state_id'   => $formData['state_id'] ?? null,
            'password' => $this->data['password'] == null ? $courierAgent->password : Hash::make($this->data['password']),
        ];

        if($courierAgent->profile_status == false)
        {
            $updatePayload['profile_status'] = true;
            $courierAgent->update($updatePayload);
            Notification::make()
                ->title('Profile completed successfully')
                ->success()
                ->send();
            return redirect(filament()->getCurrentPanel()->getPath().'/courier-prices');

        }
        else{
            
            $courierAgent->update($updatePayload);
            Notification::make()
                ->title('Profile updated successfully!')
                ->success()
                ->send();
        }
    }
}