<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name'    => 'Tech Innovations Ltd',
                'email'   => 'info@techinnovations.com',
                'phone'   => '+1 (555) 012-3456',
                'address' => '123 Silicon Ave, San Jose, CA, USA',
            ],
            [
                'name'    => 'Global Supplies Corp',
                'email'   => 'contact@globalsupplies.com',
                'phone'   => '+1 (555) 234-5678',
                'address' => '456 Commerce St, New York, NY, USA',
            ],
            [
                'name'    => 'Nordic Electronics',
                'email'   => 'hello@nordicelectronics.se',
                'phone'   => '+46 8 123 456',
                'address' => 'Kungsgatan 12, Stockholm, Sweden',
            ],
            [
                'name'    => 'Pacific Hardware Co',
                'email'   => 'sales@pacifichardware.com',
                'phone'   => '+61 2 9000 1234',
                'address' => '789 Market Rd, Sydney, NSW, Australia',
            ],
            [
                'name'    => 'Meridian Parts Inc',
                'email'   => 'support@meridianparts.com',
                'phone'   => '+44 20 7946 0958',
                'address' => '22 Baker Street, London, UK',
            ],
        ];

        foreach ($companies as $data) {
            Company::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}
