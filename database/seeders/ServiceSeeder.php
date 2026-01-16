<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('services')->insert([
            ['service_id' => 'S001', 'service_name' => 'Eyewear Services', 'description' => 'Frame selection, lens customization, virtual try-on', 'price' => 700.00],
            ['service_id' => 'S002', 'service_name' => 'Prescription Services', 'description' => 'Prescription verification, updates, lens recommendations', 'price' => 150.00],
            ['service_id' => 'S003', 'service_name' => 'Eye Examination and Consultation', 'description' => 'Comprehensive eye check-up and vision assessment', 'price' => 350.00],
            ['service_id' => 'S004', 'service_name' => 'Specialized Eye Care', 'description' => 'Pediatric care, contact lens fitting, management of glaucoma, dry eyes, cataracts', 'price' => 500.00],
            ['service_id' => 'S005', 'service_name' => 'Diagnostic and Imaging Tests', 'description' => 'Retinal imaging, OCT, corneal topography, visual field testing', 'price' => 600.00],
            ['service_id' => 'S006', 'service_name' => 'Optical Products', 'description' => 'Prescription glasses, sunglasses, contact lenses, lens coatings', 'price' => 1200.00],
            ['service_id' => 'S007', 'service_name' => 'Repair and Adjustment', 'description' => 'Frame tightening, lens replacement, minor repairs', 'price' => 550.00],
            ['service_id' => 'S008', 'service_name' => 'Premium & Add-On Services', 'description' => 'Blue-light filtering, anti-glare coatings, lens tinting, LASIK consultation', 'price' => 800.00],
        ]);
    }
}
    