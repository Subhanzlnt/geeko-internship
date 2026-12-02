<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Logbook;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class LogbookDualSignatureTest extends TestCase
{
    public function test_create_page_shows_dual_signature_pads_notes_and_preserves_placeholders(): void
    {
        $intern = User::where('role', 'intern')->first();
        $this->assertNotNull($intern);

        $response = $this->actingAs($intern)->get('/logbooks/create');

        $response->assertStatus(200);
        // Verify dual signature pads & optional notes field
        $response->assertSee('Tanda Tangan Customer Service (CS)');
        $response->assertSee('Tanda Tangan Teknisi');
        $response->assertSee('signature-pad-cs');
        $response->assertSee('signature-pad-tech');
        $response->assertSee('name="notes"', false);
        // Verify user's existing placeholders remain intact
        $response->assertSee('GKUK000001');
        $response->assertSee('Windows Blue Screen, Cleaning, Keyboard rusak');
    }

    public function test_logbook_auto_approves_saves_optional_notes_and_only_admin_can_delete(): void
    {
        $intern = User::where('role', 'intern')->first();
        $admin = User::where('role', 'admin')->first();
        $mentor = User::where('role', 'mentor')->first();
        $this->assertNotNull($intern);
        $this->assertNotNull($admin);

        $category = JobCategory::with('jobdesks')->first();
        $jobdesk = $category?->jobdesks->first();

        // Tiny valid 1x1 transparent PNG data URI
        $pngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        $response = $this->actingAs($intern)->post('/logbooks', [
            'log_date' => date('Y-m-d'),
            'repair_code' => 'TEST-DUAL-TTD-001',
            'description' => 'Pengujian dual tanda tangan CS dan Teknisi',
            'cs_name' => 'CS Test',
            'technician_name' => 'Teknisi Test',
            'jenis_job' => $category ? $category->id : 'Servis',
            'job_id' => $jobdesk ? $jobdesk->id : 'Cleaning',
            'signature' => $pngBase64,
            'signature_technician' => $pngBase64,
            'notes' => 'Unit selesai dicek bersama teknisi cabang.',
        ]);

        $response->assertRedirect('/logbooks');

        $logbook = Logbook::where('repair_code', 'TEST-DUAL-TTD-001')->latest('id')->first();
        $this->assertNotNull($logbook);
        // Status column has been removed from logbooks table
        $this->assertFalse(Schema::hasColumn('logbooks', 'status'));
        $this->assertEquals('Unit selesai dicek bersama teknisi cabang.', $logbook->mentor_feedback);
        $this->assertNotNull($logbook->signature_intern);
        $this->assertNotNull($logbook->signature_mentor);
        $this->assertTrue(Storage::disk('public')->exists($logbook->signature_intern));
        $this->assertTrue(Storage::disk('public')->exists($logbook->signature_mentor));

        $sigCsPath = $logbook->signature_intern;
        $sigTechPath = $logbook->signature_mentor;

        // Verify detail page displays both signatures & optional note, without delete button for intern
        $showIntern = $this->actingAs($intern)->get("/logbooks/{$logbook->id}");
        $showIntern->assertStatus(200);
        $showIntern->assertSee('Tanda Tangan Customer Service (CS)');
        $showIntern->assertSee('Tanda Tangan Teknisi');
        $showIntern->assertSee('Unit selesai dicek bersama teknisi cabang.');
        $showIntern->assertDontSee('Yakin ingin menghapus logbook ini?');

        // Verify dashboards & monitoring render cleanly without logbook status
        $this->actingAs($admin)->get('/dashboard')->assertStatus(200)->assertSee('Total Logbook Siswa');
        $this->actingAs($intern)->get('/dashboard')->assertStatus(200)->assertSee('Total Poin Siswa');
        if ($mentor) {
            $this->actingAs($mentor)->get('/pembimbing/monitoring')->assertStatus(200);
        }

        // Intern & Mentor CANNOT delete logbook (403)
        $this->actingAs($intern)->delete("/logbooks/{$logbook->id}")->assertStatus(403);
        if ($mentor) {
            $this->actingAs($mentor)->delete("/logbooks/{$logbook->id}")->assertStatus(403);
        }

        // Admin CAN see delete button and delete logbook (plus cleans up files)
        $indexAdmin = $this->actingAs($admin)->get('/logbooks');
        $indexAdmin->assertStatus(200);
        $indexAdmin->assertSee('Hapus Logbook');

        $delRes = $this->actingAs($admin)->delete("/logbooks/{$logbook->id}");
        $delRes->assertRedirect('/logbooks');

        $this->assertDatabaseMissing('logbooks', ['id' => $logbook->id]);
        $this->assertFalse(Storage::disk('public')->exists($sigCsPath));
        $this->assertFalse(Storage::disk('public')->exists($sigTechPath));
    }
}
