<?php

namespace Database\Seeders;
use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
           $departments =  $companies = Company::all();

        foreach ($companies as $company) {
        $company->departments()->createMany([
                ['name' => 'Human Resources', ],
                ['name' => 'Finance', ],
                ['name' => 'IT', ],
                ['name' => 'Marketing', ],
                ['name' => 'Sales', ],
            ]);
        }

         foreach ($departments as $department){
            switch ($department->name) {
                case 'Human Resources':
                    $designations = ['HR Manager', 'Recruiter', 'HR Coordinator'];
                    break;
                case 'Finance':
                    $designations = ['Finance Manager', 'Accountant', 'Financial Analyst'];
                    break;
                case 'IT':
                    $designations = ['IT Manager', 'Software Developer', 'System Administrator'];
                    break;
                case 'Marketing':
                    $designations = ['Marketing Manager', 'Content Strategist', 'SEO Specialist'];
                    break;
                case 'Sales':
                    $designations = ['Sales Manager', 'Sales Executive', 'Account Manager'];
                    break;
                default:
                    $designations = [];
                    break;
            }
            foreach ($designations as $designation) {
                $department->designations()->create(['name' => $designation]);
            }
         }
    }
}
