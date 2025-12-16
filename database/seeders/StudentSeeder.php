<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'FirstName' => 'John',
            'LastName' => 'Doe',
            'Email' => 'john.doe@example.com',
            'Prog' => 'Computer Science',
            'YearLevel' => 1,
        ]);

        Student::create([
            'FirstName' => 'Jane',
            'LastName' => 'Smith',
            'Email' => 'jane.smith@example.com',
            'Prog' => 'Information Technology',
            'YearLevel' => 2,
        ]);

        Student::create([
            'FirstName' => 'Michael',
            'LastName' => 'Johnson',
            'Email' => 'michael.johnson@example.com',
            'Prog' => 'Computer Science',
            'YearLevel' => 3,
        ]);

        Student::create([
            'FirstName' => 'Sarah',
            'LastName' => 'Williams',
            'Email' => 'sarah.williams@example.com',
            'Prog' => 'Software Engineering',
            'YearLevel' => 2,
        ]);

        Student::create([
            'FirstName' => 'Robert',
            'LastName' => 'Brown',
            'Email' => 'robert.brown@example.com',
            'Prog' => 'Information Technology',
            'YearLevel' => 4,
        ]);
    }
}
