<?php

namespace Tests\Feature;

use App\Models\Requirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRequirementsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_requirements_page_lists_items_with_modal_forms(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $requirement = Requirement::query()->create(['label' => 'Nomor paspor', 'type' => 'text', 'is_required' => true, 'is_active' => true, 'sort_order' => 9]);

        $this->actingAs($admin)->get(route('admin.requirements.index'))
            ->assertOk()
            ->assertSee('requirement-dialog-new', false)
            ->assertSee('requirement-dialog-'.$requirement->id, false)
            ->assertSee('Nomor paspor');

        $this->actingAs($admin)->put(route('admin.requirements.update', $requirement), ['label' => 'Paspor', 'sort_order' => 1, 'is_active' => 1])
            ->assertRedirect(route('admin.requirements.index'));
        $this->assertSame('Paspor', $requirement->fresh()->label);
    }
}
