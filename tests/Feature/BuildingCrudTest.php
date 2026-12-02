<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Building;

class BuildingCrudTest extends TestCase
{
    protected function getAdmin()
    {
        return User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_edit_building_page(): void
    {
        $admin = $this->getAdmin();
        $building = Building::first() ?? Building::create([
            'name' => 'Cabang Test',
            'code' => 'TEST-01',
            'latitude' => -7.1,
            'longitude' => 110.1,
            'radius_meters' => 100,
        ]);

        $response = $this->actingAs($admin)->get("/admin/cabang/{$building->id}/edit");
        $response->assertStatus(200);
        $response->assertSee($building->name);
    }

    public function test_admin_can_update_building(): void
    {
        $admin = $this->getAdmin();
        $building = Building::create([
            'name' => 'Cabang Update Test',
            'code' => 'UP-01',
            'latitude' => -7.1,
            'longitude' => 110.1,
            'radius_meters' => 100,
        ]);

        $response = $this->actingAs($admin)->put("/admin/cabang/{$building->id}", [
            'name' => 'Cabang Updated Successfully',
            'code' => 'UP-01-FIXED',
            'address' => 'Jl. Baru No. 12',
            'phone' => '081299998888',
            'latitude' => -7.2,
            'longitude' => 110.2,
            'radius_meters' => 150,
        ]);

        $response->assertRedirect('/admin/cabang');
        $this->assertDatabaseHas('buildings', [
            'id' => $building->id,
            'name' => 'Cabang Updated Successfully',
            'code' => 'UP-01-FIXED',
        ]);

        // Cleanup
        $building->delete();
    }

    public function test_admin_can_delete_building(): void
    {
        $admin = $this->getAdmin();
        $building = Building::create([
            'name' => 'Cabang to Delete',
            'code' => 'DEL-01',
            'latitude' => -7.3,
            'longitude' => 110.3,
            'radius_meters' => 50,
        ]);

        // Add related CS and Technician
        $cs = \App\Models\CustomerService::create([
            'name' => 'CS Cabang to Delete',
            'branch_id' => $building->id,
        ]);
        $tech = \App\Models\Technician::create([
            'name' => 'Tech Cabang to Delete',
            'branch_id' => $building->id,
        ]);

        $response = $this->actingAs($admin)->delete("/admin/cabang/{$building->id}");

        $response->assertRedirect('/admin/cabang');
        $this->assertDatabaseMissing('buildings', [
            'id' => $building->id,
        ]);

        // Verify child records are dissociated safely
        $cs->refresh();
        $tech->refresh();
        $this->assertNull($cs->branch_id);
        $this->assertNull($tech->branch_id);

        $cs->delete();
        $tech->delete();
    }
}
