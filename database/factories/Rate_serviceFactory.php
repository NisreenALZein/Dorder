<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str ;
use App\Models\Rate_service ;
use App\Models\User ;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rate_service>
 */
class Rate_serviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid'=>Str::uuid() ,
            'user_id'=>$this->faker->randomElement(User::where('type','customer')->get())['id'],	
            'rate'=>$this->faker->numberBetween(1,5),
            'review'=>$this->faker->text,
            'services_id'=>$this->faker->numberBetween(1,100),
            
        ];
    }
}
