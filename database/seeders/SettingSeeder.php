<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Factories\SettingFactory ;
use App\Models\Setting ;
use Illuminate\Support\Str ;


class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'uuid'=>Str::uuid(),
           'WaitingTime'=>15,
           

        ]);
    }
}
