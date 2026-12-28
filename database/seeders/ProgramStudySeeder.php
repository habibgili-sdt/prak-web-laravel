<?php

namespace Database\Seeders;

use App\Models\ProgramStudy;
use Illuminate\Database\Seeder;

class ProgramStudySeeder extends Seeder
{
    public function run(): void
    {
        ProgramStudy::updateOrCreate(
            ['name' => 'Sains Data Terapan'],
            ['degree' => 'D4', 'description' => 'Bidang sains data']
        );

        ProgramStudy::updateOrCreate(
            ['name' => 'Rekayasa Keamanan Siber'],
            ['degree' => 'D4', 'description' => 'Bidang keamanan siber']
        );

        ProgramStudy::updateOrCreate(
            ['name' => 'AI Robotik'],
            ['degree' => 'D4', 'description' => 'Bidang AI dan robotika']
        );
    }
}
