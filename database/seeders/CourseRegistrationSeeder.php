<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseRegistration;
use Carbon\Carbon;

class CourseRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        CourseRegistration::create([
            'StudentID' => 1,
            'SectionID' => 1,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(30),
            'ApprovedBy' => 1,
            'Remarks' => 'Good standing student',
        ]);

        CourseRegistration::create([
            'StudentID' => 1,
            'SectionID' => 5,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(25),
            'ApprovedBy' => 1,
            'Remarks' => null,
        ]);

        CourseRegistration::create([
            'StudentID' => 2,
            'SectionID' => 1,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(28),
            'ApprovedBy' => 2,
            'Remarks' => null,
        ]);

        CourseRegistration::create([
            'StudentID' => 2,
            'SectionID' => 3,
            'Status' => 'Pending',
            'DateRegistered' => Carbon::now()->subDays(5),
            'ApprovedBy' => null,
            'Remarks' => 'Waiting for advisor approval',
        ]);

        CourseRegistration::create([
            'StudentID' => 3,
            'SectionID' => 3,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(20),
            'ApprovedBy' => 2,
            'Remarks' => null,
        ]);

        CourseRegistration::create([
            'StudentID' => 3,
            'SectionID' => 4,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(20),
            'ApprovedBy' => 3,
            'Remarks' => null,
        ]);

        CourseRegistration::create([
            'StudentID' => 4,
            'SectionID' => 2,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(15),
            'ApprovedBy' => 1,
            'Remarks' => null,
        ]);

        CourseRegistration::create([
            'StudentID' => 4,
            'SectionID' => 5,
            'Status' => 'Rejected',
            'DateRegistered' => Carbon::now()->subDays(10),
            'ApprovedBy' => 4,
            'Remarks' => 'Prerequisite not met',
        ]);

        CourseRegistration::create([
            'StudentID' => 5,
            'SectionID' => 4,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(18),
            'ApprovedBy' => 3,
            'Remarks' => null,
        ]);

        CourseRegistration::create([
            'StudentID' => 5,
            'SectionID' => 6,
            'Status' => 'Approved',
            'DateRegistered' => Carbon::now()->subDays(12),
            'ApprovedBy' => 5,
            'Remarks' => 'Senior student',
        ]);
    }
}
