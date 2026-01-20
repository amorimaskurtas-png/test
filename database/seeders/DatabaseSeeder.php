<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Teacher User
        User::create([
            'name' => 'O\'qituvchi',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'student_id' => null, // Teacher doesn't have student_id
        ]);

        // Create Student record first
        $student = \App\Models\Student::create([
            'student_id' => 'ST001',
            'full_name' => 'Talaba Ismli',
            'group' => 'IT-101',
            'faculty' => 'Informatika',
            'course' => 1,
            'email' => 'student@example.com',
            'phone' => '+998901234567',
        ]);

        // Create Student User with student_id reference
        User::create([
            'name' => 'Talaba',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
            'student_id' => $student->id,
        ]);
    }
}
