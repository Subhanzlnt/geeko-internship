<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobCategory;
use App\Models\Jobdesk;
use App\Models\CustomerService;
use App\Models\Technician;
use App\Models\Building;
use Illuminate\Support\Facades\File;

class GeekoMasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 0. Seed Cabang Geeko (Buildings)
        $branches = [
            [
                'id' => 4,
                'code' => 'GKP/2017',
                'name' => 'Pusat Unesa Ketintang',
                'address' => 'Jl. Ketintang No. 165, 01(Depan Kampus UNESA), Ketintang - Surabaya',
                'phone' => '081234567890',
                'latitude' => -7.31174600,
                'longitude' => 112.72877500,
                'radius_meters' => 150,
            ],
            [
                'id' => 5,
                'code' => 'GKGLI/2015',
                'name' => 'Cabang Its Gebang Lor',
                'address' => 'Jl. Gebang Lor No. 83, 01, Gebang Putih, Sukolilo - Surabaya 60117',
                'phone' => '081234567891',
                'latitude' => -7.28424200,
                'longitude' => 112.79374100,
                'radius_meters' => 150,
            ],
            [
                'id' => 6,
                'code' => 'GULW/2022',
                'name' => 'Cabang Unesa Wiyung',
                'address' => 'Jl. Raya Menganti Babatan No. 3 Wiyung - Surabaya',
                'phone' => '081234567892',
                'latitude' => -7.30823400,
                'longitude' => 112.69532800,
                'radius_meters' => 150,
            ],
            [
                'id' => 7,
                'code' => 'GCU/2023',
                'name' => 'Cabang Unair Dharmahusada',
                'address' => 'Royal Dharmahusada, Blok EE Jl. Mulyorejo Barat 225 Mulyorejo - Surabaya',
                'phone' => '081234567893',
                'latitude' => -7.26854100,
                'longitude' => 112.78451200,
                'radius_meters' => 150,
            ],
            [
                'id' => 11,
                'code' => 'GKR',
                'name' => 'Cabang UPN Jatim',
                'address' => 'Jl. Medokan Ayu No.26, Medokan Ayu, Kec. Rungkut, Surabaya, Jawa Timur 60295',
                'phone' => '081234567894',
                'latitude' => -7.33214500,
                'longitude' => 112.79124500,
                'radius_meters' => 150,
            ],
            [
                'id' => 12,
                'code' => 'GKRK',
                'name' => 'Cabang Keputih',
                'address' => 'Jl. Arief Rahman Hakim No.30, Keputih, Kec. Sukolilo, Surabaya, Jawa Timur 60111',
                'phone' => '081234567895',
                'latitude' => -7.29123400,
                'longitude' => 112.79812300,
                'radius_meters' => 150,
            ],
        ];

        foreach ($branches as $branch) {
            Building::updateOrCreate(['id' => $branch['id']], $branch);
        }
        $jsonPath = __DIR__ . '/data/geeko_master_data.json';
        if (!File::exists($jsonPath)) {
            $this->command->error("Master data file not found at: {$jsonPath}");
            return;
        }

        $data = json_decode(File::get($jsonPath), true);

        // 1. Seed Jenis Job (Categories)
        $categoryMap = []; // id_jenis in legacy -> id in new DB
        foreach ($data['jenis_job'] as $item) {
            $cat = JobCategory::updateOrCreate(
                ['id' => (int) $item['id_jenis']],
                [
                    'name' => $item['name_jenis'],
                    'status' => $item['status'] ?? null,
                ]
            );
            $categoryMap[$item['id_jenis']] = $cat->id;
        }

        // 2. Seed Jobs (Jobdesk)
        foreach ($data['job'] as $item) {
            $catId = (int) $item['jenis_id'];
            if (isset($categoryMap[$catId])) {
                Jobdesk::updateOrCreate(
                    ['id' => (int) $item['job_id']],
                    [
                        'job_category_id' => $categoryMap[$catId],
                        'name' => $item['job_name'],
                        'points' => (int) ($item['job_point'] ?? 0),
                    ]
                );
            }
        }

        // 3. Seed Customer Service
        foreach ($data['cs'] as $item) {
            CustomerService::updateOrCreate(
                ['id' => (int) $item['cs_id']],
                [
                    'name' => $item['cs_name'],
                    'branch_id' => $item['cabang_name'] ?? null,
                    'phone' => $item['nope'] ?? null,
                ]
            );
        }

        // 4. Seed Teknisi
        foreach ($data['teknisi'] as $item) {
            Technician::updateOrCreate(
                ['id' => (int) $item['teknisi_id']],
                [
                    'name' => $item['teknisi_name'],
                    'division' => $item['devisi'] ?? null,
                    'branch_id' => $item['cabang_name'] ?? null,
                    'phone' => $item['nope'] ?? null,
                ]
            );
        }

        $this->command->info("Master data seeded successfully: 14 categories, 67 jobs, 15 CS, 17 technicians.");
    }
}
