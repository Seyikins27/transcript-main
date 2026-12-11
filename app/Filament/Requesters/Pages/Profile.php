<?php

namespace App\Filament\Requesters\Pages;

use App\Models\Country;
use App\Models\DeliveryAddress;
use App\Models\Department;
use App\Models\Profession;
use App\Models\ProfessionalDetail;
use App\Models\ProfessionCategory;
use App\Models\Program;
use App\Models\SchoolDetail;
use App\Models\State;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class Profile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user';

    protected string $view = 'filament.requesters.pages.profile';

    public ?array $data = [];
   
    public static function shouldRegisterNavigation(): bool
    {   
         return false;
    }
       
    public function mount(): void
    {
        $user = auth()->user();

        // 1. School attributes (strip 'id' so it does not overwrite user's id)
        $schoolAttributes = $user->school?->attributesToArray() ?? [];
        unset($schoolAttributes['id']);

        // 2. Delivery addresses: pull from $user->delivery_addresses, NOT $user->school
        // Renames each row's 'phone' to 'delivery_phone' to avoid any conflict with the user's top-level 'phone'
        $deliveryAddresses = $user->delivery_addresses?->map(function ($address) {
            return [
                'id' => $address->id,
                'country_id' => $address->country_id,
                'state_id' => $address->state_id,
                'city' => $address->city,
                'delivery_phone' => $address->phone, // <-- maps the DB phone to the repeater's delivery_phone field
                'postal' => $address->postal,
                'address' => $address->address,
                'additional_information' => $address->additional_information,
            ];
        })->toArray() ?? [];

        // 3. Professional attributes (strip 'id' to avoid overwriting user's id)
        $professionalAttributes = $user->professional?->attributesToArray() ?? [];
        unset($professionalAttributes['id']);

        // 4. Fill schema
        $this->schema->fill([
            ...$user->attributesToArray(),        
            ...$schoolAttributes,
            'delivery_addresses' => $deliveryAddresses,
            ...$professionalAttributes,
        ]);
    }

    public function schema(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
              Wizard::make([
                Step::make('Personal Information')->schema([
                           Section::make()->description(function(){
                                if(auth()->user()->profile_status == false) 
                                {
                                    return 'Complete your profile to proceed!, Thank you';
                                }else{
                                    return 'Edit your profile';
                                }
                                
                            })
                            ->schema([
                                TextInput::make('matric_number')->disabled(),
                                TextInput::make('first_name')->required(),
                                TextInput::make('last_name')->required(),
                                TextInput::make('middle_name'),
                                TextInput::make('email')->disabled(),
                                TextInput::make('phone')->minLength(10)->maxLength(15)->required(),
                                Textarea::make('current_address')->required(),
                                Select::make('country_of_residence')
                                       ->searchable()
                                       ->label('Choose your Country of Residence')
                                       ->options(Country::pluck('name','id'))
                                       ->required(),
                                Select::make('residence_state_id')
                                        ->searchable()
                                        ->options(State::pluck('name','id'))
                                        ->label('Residence State')
                                        ->live()
                                        ->required()
                                        ->visible(function(callable $get){
                                           $country_of_residence = Country::where('id',$get('country_of_residence'))->first();
                                           if(!empty($country_of_residence) && $country_of_residence->code == 'NG'){
                                              return true;
                                           }else{
                                              return false;
                                           }
                                }),
                                Select::make('country_of_origin')
                                        ->searchable()
                                        ->label('Choose your Country of Origin')
                                        ->options(Country::pluck('name','id'))
                                        ->required()->live(),
                                Select::make('state_id')->searchable()->options(State::pluck('name','id'))
                                        ->label('Origin State')
                                        ->live()
                                       ->required()
                                       ->visible(function(callable $get){
                                           $country_of_origin = Country::where('id',$get('country_of_origin'))->first();
                                           if(!empty($country_of_origin) && $country_of_origin->code == 'NG'){
                                              return true;
                                           }else{
                                              return false;
                                           }
                                }),
                                // TextInput::make('new_password')->password()->revealable()->live()
                                //                 ->visible(function(callable $get){
        
                                //                         if(auth()->user()->profile_status == false){
                                //                             return false;
                                //                         }else{
                                //                             return true;
                                //                         }
                                //                 }),
                                // TextInput::make('confirm_password')->password()->revealable()->required()->live()
                                //         ->visible(function(callable $get){
                                //             if($get('new_password')){
                                //                     if(auth()->user()->profile_status == false){
                                //                         return false;
                                //                     }else{
                                //                         return true;
                                //                     }
                                //             }
                                //         }),
        
                        ])->columns(2)->columnSpanFull(),
                    
                  ])->afterValidation(function ($livewire){
                        // $this->validate();
                        if(auth()->user()->profile_status == false)
                        {
                            auth()->user()->update([
                                'matric_number' => $this->data['matric_number'],
                                'first_name' => $this->data['first_name'],
                                'last_name' => $this->data['last_name'],
                                'email' => $this->data['email'],
                                'state_id' => isset($this->data['state_id']) ? $this->data['state_id'] : null,
                                'residence_state_id' => isset($this->data['residence_state_id']) ? $this->data['residence_state_id'] : null,
                                'current_address' => $this->data['current_address'],
                                'country_of_residence' => $this->data['country_of_residence'],
                                'country_of_origin' => $this->data['country_of_origin'],
                                'phone' => $this->data['phone'],
                                // 'profile_status'=>true,
                            ]);
                        
                               Notification::make()
                                        ->title('Profile save successfully!, contniue with school information settings')
                                        ->success()
                                        ->send();
                
                            
                        }
                        else{
                            auth()->user()->update([
                                'matric_number' => $this->data['matric_number'],
                                'first_name' => $this->data['first_name'],
                                'last_name' => $this->data['last_name'],
                                'email' => $this->data['email'],
                                'state_id' => isset($this->data['state_id']) ? $this->data['state_id'] : null,
                                'residence_state_id' => isset($this->data['residence_state_id']) ? $this->data['residence_state_id'] : null,
                                'current_address' => $this->data['current_address'],
                                'country_of_residence' => $this->data['country_of_residence'],
                                'country_of_origin' => $this->data['country_of_origin'],
                                'phone' => $this->data['phone'],
                        ]);   
                            Notification::make()
                            ->title('Profile updated Successfully!')
                            ->success()
                            ->send();
                        }
                }),

                Step::make('School Information')->schema([
                    Section::make()
                            ->description(function(){
                                if(auth()->user()->profile_status == false) 
                                    {
                                    return 'Complete your school information to proceed!, Thank you';
                                    }else{
                                        return 'Edit Your school information';
                                    }
                            })->schema([

                                Select::make('department')->options(Department::pluck('name','code'))->required()->searchable()->live(),
                                Select::make('program_id')
                                        ->options(function(callable $get){
                                            return Program::where(['active'=>1])->pluck('name','id');
                                        })
                                        ->label('Select Progam')
                                        ->searchable()
                                        ->required()
                                        ->live()
                                        ->visible(function(callable $get){
                                            if($get('department')){
                                                return true;
                                            }
                                        })
                                        ->preload()->searchable(),
                                Toggle::make('graduation_status')->label('Have you graduated?')->live(),
                                DatePicker::make('graduation_year')
                                            ->maxDate(now())
                                            ->native(false)
                                            ->visible(function(callable $get){
                                                if($get('graduation_status') == true){
                                                    return true;
                                                }else{
                                                    return false;
                                                }
                                            })
                                            ->required(),
                                            
                            ])->columnSpanFull()
                             
                        ])->afterValidation(function ($livewire){
                            if(empty(auth()->user()->school)){
                                SchoolDetail::create([
                                   'requester_id'=>auth()->user()->id,
                                   'program_id'=>$this->data['program_id'],
                                   'graduation_status'=>$this->data['graduation_status'],
                                   'graduation_year'=>$this->data['graduation_year'],
                                   'department'=>$this->data['department']
                                ]);
                            }else{
                                SchoolDetail::updateOrCreate([],[
                                    'requester_id'=>auth()->user()->id,
                                    'program_id'=>$this->data['program_id'],
                                    'graduation_status'=>$this->data['graduation_status'],
                                    'graduation_year'=>$this->data['graduation_year'],
                                    'department'=>$this->data['department']
                                 ]);
                            }

                            Notification::make()
                            ->title('School Information Saved Successfully!')
                            ->success()
                            ->send();
                 }),

                //  Step::make('Delivery Information')->schema([
                //       Section::make()
                //             ->description(function(){
                //                 if(auth()->user()->profile_status == false) 
                //                     {
                //                     return 'Complete your delivery information to proceed!, Thank you';
                //                     }else{
                //                         return 'Edit your delivery information';
                //                     }
                //             })->schema([

                //                 Repeater::make('delivery_addresses')
                //                         ->schema([
                //                             Select::make('country_id')
                //                                 ->label('Country')
                //                                 ->options(Country::pluck('name','id'))
                //                                 ->required()
                //                                 ->searchable()
                //                                 ->live(),
                //                             Select::make('state_id')
                //                                 ->label('Country')
                //                                 ->required()
                //                                 ->searchable()
                //                                 ->live()
                //                                 ->options(function(callable $get){
                //                                     return State::pluck('name','id');
                //                                 })
                //                                 ->visible(function(callable $get){
                //                                     $country = Country::where('id',$get('country_id'))->first();
                //                                     if(!empty($country) && $country->code == 'NG'){
                //                                         return true;
                //                                     }
                //                                     else{
                //                                         return false;
                //                                     }
                //                                 }),
                //                             TextInput::make('city')->required(),
                //                             TextInput::make('delivery_phone')
                //                                     ->numeric()
                //                                     ->minLength(10)
                //                                     ->maxLength(15)   
                //                                     ->label('Phone Number')
                //                                     ->required(),
                //                             TextInput::make('postal')
                //                                     ->numeric()
                //                                     ->label('Postal Code')
                //                                     ->required(),
                //                             RichEditor::make('address')
                //                                     ->required()
                //                                     ->columnSpanFull(),
                //                             RichEditor::make('additional_information')
                //                                     ->required()
                //                                     ->columnSpanFull(),
                //                             ])->minItems(1)->maxItems(1)->columnSpanFull()->columns(2),
                                            
                //             ])->columnSpanFull()

                          
                             
                //         ])->afterValidation(function ($livewire) {
                //                     $addresses = collect($this->data['delivery_addresses'] ?? [])
                //                         ->filter()
                //                         ->map(function ($item) {
                //                             // Helper function to safely stringify values
                //                             $toString = function ($val) {
                //                                 if (is_null($val)) {
                //                                     return null;
                //                                 }
                //                                 return is_array($val) ? json_encode($val) : (string) $val;
                //                             };

                //                             return [
                //                                 'id' => $item['id'] ?? null,
                //                                 'requester_id' => auth()->id(),
                //                                 'country_id' => $item['country_id'] ?? null,
                //                                 'state_id' => !empty($item['state_id']) ? (int) $item['state_id'] : null,
                //                                 'city' => $toString($item['city'] ?? null),
                //                                 'phone' => $toString($item['delivery_phone'] ?? null),
                //                                 'postal' => $toString($item['postal'] ?? null),
                //                                 'address' => $toString($item['address'] ?? null),
                //                                 'additional_information' => $toString($item['additional_information'] ?? null),
                //                             ];
                //                         });

                //                     // 1. Delete rows removed from repeater
                //                     $keptIds = $addresses->pluck('id')->filter()->toArray();
                //                     auth()->user()->delivery_addresses()->whereNotIn('id', $keptIds)->delete();

                //                     // 2. Update or create records
                //                     foreach ($addresses as $addressData) {
                //                         $id = $addressData['id'];
                //                         unset($addressData['id']);

                //                         if ($id) {
                //                             DeliveryAddress::where('id', $id)->update($addressData);
                //                         } else {
                //                             DeliveryAddress::create($addressData);
                //                         }
                //                     }

                //                     Notification::make()
                //                         ->title('Delivery information saved successfully!')
                //                         ->success()
                //                         ->send();
                //                 }),

                Step::make('Professional Information')->schema([
                             Section::make()
                                    ->description(function(){
                                    if(auth()->user()->profile_status == false) 
                                        {
                                        return 'Complete your Professional Information to Proceed!, Thank you';
                                        }else{
                                            return 'Edit Your Professional Information';
                                        }
                                })->schema([
                                    Select::make('profession_category_id')
                                        ->label('Profession Category')
                                        ->options(ProfessionCategory::where('active', true)->pluck('name', 'id'))
                                        ->searchable()
                                        ->live()
                                        ->afterStateUpdated(fn (callable $set) => $set('profession_id', null))
                                        ->required(),

                                    Select::make('profession_id')
                                            ->label('Specific Profession')
                                            ->options(function (callable $get) {
                                                $categoryId = $get('profession_category_id');

                                                if (! $categoryId) {
                                                    return [];
                                                }
                                                return Profession::where('profession_category_id', $categoryId)
                                                    ->where('active', true)
                                                    ->pluck('name', 'id');
                                            })
                                            ->searchable()
                                            ->disabled(fn (callable $get) => empty($get('profession_category_id')))
                                            ->  required(),
                                    Textarea::make('office_address')
                                            ->label('Office Address (Optional)')
                                            ->hint('Enter your office address or place of work')
                                            ->placeholder('Enter office address'),
                                    TextInput::make('designation')
                                            ->label('Designation (Optional)')
                                            ->placeholder('CEO,Manger...'),
                                    Actions::make([
                                        Action::make('profile_edit')
                                            ->icon('heroicon-m-check-badge')
                                            ->color('primary')
                                            ->label(function(){
                                               if(auth()->user()->profile_status == false){
                                                 return 'Complete Profile';
                                               }else{
                                                 return 'Update Profile';
                                               }
                                            })
                                            ->action(function() {
                                                $this->validate();
                                                if(empty(auth()->user()->professional)){
                                                     ProfessionalDetail::create([
                                                        'requester_id'=>auth()->user()->id,
                                                        'profession_category_id'=>$this->data['profession_category_id'],
                                                        'profession_id'=>$this->data['profession_id'],
                                                        'office_address'=>$this->data['office_address'],
                                                        'designation'=>$this->data['designation']
                                                   ]);
                                                }else{
                                                    ProfessionalDetail::updateOrCreate([],[
                                                        'requester_id'=>auth()->user()->id,
                                                        'profession_category_id'=>$this->data['profession_category_id'],
                                                        'profession_id'=>$this->data['profession_id'],
                                                        'office_address'=>$this->data['office_address'],
                                                        'designation'=>$this->data['designation']
                                                   ]);
                                                }
                                                auth()->user()->update(['profile_status'=> 1]);
                                                Notification::make()
                                                            ->title(function(){
                                                                    if(auth()->user()->profile_status == false){
                                                                        return 'successfully!, you have completed your profile settings';
                                                                    }else{
                                                                        return 'Professional information saved successfully!';
                                                                    }
                                                                })
                                                            ->success()
                                                            ->send();
                                                return redirect('requesters');        
                                            }),
                                    ])
                              ])->columnSpanFull()
                        
               ]),

            ])->startOnStep(function(){
                if(auth()->user()->phone == null)
                {  
                    return 1;
                }
                elseif(empty(auth()->user()->school))
                {
                    return 2;
                }
                elseif(!empty(auth()->user()->school))
                {
                    return 3;
                }
                // elseif(!empty(auth()->user()->school) && auth()->user()->delivery_addresses->count() == 0)
                // {
                //     return 3;
                // }
                // elseif(auth()->user()->delivery_addresses->count() > 0)
                // {
                //    return 3;
                // }
            }),
            
        ]);
    }
 

    

    public function submit()
    {

        auth()->user()->update(['profile_status'=> 1]);
        Notification::make()
                    ->title('Profile Information Completed Successfully!')
                    ->success()
                    ->send();
        

    }
}
