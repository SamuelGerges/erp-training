<?php

namespace Database\Seeders;

use Erp\Financial\App\Models\ChartOfAccount;
use Erp\Financial\App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $now = now();

        $employees = [
            ['name' => 'Ahmed Ali',     'email' => 'ahmed@example.com',  'gender' => 'male'],
            ['name' => 'Sara Mohamed',  'email' => 'sara@example.com',   'gender' => 'female'],
            ['name' => 'Omar Hassan',   'email' => 'omar@example.com',   'gender' => 'male'],
            ['name' => 'Mona Khaled',   'email' => 'mona@example.com',   'gender' => 'female'],
            ['name' => 'Youssef Adel',  'email' => 'youssef@example.com','gender' => 'male'],
            ['name' => 'Laila Samir',   'email' => 'laila@example.com',  'gender' => 'female'],
            ['name' => 'Mostafa Nabil', 'email' => 'mostafa@example.com','gender' => 'male'],
            ['name' => 'Nour Ibrahim',  'email' => 'nour@example.com',   'gender' => 'female'],
            ['name' => 'Karim Fathy',   'email' => 'karim@example.com',  'gender' => 'male'],
            ['name' => 'Hana Tarek',    'email' => 'hana@example.com',   'gender' => 'female'],
        ];

        // add timestamps (because insert() won't auto add them)
        $employees = collect($employees)->map(function ($employee) use ($now) {
            $employee['created_at'] = $now;
            $employee['updated_at'] = $now;
            return $employee;
        })->toArray();


        Employee::query()->truncate();

        Employee::query()->insert($employees);
    }
}
