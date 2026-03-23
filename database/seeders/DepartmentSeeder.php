<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Cardiology', 'description' => 'Heart and cardiovascular system care.', 'image' => 'cardiology.jpg'],
            ['name' => 'Neurology', 'description' => 'Diagnosis and treatment of nervous system disorders.', 'image' => 'neurology.jpg'],
            ['name' => 'Pediatrics', 'description' => 'Medical care for infants, children, and adolescents.', 'image' => 'pediatrics.jpg'],
            ['name' => 'Orthopedics', 'description' => 'Care for musculoskeletal system issues.', 'image' => 'orthopedics.jpg'],
            ['name' => 'Dermatology', 'description' => 'Diagnosis and treatment of skin disorders.', 'image' => 'dermatology.jpg'],
            ['name' => 'General Surgery', 'description' => 'Surgical treatment of various conditions.', 'image' => 'surgery.jpg'],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
