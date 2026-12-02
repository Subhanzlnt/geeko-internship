<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\School;
use App\Models\InternProfile;

class MentorInternScopeTest extends TestCase
{
    public function test_mentor_only_sees_students_from_their_own_institution_and_cannot_create_interns(): void
    {
        $schoolA = School::create(['name' => 'Universitas Test Alpha', 'type' => 'Universitas']);
        $schoolB = School::create(['name' => 'SMK Test Beta', 'type' => 'SMK']);

        $mentorA = User::create([
            'name' => 'Mentor Alpha',
            'email' => 'mentor.alpha.scope@test.com',
            'role' => 'mentor',
            'school_id' => $schoolA->id,
            'password' => bcrypt('password'),
        ]);

        $internA = User::create([
            'name' => 'Mahasiswa Alpha Unik',
            'email' => 'mhs.alpha.scope@test.com',
            'role' => 'intern',
            'password' => bcrypt('password'),
        ]);
        $profileA = InternProfile::create([
            'user_id' => $internA->id,
            'intern_code' => 'TEST-ALP-01',
            'school_id' => $schoolA->id,
        ]);

        $internB = User::create([
            'name' => 'Siswa Beta Unik',
            'email' => 'siswa.beta.scope@test.com',
            'role' => 'intern',
            'password' => bcrypt('password'),
        ]);
        $profileB = InternProfile::create([
            'user_id' => $internB->id,
            'intern_code' => 'TEST-BET-01',
            'school_id' => $schoolB->id,
        ]);

        try {
            // 1. Mentor A on /interns sees ONLY Intern A, NOT Intern B, and NO "Tambah Siswa Magang" button
            $resIndex = $this->actingAs($mentorA)->get('/interns');
            $resIndex->assertStatus(200);
            $resIndex->assertSee('Mahasiswa Alpha Unik');
            $resIndex->assertDontSee('Siswa Beta Unik');
            $resIndex->assertDontSee('Tambah Siswa Magang');
            $resIndex->assertDontSee('Atur Penempatan Cabang');

            // 2. Mentor A CANNOT access create, store, edit, update, destroy
            $this->actingAs($mentorA)->get('/interns/create')->assertStatus(403);
            $this->actingAs($mentorA)->post('/interns', [])->assertStatus(403);
            $this->actingAs($mentorA)->get("/interns/{$internA->id}/edit")->assertStatus(403);
            $this->actingAs($mentorA)->delete("/interns/{$internA->id}")->assertStatus(403);

            // 3. Mentor A CAN view detail of Intern A (same institution), CANNOT view Intern B (other institution)
            $resShowA = $this->actingAs($mentorA)->get("/interns/{$internA->id}");
            $resShowA->assertStatus(200);
            $resShowA->assertSee('Mahasiswa Alpha Unik');
            $resShowA->assertDontSee('Edit Data Siswa');

            $this->actingAs($mentorA)->get("/interns/{$internB->id}")->assertStatus(403);

            // 4. Admin CAN still access /interns/create and sees "Tambah Siswa Magang"
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($admin);
            $resAdmin = $this->actingAs($admin)->get('/interns');
            $resAdmin->assertStatus(200);
            $resAdmin->assertSee('Tambah Siswa Magang');
            $this->actingAs($admin)->get('/interns/create')->assertStatus(200);
        } finally {
            // Cleanup test records so DB remains completely untouched
            $profileA->delete();
            $profileB->delete();
            $internA->delete();
            $internB->delete();
            $mentorA->delete();
            $schoolA->delete();
            $schoolB->delete();
        }
    }
}
