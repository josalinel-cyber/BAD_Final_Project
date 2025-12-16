<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RegistrationLog;
use Carbon\Carbon;

class RegistrationLogSeeder extends Seeder
{
    public function run(): void
    {
        RegistrationLog::create([
            'RegistrationID' => 1,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(30),
            'PerformedBy' => 1,
            'Notes' => 'Student registered for CS101 Fall 2025',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 1,
            'Action' => 'Approved',
            'ActionTimestamp' => Carbon::now()->subDays(29),
            'PerformedBy' => 1,
            'Notes' => 'Approved by Dr. Alice Johnson',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 2,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(25),
            'PerformedBy' => 1,
            'Notes' => 'Student registered for CS201 Spring 2026',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 3,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(28),
            'PerformedBy' => 2,
            'Notes' => 'Student registered for CS101 Fall 2025',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 4,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(5),
            'PerformedBy' => 2,
            'Notes' => 'Student registered for CS102 Fall 2025',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 5,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(20),
            'PerformedBy' => 2,
            'Notes' => 'Student registered for CS102 Fall 2025',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 5,
            'Action' => 'Approved',
            'ActionTimestamp' => Carbon::now()->subDays(20),
            'PerformedBy' => 2,
            'Notes' => 'Approved by Prof. Bob Smith',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 6,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(20),
            'PerformedBy' => 3,
            'Notes' => 'Student registered for CS103 Fall 2025',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 8,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(10),
            'PerformedBy' => 4,
            'Notes' => 'Student applied for CS201 Spring 2026',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 8,
            'Action' => 'Rejected',
            'ActionTimestamp' => Carbon::now()->subDays(9),
            'PerformedBy' => 4,
            'Notes' => 'Rejected due to prerequisite not completed',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 9,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(18),
            'PerformedBy' => 3,
            'Notes' => 'Student registered for CS103 Fall 2025',
        ]);

        RegistrationLog::create([
            'RegistrationID' => 10,
            'Action' => 'Created',
            'ActionTimestamp' => Carbon::now()->subDays(12),
            'PerformedBy' => 5,
            'Notes' => 'Senior student registered for CS301 Spring 2026',
        ]);
    }
}
