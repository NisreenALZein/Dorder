<?php

namespace Database\Factories;
use App\Models\Area ;
use App\Models\City ;
use Illuminate\Support\Str ;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Area>
 */
class AreaFactory extends Factory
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
            'title'=>$this->faker->city,	
            'city_id'=>$this->faker->randomElement(City::all())['id'],	
   
       
        ];
    }
}
