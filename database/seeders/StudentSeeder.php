<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'full_name' => 'Ana Silva',
                'date_of_birth' => '2002-03-14',
                'email' => 'ana.silva@example.com',
                'phone' => '912345678',
                'course' => 'Computer Science',
                'student_number' => '20240001',
            ],
            [
                'full_name' => 'Bruno Costa',
                'date_of_birth' => '2001-07-22',
                'email' => 'bruno.costa@example.com',
                'phone' => '923456789',
                'course' => 'Computer Science',
                'student_number' => '20240002',
            ],
            [
                'full_name' => 'Carla Mendes',
                'date_of_birth' => '2003-01-09',
                'email' => 'carla.mendes@example.com',
                'phone' => '934567890',
                'course' => 'Design',
                'student_number' => '20240003',
            ],
            [
                'full_name' => 'Diogo Ferreira',
                'date_of_birth' => '2000-11-30',
                'email' => 'diogo.ferreira@example.com',
                'phone' => '965678901',
                'course' => 'Engineering',
                'student_number' => '20240004',
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}