<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User ;
use Illuminate\Support\Facades\Hash ;
use Illuminate\Support\Str ;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     /*  User::create([
            'uuid'=>Str::uuid(),
           'name'=>'nisreen_al_zein',
           'email'=>'nisreen@gmail.com',
           'password'=> Hash::make('password'),
           'mobile'=>'6464664',
           'package_id'=>'3',
            'profile_image'=>'jscbjkds',
        'subscription_fees'=>'10',
        'address'=>'fff',
        'notes'=>'jdkvjdk',
        'type'=>'admin',
        'active'=>'1',
        'Expire'=>'2024-08-23',
        'area_id'=>'6'

        ]);*/

        User::factory()->count(100)->create();

    }
}
