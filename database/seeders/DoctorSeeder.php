<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $docs = [
            [
                'name' => 'Dr. Nathan Drake',
                'email' => 'nathan@celestia.com',
                'department' => 'Cardiology',
                'specialization' => 'Interventional Cardiology',
                'bio' => 'Dr. Drake is a leading expert in cardiovascular health with over 15 years of experience in minimally invasive procedures.',
                'image' => 'doctors/dr-nathan.jpg', // We might not have this image, but we can set the path
            ],
            [
                'name' => 'Dr. Sarah Bennett',
                'email' => 'sarah@celestia.com',
                'department' => 'Pediatrics',
                'specialization' => 'Pediatric Intensive Care',
                'bio' => 'Dedicated to the well-being of children, Dr. Bennett brings compassion and expertise to every consultation.',
                'image' => 'doctors/dr-sarah.jpg',
            ],
            [
                'name' => 'Dr. Marcus Wei',
                'email' => 'marcus@celestia.com',
                'department' => 'Neurology',
                'specialization' => 'Clinical Neurology',
                'bio' => 'Specializing in complex neurological disorders, Dr. Wei is committed to advancing patient care through research and practice.',
                'image' => 'doctors/dr-marcus.jpg',
            ],
            [
                'name' => 'Dr. Emily Gloom',
                'email' => 'emily@celestia.com',
                'department' => 'Orthopedics',
                'specialization' => 'Orthopedic Surgery',
                'bio' => 'Renowned for her surgical precision, Dr. Gloom helps patients regain mobility and improve their quality of life.',
                'image' => 'doctors/dr-emily.jpg',
            ],
        ];

        foreach ($docs as $docData) {
            // Create User
            $user = \App\Models\User::firstOrCreate(
                ['email' => $docData['email']],
                [
                    'name' => $docData['name'],
                    'password' => bcrypt('password'), // valid password
                    'role' => 'doctor',
                    'email_verified_at' => now(),
                ]
            );

            // Find Department
            $department = \App\Models\Department::where('name', $docData['department'])->first();

            if (! $department) {
                // Fallback if department doesn't exist (though it should from DepartmentSeeder)
                $department = \App\Models\Department::factory()->create(['name' => $docData['department']]);
            }

            // Create Doctor Profile
            Doctor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department_id' => $department->id,
                    'specialization' => $docData['specialization'],
                    'bio' => $docData['bio'],
                    'experience_years' => rand(5, 25),
                ]
            );
        }
    }
}
