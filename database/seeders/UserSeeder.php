<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Requester;
use App\Models\CourierAgent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(['first_name'=> 'admin',
                      'last_name'=>'Dev',
                      'gender'=>'Male',
                      'email'=>'admin@admin.com',
                      'is_superadmin'=>1,
                      'role'=>1,
                      'password'=>Hash::make('12345678')
                    ]);
                    
        User::create(['first_name'=> 'John',
                      'last_name'=>'Wich',
                      'gender'=>'Male',
                      'email'=>'admin@gmail.com',
                      'role'=>2,
                      'password'=>Hash::make('12345678')
                    ]);

        CourierAgent::create(['first_name'=>'Courier',
                              'last_name'=>'Tester',
                              'email'=>'courier@admin.com',
                              'password'=>Hash::make('12345678')
                            ]);

        Requester::create(['matric_number'=>'12/12345',
                          'first_name'=>'Student',
                          'last_name'=>'Dev',
                          'email'=>'student@admin.com',
                          //  'current_address'=>'Home',
                          // 'phone'=>'124465432456',
                          //  'country_of_origin'=>6,
                          //  'country_of_residence'=>10,
                          //  'state_id'=>28,
                          'password'=>Hash::make('12345678')
                        ]);
    }
}
