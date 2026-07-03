<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'EasyLAB Basic',            'description' => 'Core laboratory information system.',       'default_price' => 25000, 'amc_eligible' => true],
            ['name' => 'EasyLAB Advanced',         'description' => 'Advanced LIS with extended reporting.',      'default_price' => 40000, 'amc_eligible' => true],
            ['name' => 'Pharmacy Module',          'description' => 'Pharmacy billing and inventory add-on.',     'default_price' => 15000, 'amc_eligible' => true],
            ['name' => 'Medonic CBC Integration',  'description' => 'Analyzer integration for Medonic CBC.',      'default_price' => 12000, 'amc_eligible' => true],
            ['name' => 'Billing Module',           'description' => 'Front-desk billing and receipts.',           'default_price' => 10000, 'amc_eligible' => true],
            ['name' => 'Barcode Add-on',           'description' => 'Barcode printing and sample tracking.',      'default_price' => 5000,  'amc_eligible' => false],
        ];

        foreach ($products as $data) {
            Product::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['status' => 'active']),
            );
        }
    }
}
