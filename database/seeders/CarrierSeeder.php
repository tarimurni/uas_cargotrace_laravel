<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Specializing strictly in Maritime Sea Freight and Container Lines.
     */
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'Maersk Line',
                'code' => 'MAEU',
                'contact_email' => 'support@maersk.com',
                'contact_phone' => '+62-21-5299-1000',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'Mediterranean Shipping Company (MSC)',
                'code' => 'MSCU',
                'contact_email' => 'id-info@msc.com',
                'contact_phone' => '+62-21-2997-7000',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'CMA CGM Group',
                'code' => 'CMAC',
                'contact_email' => 'dja.customerservice@cma-cgm.com',
                'contact_phone' => '+62-21-2994-2000',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'Evergreen Marine Corporation',
                'code' => 'EGLV',
                'contact_email' => 'biz@evergreen-marine.com',
                'contact_phone' => '+62-21-520-2288',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'Meratus Line',
                'code' => 'MRTS',
                'contact_email' => 'cs@meratusline.com',
                'contact_phone' => '+62-31-329-2288',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'Samudera Indonesia',
                'code' => 'SMDR',
                'contact_email' => 'cs@samudera.id',
                'contact_phone' => '+62-21-5696-2000',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'Ocean Network Express (ONE)',
                'code' => 'ONEY',
                'contact_email' => 'id.cs@one-line.com',
                'contact_phone' => '+62-21-3000-8888',
                'service_type' => 'sea',
                'is_active' => true,
            ],
            [
                'name' => 'Hapag-Lloyd',
                'code' => 'HLCU',
                'contact_email' => 'indonesia@hlag.com',
                'contact_phone' => '+62-21-2927-5000',
                'service_type' => 'sea',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(
                ['code' => $carrier['code']],
                $carrier
            );
        }
    }
}
