<?php

namespace Tests\Feature;

use App\Models\ProcessStep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessStepAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create();
    }

    public function test_step_can_be_created(): void
    {
        $this->actingAs($this->admin())->post('/admin/proses', [
            'title' => 'Konsultasi awal',
            'description' => 'Temu kebutuhan dan lahan',
            'sort_order' => 1,
        ])->assertRedirect('/admin/proses')->assertSessionHas('status');

        $this->assertDatabaseHas('process_steps', ['title' => 'Konsultasi awal', 'sort_order' => 1]);
    }

    public function test_step_title_is_required(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/proses', ['title' => ''])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('process_steps', 0);
    }

    public function test_step_can_be_updated(): void
    {
        $step = ProcessStep::factory()->create(['title' => 'Nama lama']);

        $this->actingAs($this->admin())->put("/admin/proses/{$step->id}", [
            'title' => 'Nama baru',
            'sort_order' => 5,
        ])->assertRedirect('/admin/proses');

        $this->assertDatabaseHas('process_steps', ['id' => $step->id, 'title' => 'Nama baru', 'sort_order' => 5]);
    }

    public function test_step_can_be_deleted(): void
    {
        $step = ProcessStep::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/proses/{$step->id}")
            ->assertRedirect('/admin/proses');

        $this->assertDatabaseCount('process_steps', 0);
    }

    public function test_step_pages_render_for_admin(): void
    {
        $step = ProcessStep::factory()->create(['title' => 'Konsultasi awal']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/proses')->assertOk()->assertSee('Konsultasi awal');
        $this->actingAs($admin)->get('/admin/proses/create')->assertOk();
        $this->actingAs($admin)->get("/admin/proses/{$step->id}/edit")->assertOk();
    }

    public function test_guest_cannot_manage_steps(): void
    {
        $this->get('/admin/proses')->assertRedirect('/admin/login');
    }
}
