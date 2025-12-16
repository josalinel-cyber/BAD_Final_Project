<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        Staff::create([
            'FullName' => 'Dr. Alice Johnson',
            'Credentials' => 'Ph.D. in Computer Science',
        ]);

        Staff::create([
            'FullName' => 'Prof. Bob Smith',
            'Credentials' => 'M.S. in Information Technology',
        ]);

        Staff::create([
            'FullName' => 'Dr. Carol White',
            'Credentials' => 'Ph.D. in Software Engineering',
        ]);

        Staff::create([
            'FullName' => 'Prof. David Lee',
            'Credentials' => 'M.S. in Computer Science',
        ]);

        Staff::create([
            'FullName' => 'Dr. Emma Davis',
            'Credentials' => 'Ph.D. in Artificial Intelligence',
        ]);
    }
}
