<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str ;
use App\Models\Monitor ;
use App\Models\Delivery ;

use App\Models\User ;
use App\Models\Area ;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Delivery>
 */
class DeliveryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $customer =User::where('type','customer')->get() ; 
        
        return [
            'uuid'=>Str::uuid() ,
            'area_id'=>$this->faker->randomElement(Area::all())['id'],		
            'user_id'=>$this->faker->randomElement($customer)['id'],	
            'monitor_id'=>$this->faker->randomElement(Monitor::all())['id'],	
        ];
    }
}
