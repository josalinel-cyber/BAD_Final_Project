<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseSection;

class CourseSectionSeeder extends Seeder
{
    public function run(): void
    {
        CourseSection::create([
            'CourseID' => 1,
            'Term' => 'Fall 2025',
            'Capacity' => 30,
            'EnrolledCount' => 25,
            'ScheduleID' => 101,
            'InstructorID' => 1,
        ]);

        CourseSection::create([
            'CourseID' => 1,
            'Term' => 'Spring 2026',
            'Capacity' => 30,
            'EnrolledCount' => 28,
            'ScheduleID' => 102,
            'InstructorID' => 2,
        ]);

        CourseSection::create([
            'CourseID' => 2,
            'Term' => 'Fall 2025',
            'Capacity' => 25,
            'EnrolledCount' => 20,
            'ScheduleID' => 103,
            'InstructorID' => 2,
        ]);

        CourseSection::create([
            'CourseID' => 3,
            'Term' => 'Fall 2025',
            'Capacity' => 20,
            'EnrolledCount' => 18,
            'ScheduleID' => 104,
            'InstructorID' => 3,
        ]);

        CourseSection::create([
            'CourseID' => 4,
            'Term' => 'Spring 2026',
            'Capacity' => 30,
            'EnrolledCount' => 22,
            'ScheduleID' => 105,
            'InstructorID' => 4,
        ]);

        CourseSection::create([
            'CourseID' => 5,
            'Term' => 'Fall 2025',
            'Capacity' => 25,
            'EnrolledCount' => 15,
            'ScheduleID' => 106,
            'InstructorID' => 5,
        ]);

        CourseSection::create([
            'CourseID' => 6,
            'Term' => 'Spring 2026',
            'Capacity' => 20,
            'EnrolledCount' => 10,
            'ScheduleID' => 107,
            'InstructorID' => 5,
        ]);
    }
}
