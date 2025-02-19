<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Factories\Work_timeFactory ;
use App\Models\Work_time ;
use Illuminate\Support\Str ;


class Work_timeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Work_time::factory()->count(100)->create();
        $data = ['الاحد','الاثنين','الثلاثاء','الاربعاء','الخميس'] ;
        foreach($data as $d)
        {
            Work_time::create([
              'uuid'=>Str::uuid() ,
                'dateName'=>$d,
                'FromTime'=>9 ,
                'ToTime'=> 2,
            ]);
        }
       
    }
}
