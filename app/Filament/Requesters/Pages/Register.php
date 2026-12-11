<?php

namespace App\Filament\Requesters\Pages;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Actions;
use Filament\Pages\Page;
use App\Models\Requester;
use App\Services\AuthService;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Filament\Support\Enums\Alignment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Actions\Action as FormAction;

class Register extends  \Filament\Auth\Pages\Register
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    // protected static string $view = 'filament.requesters.pages.register';
    public $umis_auth = 0,$auth,$matric_number,$password,$first_name,$last_name,$middle_name,$email,$passwordConfirmation;
    public $verified_user,$api_result_code;
    public $requester_details;

    public function mount(): void
    {
        $this->redirectRoute('requester.register');
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->components([
                        Section::make()->description('Sign-up using UMIS Credentials')->schema([
                             TextInput::make('matric_number')->required()
                                        ->visible(function(){
                                            if($this->umis_auth == 1){
                                                return false;
                                            }else{
                                                return true;
                                        }
                                    }),
                             TextInput::make('password')->password()->revealable()->required()
                                        ->visible(function(){
                                            if($this->umis_auth == 1){
                                                return false;
                                            }else{
                                                return true;
                                        }
                                    }),
                            Actions::make([
                                    FormAction::make('check_umis')
                                        ->icon('heroicon-m-check-badge')
                                        ->color('secondary')
                                        ->label('Check Umis')
                                        ->action(function(AuthService $umis_service) {

                                            $this->validate([
                                                'matric_number'=>'required|unique:requesters',
                                                'password'=>'required'
                                            ]);

                                            $authuser = $this->matric_number;
                                            $authpass = $this->password;
                                            $surl = $umis_service->geturl()."?view=60:0:0&linkdata=".$authuser;
                                            $response = $umis_service->apiAuth($surl,$authuser,$authpass);
                                            $json = json_decode($response);
                                            // check if password and matric number is correct
                                            if(!empty($json->access_token)){
                                                $verify = $umis_service->apiCall($json->access_token, $surl, 'read', '{valid:1}');
                                                $authenticate = json_decode($verify, true);
                                             }else{
                                                $authenticate = null;
                                             }

                                          if($json->ResultCode == 0 && !empty($authenticate)){
                                              $this->umis_auth = 1;
                                              $this->verified_user = $authenticate;
                                              $this->api_result_code = $json->ResultCode;
                                           }else{
                                                Notification::make()
                                                ->title('Failed')
                                                ->body('Wrong Matric Number or Password!,Try again or Register New account Thank you.')
                                                ->danger()
                                                ->send();
                                                // return back();
                                               $this->umis_auth = 2;
                                             }

                                        }),
                                   ])->fullWidth()->visible(function(){
                                        if($this->umis_auth == 1){
                                            return false;
                                        }else{
                                            return true;
                                        }
                                }),

                                ViewField::make('receipt')
                                        ->required()
                                        ->view('filament.forms.components.umis-auth-check')
                                        ->visible(function(){
                                            if($this->umis_auth == 1){
                                                return true;
                                            }else{
                                                return false;
                                           }
                                    }),

                            ])->compact()
                            ->visible(function(){
                                if($this->umis_auth == 2){
                                    return false;
                                }else{
                                    return true;
                                }
                          })->columnSpanFull(), 

                        Section::make()->description('UMIS Sign-up Falied!, Register New Account or Try Again Thank you.')->schema([
                            Actions::make([
                                FormAction::make('umis_try_again')
                                    ->icon('heroicon-m-arrow-path')
                                    ->color('info')
                                    ->label('Try Again')
                                    ->action(function() {
                                        return redirect('requesters/register');
                                    })
                               ]),
                            TextInput::make('first_name')->required(),
                            TextInput::make('last_name')->required(),
                            TextInput::make('middle_name'),
                            TextInput::make('matric_number')->required(),
                            TextInput::make('email')->email()->required(),
                            $this->getPasswordFormComponent(),
                            $this->getPasswordConfirmationFormComponent(),
                          ])->visible(function(){
                                if($this->umis_auth == 2){
                                    return true;
                                }
                            })->columnSpanFull(),
                     ]),

               ),
            ];
    }

    protected function getFormActions(): array
    {
        return [
             FormAction::make('sign_up')
             // ->icon('heroicon-o-paper-airplane')
            ->action('sign_up')
            ->color('primary')
            ->label('Sign up')
            ->visible(function(){
                if($this->umis_auth == 1 || $this->umis_auth == 2)
                return true;
            })

        ];
    }

    public function sign_up(AuthService $umis_service)
    {

          $new_requester = null;
          if($this->api_result_code == 0)
          {
            //$surl = $umis_service->geturl()."?view=60:0:0&where=(studentid='".$this->matric_number."')";
             // $surl = $umis_service->geturl()."?view=60:0:0&linkdata=".$this->matric_number;
            // $resp = $umis_service->apiCall($this->api_token, $surl, 'read', '{valid:1}');
            // $result = json_decode($resp, true);
            //  dd($this->verified_user);
            if(!empty($this->verified_user)){
                    $new_requester = Requester::create([
                        'first_name'=>$this->verified_user['data'][0]['firstname'],
                        'last_name'=>$this->verified_user['data'][0]['surname'],
                        'middle_name'=>$this->verified_user['data'][0]['othernames'],
                        'matric_number'=>$this->verified_user['data'][0]['studentid'],
                        'email'=>$this->verified_user['data'][0]['email'],
                        'password'=>Hash::make($this->password)
                ]);



              }else{
                    Notification::make()
                    ->title('Failed')
                    ->body('Session Expired!, Try again thank you.')
                    ->danger()
                    ->send();
                    return redirect('requesters/register');
              }
           }
          else
          {
               $this->validate(
                [
                   'email'=>'unique:requesters',
                   'matric_number'=>'unique:requesters',
                ],
                [
                    'matric_number.unique'=>'The Matric Number has beeen registered already,sign in to your account or register new account',
                ]
              );

              $new_requester = Requester::create([
                     'first_name'=>$this->first_name,
                     'last_name'=>$this->last_name,
                     'middle_name'=>$this->middle_name,
                     'matric_number'=>$this->matric_number,
                     'email'=>$this->email,
                     'password'=>Hash::make($this->password)
               ]);

          }

           //  $new_user = Requester::where(['matric_number'=>$this->matric_number])->first();
           auth()->guard('requester')->login($new_requester,true);
           Session::regenerate();
           return redirect('requesters');
           // return $this->handleRegistration($this->requester_details);

    }

    // protected function handleRegistration(array $data): Model
    // { 
    //     // dd($data);
    //     // $requester = $this->getUserModel()::create($data);
    //     //     Notification::make()
    //     //     ->title('Registered Successfully')
    //     //     ->body('You have successfully Registered to the portal kindly check your email to verify your profile')
    //     //     ->success()
    //     //     ->send();
    //     // return $requester;
    // }
    
}
