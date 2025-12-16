<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create([
            'CourseCode' => 'CS101',
            'CourseTitle' => 'Introduction to Programming',
            'Units' => 3,
            'PrerequisiteID' => null,
        ]);

        Course::create([
            'CourseCode' => 'CS102',
            'CourseTitle' => 'Data Structures',
            'Units' => 3,
            'PrerequisiteID' => 1,
        ]);

        Course::create([
            'CourseCode' => 'CS103',
            'CourseTitle' => 'Database Management',
            'Units' => 4,
            'PrerequisiteID' => 2,
        ]);

        Course::create([
            'CourseCode' => 'CS201',
            'CourseTitle' => 'Web Development',
            'Units' => 3,
            'PrerequisiteID' => 1,
        ]);

        Course::create([
            'CourseCode' => 'CS202',
            'CourseTitle' => 'Software Engineering',
            'Units' => 4,
            'PrerequisiteID' => 2,
        ]);

        Course::create([
            'CourseCode' => 'CS301',
            'CourseTitle' => 'Artificial Intelligence',
            'Units' => 4,
            'PrerequisiteID' => 3,
        ]);
    }
}
