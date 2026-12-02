<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\School;
use App\Models\Building;
use App\Models\Shift;
use App\Models\InternProfile;
use App\Models\Site;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Site Setting
        Site::create([
            'site_name' => 'PT Geeko Komputer Indonesia',
            'site_phone' => '081234567890',
            'site_email' => 'info@geekokomputer.com',
            'site_address' => 'Jl. Geeko No. 1, Surabaya, Jawa Timur',
            'site_description' => 'Sistem Informasi Absensi & Logbook Magang PT Geeko Komputer Indonesia',
        ]);

        // 2. Default Building (Kantor Pusat Geeko)
        $building = Building::create([
            'name' => 'Kantor Pusat PT Geeko',
            'address' => 'Jl. Geeko No. 1, Surabaya',
            'latitude' => -7.31174600,
            'longitude' => 112.72877500,
            'radius_meters' => 150, // 150 meters radius
        ]);

        // 3. Default Shift
        $shift = Shift::create([
            'name' => 'Shift Reguler Magang',
            'time_in' => '08:00:00',
            'time_out' => '17:00:00',
        ]);

        // 4. Default School
        $school = School::create([
            'name' => 'SMK Negeri 1 Surabaya',
            'address' => 'Jl. SMEA No. 4, Surabaya',
            'phone' => '031-8292038',
        ]);

        // 5. Admin User
        $admin = User::create([
            'name' => 'Administrator Geeko',
            'email' => 'admin@geeko.com',
            'phone' => '08111222333',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // 6. Mentor User
        $mentor = User::create([
            'name' => 'Pembimbing Lapangan',
            'email' => 'mentor@geeko.com',
            'phone' => '08222333444',
            'role' => 'mentor',
            'password' => Hash::make('password123'),
        ]);

        // 7. Intern User & Profile
        $intern = User::create([
            'name' => 'Budi Santoso (Siswa Magang)',
            'email' => 'intern@geeko.com',
            'phone' => '08555666777',
            'role' => 'intern',
            'password' => Hash::make('password123'),
        ]);

        InternProfile::create([
            'user_id' => $intern->id,
            'intern_code' => 'GKO-2026-001',
            'school_id' => $school->id,
            'class_name' => 'XII RPL 1',
            'birth_place' => 'Surabaya',
            'birth_date' => '2008-05-15',
            'building_id' => $building->id,
            'shift_id' => $shift->id,
            'status' => 'active',
        ]);

        // 8. Seed Geeko Master Data (Categories, Jobdesks, CS, Technicians)
        $this->call(GeekoMasterDataSeeder::class);
    }
}
