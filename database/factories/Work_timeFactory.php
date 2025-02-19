<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str ;
use App\Models\Work_time ;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Work_time>
 */
class Work_timeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $data = ['sunday','monday','tuesday','wednesday','thirsday','friday','saturday'] ;
        return [
            'uuid'=>Str::uuid() ,
            'dateName'=>$this->faker->randomElement($data),
            'FromTime'=>$this->faker->time,
            'ToTime'=>$this->faker->time
        ];
    }
}
