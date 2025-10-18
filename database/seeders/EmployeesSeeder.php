<?php

namespace Database\Seeders;
use App\Models\Employees;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
use Faker\Factory;

class EmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $faker = Factory::create();
        $companies = Company::all();
        foreach ($companies as  $company){
            foreach($company->departments as $department){
                foreach($department->designations as $designation){
                    for ($i=0; $i < 3; $i++){
                        Employees::create([
                            'designation_id' => $designation->id,
                            'name'=> $faker->name,
                            // 'email'=> $faker->unique()->safeEmail,
                            'phone'=> $faker->phoneNumber,
                            'address'=>$faker->address,
                            // 'date_of_birth'=>$faker->date(),
                            'hire_date'=>$faker->date(),
                            // 'salary'=>$faker->numberBetween(30000,100000),
                        ]);
                    }
                }
            }
        }
    }
}
