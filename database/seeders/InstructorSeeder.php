<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Instructor;

class InstructorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Instructor::create(['nombre' => 'Carlos Trainer']);
        Instructor::create(['nombre' => 'Maria Fitness']);
        Instructor::create(['nombre' => 'Luis Trainer']);
        Instructor::create(['nombre' => 'Ana Fitness']);
    }
}
