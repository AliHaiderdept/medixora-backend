<?php

namespace Database\Seeders;

use App\Models\Service;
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
        User::query()->updateOrCreate(
            ['email' => 'admin@medixora.com'],
            [
                'name' => 'Admin User',
                'password' => '123456',
                'role' => 'Admin',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@medixora.com'],
            [
                'name' => 'Dr. Sarah Bennett',
                'password' => '123456',
                'role' => 'Staff/Provider',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@medixora.com'],
            [
                'name' => 'Customer Demo',
                'password' => '123456',
                'role' => 'Customer',
            ]
        );

        $services = [
            ['title' => 'Cardiology', 'description' => 'Heart and vascular specialist consultations.', 'duration' => 30, 'status' => 'active'],
            ['title' => 'Neurology', 'description' => 'Brain and nervous system medical care.', 'duration' => 45, 'status' => 'active'],
            ['title' => 'Pediatrics', 'description' => 'Child and infant focused clinical services.', 'duration' => 30, 'status' => 'active'],
            ['title' => 'Orthopedics', 'description' => 'Bone, joint and mobility treatment.', 'duration' => 40, 'status' => 'active'],
            ['title' => 'General Medicine', 'description' => 'Primary care and routine checkups.', 'duration' => 20, 'status' => 'active'],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}
