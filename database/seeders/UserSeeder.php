<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Alex Rivera',
            'email' => 'alex.rivera@example.com',
            'password' => Hash::make('password'),
            'gender' => 'Male',
            'dob' => '1990-05-15',
            'phone' => '+1 (555) 234-5678',
            'address' => '123 Tech Lane, Austin, TX 78701',
            'employee_id' => 'ST-9421',
            'joining_date' => '2021-01-15',
            'department' => 'Engineering',
            'job_title' => 'Senior Software Engineer',
            'contract_type' => 'Full-time Regular',
            'salary' => 95000,
            'system_role' => 'Admin',
            'workspace_access' => ['Admin Panel'],
            'professional_email' => 'a.rivera@company.com',
        ]);
    }
}
