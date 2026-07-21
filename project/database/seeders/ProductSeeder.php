<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $ids = Company::orderBy('id')->pluck('id')->toArray();

        $products = [
            ['name' => 'Wireless Mouse X200',       'category' => 'Electronics',  'quantity' => 45,  'description' => 'Ergonomic wireless mouse with 2.4 GHz connectivity and 12-month battery life.',      'company' => 0],
            ['name' => 'Mechanical Keyboard Pro',   'category' => 'Electronics',  'quantity' => 22,  'description' => 'Tactile mechanical keyboard with per-key RGB backlight and anti-ghosting.',            'company' => 0],
            ['name' => 'Noise Cancelling Headset',  'category' => 'Audio',        'quantity' => 9,   'description' => 'Over-ear headset with active noise cancellation and 30-hour battery.',                 'company' => 0],
            ['name' => 'Webcam HD 1080p',            'category' => 'Electronics',  'quantity' => 0,   'description' => 'Full HD webcam with built-in stereo noise-cancellation microphone.',                  'company' => 0],
            ['name' => 'USB-C Hub 7-in-1',          'category' => 'Accessories',  'quantity' => 60,  'description' => '7-port USB-C hub with 4K HDMI, 100W PD pass-through and SD card reader.',            'company' => 1],
            ['name' => 'Laptop Stand Aluminum',     'category' => 'Accessories',  'quantity' => 38,  'description' => 'Adjustable aluminium laptop stand, supports laptops up to 17 inches.',                'company' => 1],
            ['name' => 'Desk Lamp LED',              'category' => 'Office',       'quantity' => 54,  'description' => 'Dimmable LED desk lamp with 5 colour temperatures and built-in USB-A charging port.', 'company' => 1],
            ['name' => 'HDMI Cable 2m',              'category' => 'Cables',       'quantity' => 120, 'description' => 'High-speed HDMI 2.0 cable supporting 4K@60Hz, 2 metres.',                            'company' => 1],
            ['name' => 'LED Monitor 27"',            'category' => 'Displays',     'quantity' => 12,  'description' => '27-inch IPS panel, 2560×1440, 144 Hz refresh rate.',                                 'company' => 2],
            ['name' => 'External SSD 1TB',          'category' => 'Storage',      'quantity' => 17,  'description' => 'Portable NVMe SSD, USB 3.2 Gen 2, read speed up to 1050 MB/s.',                     'company' => 2],
            ['name' => 'Ergonomic Chair Cushion',   'category' => 'Office',       'quantity' => 31,  'description' => 'Dual-layer memory foam seat cushion with non-slip bottom.',                           'company' => 3],
            ['name' => 'Power Strip 6-Port',        'category' => 'Accessories',  'quantity' => 0,   'description' => '6-outlet surge-protected power strip with dual USB-A charging ports.',               'company' => 4],
        ];

        foreach ($products as $p) {
            $companyId = $ids[$p['company']] ?? $ids[0];
            Product::updateOrCreate(
                ['name' => $p['name']],
                [
                    'category'    => $p['category'],
                    'quantity'    => $p['quantity'],
                    'description' => $p['description'],
                    'company_id'  => $companyId,
                ]
            );
        }
    }
}
