<?php

namespace Database\Seeders;

use App\Models\ProgramStudy;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $sadata = ProgramStudy::where('name', 'Sains Data Terapan')
            ->firstOrFail();
        $siber = ProgramStudy::where('name', 'Rekayasa Keamanan Siber')
            ->firstOrFail();
        $robotik = ProgramStudy::where('name', 'AI Robotik')
            ->firstOrFail();

        Student::updateOrCreate(['nim' => '2601001'], [
            'program_study_id' => $sadata->id,
            'name'             => 'Andi Pratama',
            'email'            => 'andi.p@example.test',
            'angkatan'         => 2026,
        ]);

        Student::updateOrCreate(['nim' => '2602001'], [
            'program_study_id' => $siber->id,
            'name'             => 'Budi Santoso',
            'email'            => 'budi@example.test',
            'angkatan'         => 2026,
        ]);

        Student::updateOrCreate(['nim' => '2601002'], [
            'program_study_id' => $sadata->id,
            'name'             => 'Citra Lestari',
            'email'            => 'citra@example.test',
            'angkatan'         => 2025,
        ]);

        Student::updateOrCreate(['nim' => '2603001'], [
            'program_study_id' => $robotik->id,
            'name'             => 'Dina Maharani',
            'email'            => 'dina@example.test',
            'angkatan'         => 2025,
        ]);

        Student::updateOrCreate(['nim' => '2601003'], [
            'program_study_id' => $sadata->id,
            'name'             => 'Eko Saputra',
            'angkatan'         => 2026,
        ]);
    }
}
