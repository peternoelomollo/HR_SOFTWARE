<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employees;

class ContractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        foreach (Employees::all() as  $employee){
            $employee->contracts()->create([
                'start_date' => now()->subMonths(rand(1, 12)),
                'rate_type'=>'monthly',
                'designation_id'=> $employee->designation_id,
                'company_id'=> $employee->company_id,
                'rate'=> 500,000,
                
                'salary'=> 500,000,
                'position'=> $employee->designation->name,

                'terms' => 'Standard employment contract terms apply.',
            ]);};

    }
}
