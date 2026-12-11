<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect(string $provider)
    {
        // dd($provider);
        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {

        $response = Socialite::driver($provider)->user();

        $user = User::firstWhere(['email' => $response->getEmail()]);
        
        if ($user) {
            $user->update([$provider . '_id' => $response->getId()]);
        } else {
            $user_info = json_decode(AuthService::login($response->getEmail(), $response->getId()));
            $user = User::create([
                $provider . '_id' => $response->getId(),
                'first_name'            => $user_info->surname,
                'last_name'           => $user_info->firstname,
                'middle_name'           => $user_info->othernames,
                'email'           => $response->getEmail(),
                'phone' => $user_info->user_profile->phone,
                // 'role_id' => RoleEnum::Unassigned->value
            ]);
        }

        auth()->login($user);

        return redirect()->intended(route('filament.admin.pages.dashboard'));
    }

}
