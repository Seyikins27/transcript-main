<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        State::create(['name'=>'Abia State']); 
        State::create(['name'=>'Adamawa State']); 
        State::create(['name'=>'Akwa Ibom State']); 
        State::create(['name'=>'Anambra State']); 
        State::create(['name'=>'Bauchi State']); 
        State::create(['name'=>'Bayelsa State']); 
        State::create(['name'=>'Benue State']); 
        State::create(['name'=>'Borno State']); 
        State::create(['name'=>'Cross River State']); 
        State::create(['name'=>'Delta State']); 
        State::create(['name'=>'Ebonyi State']); 
        State::create(['name'=>'Edo State']); 
        State::create(['name'=>'Ekiti State']); 
        State::create(['name'=>'Enugu State']); 
        State::create(['name'=>'FCT']); 
        State::create(['name'=>'Gombe State']); 
        State::create(['name'=>'Imo State']); 
        State::create(['name'=>'Jigawa State']); 
        State::create(['name'=>'Kaduna State']); 
        State::create(['name'=>'Kano State']); 
        State::create(['name'=>'Katsina State']); 
        State::create(['name'=>'Kebbi State']); 
        State::create(['name'=>'Kogi State']); 
        State::create(['name'=>'Kwara State']); 
        State::create(['name'=>'Lagos State']); 
        State::create(['name'=>'Nasarawa State']); 
        State::create(['name'=>'Niger State']); 
        State::create(['name'=>'Ogun State']); 
        State::create(['name'=>'Ondo State']); 
        State::create(['name'=>'Osun State']); 
        State::create(['name'=>'Oyo State']); 
        State::create(['name'=>'Plateau State']); 
        State::create(['name'=>'Rivers State']); 
        State::create(['name'=>'Sokoto State']); 
        State::create(['name'=>'Taraba State']); 
        State::create(['name'=>'Yobe State']); 
        State::create(['name'=>'Zamfara State']); 
    }
}
