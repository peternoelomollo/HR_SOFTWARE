<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('companies')->insert([
            [
                'name' => 'Acme Corporation',
                'email' => 'info@acme.com',
                'website' => 'https://acme.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Globex Inc.',
                'email' => 'contact@globex.com',
                'website' => 'https://globex.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Initech',
                'email' => 'support@initech.com',
                'website' => 'https://initech.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Umbrella Corp',
                'email' => 'admin@umbrella.com',
                'website' => 'https://umbrella.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    
        
        //    foreach (Company::all() as $company ) {
        //     $company->users()->attach( $id:1 );
        //    }
    


    }
}
