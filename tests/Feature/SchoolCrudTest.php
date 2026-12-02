<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\School;
use App\Models\InternProfile;

class SchoolCrudTest extends TestCase
{
    protected function getAdmin()
    {
        return User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    }

    protected function getIntern()
    {
        return User::where('role', 'intern')->first() ?? User::factory()->create(['role' => 'intern']);
    }

    public function test_admin_can_view_schools_index(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/admin/schools');

        $response->assertStatus(200);
        $response->assertSee('Master Data Sekolah & Universitas');
    }

    public function test_admin_can_view_create_school_page(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/admin/schools/create');

        $response->assertStatus(200);
        $response->assertSee('Tambah Instansi (Sekolah / Kampus)');
    }

    public function test_admin_can_store_new_school_and_university(): void
    {
        $admin = $this->getAdmin();

        // 1. Create SMK
        $response = $this->actingAs($admin)->post('/admin/schools', [
            'name' => 'SMK Negeri 2 Surabaya',
            'type' => 'SMK',
            'address' => 'Jl. Tentara Genie Pelajar No. 26',
            'phone' => '031-5343708',
            'email' => 'smkn2@surabaya.sch.id',
        ]);

        $response->assertRedirect('/admin/schools');
        $this->assertDatabaseHas('schools', [
            'name' => 'SMK Negeri 2 Surabaya',
            'type' => 'SMK',
            'email' => 'smkn2@surabaya.sch.id',
        ]);

        // 2. Create Universitas
        $response2 = $this->actingAs($admin)->post('/admin/schools', [
            'name' => 'Universitas Airlangga (UNAIR)',
            'type' => 'Universitas',
            'address' => 'Jl. Airlangga No. 4-6, Surabaya',
            'phone' => '031-5914042',
            'email' => 'info@unair.ac.id',
        ]);

        $response2->assertRedirect('/admin/schools');
        $this->assertDatabaseHas('schools', [
            'name' => 'Universitas Airlangga (UNAIR)',
            'type' => 'Universitas',
            'email' => 'info@unair.ac.id',
        ]);

        // Cleanup
        School::where('name', 'SMK Negeri 2 Surabaya')->delete();
        School::where('name', 'Universitas Airlangga (UNAIR)')->delete();
    }

    public function test_admin_can_view_edit_school_page(): void
    {
        $admin = $this->getAdmin();
        $school = School::create([
            'name' => 'Politeknik Elektronika Negeri Surabaya',
            'type' => 'Politeknik',
            'address' => 'Kampus PENS Sukolilo',
            'phone' => '031-5947280',
            'email' => 'pens@pens.ac.id',
        ]);

        $response = $this->actingAs($admin)->get("/admin/schools/{$school->id}/edit");

        $response->assertStatus(200);
        $response->assertSee($school->name);
        $response->assertSee('Politeknik');

        $school->delete();
    }

    public function test_admin_can_update_school(): void
    {
        $admin = $this->getAdmin();
        $school = School::create([
            'name' => 'SMA Negeri 5 Surabaya',
            'type' => 'SMA / MA',
            'address' => 'Jl. Kusuma Bangsa No. 21',
            'phone' => '031-5343542',
        ]);

        $response = $this->actingAs($admin)->put("/admin/schools/{$school->id}", [
            'name' => 'SMA Negeri 5 Surabaya (Unggulan)',
            'type' => 'SMA / MA',
            'address' => 'Jl. Kusuma Bangsa No. 21 Surabaya',
            'phone' => '031-5343542',
            'email' => 'sman5@surabaya.sch.id',
        ]);

        $response->assertRedirect('/admin/schools');
        $this->assertDatabaseHas('schools', [
            'id' => $school->id,
            'name' => 'SMA Negeri 5 Surabaya (Unggulan)',
            'email' => 'sman5@surabaya.sch.id',
        ]);

        $school->delete();
    }

    public function test_admin_can_delete_school_and_disassociate_relations(): void
    {
        $admin = $this->getAdmin();
        $school = School::create([
            'name' => 'Sekolah Sementara to Delete',
            'type' => 'SMK',
        ]);

        // Associate an intern profile and a mentor user to this school
        $internUser = User::create([
            'name' => 'Siswa Test School',
            'email' => 'siswa.test.school@example.com',
            'role' => 'intern',
            'password' => bcrypt('password'),
        ]);

        $internProfile = InternProfile::create([
            'user_id' => $internUser->id,
            'intern_code' => 'TEST-SCH-01',
            'school_id' => $school->id,
        ]);

        $mentorUser = User::create([
            'name' => 'Mentor Test School',
            'email' => 'mentor.test.school@example.com',
            'role' => 'mentor',
            'school_id' => $school->id,
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->delete("/admin/schools/{$school->id}");

        $response->assertRedirect('/admin/schools');
        $this->assertDatabaseMissing('schools', [
            'id' => $school->id,
        ]);

        // Ensure relations were disassociated safely
        $internProfile->refresh();
        $mentorUser->refresh();
        $this->assertNull($internProfile->school_id);
        $this->assertNull($mentorUser->school_id);

        // Cleanup
        $internProfile->delete();
        $internUser->delete();
        $mentorUser->delete();
    }

    public function test_non_admin_cannot_access_schools_crud(): void
    {
        $intern = $this->getIntern();

        $response = $this->actingAs($intern)->get('/admin/schools');
        $response->assertStatus(403);
    }
}
