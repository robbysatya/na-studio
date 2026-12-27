<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create();
    }

    public function test_contact_settings_can_be_saved(): void
    {
        $this->actingAs($this->admin())->patch('/admin/pengaturan', [
            'whatsapp' => '081234567890',
            'email' => 'halo@nastudio.local',
        ])->assertRedirect('/admin/pengaturan')->assertSessionHas('status');

        $this->assertSame('081234567890', Setting::get('whatsapp'));
        $this->assertSame('halo@nastudio.local', Setting::get('email'));
    }

    public function test_contact_settings_can_be_cleared(): void
    {
        Setting::set('whatsapp', '081234567890');
        Setting::set('email', 'halo@nastudio.local');

        $this->actingAs($this->admin())->patch('/admin/pengaturan', [
            'whatsapp' => null,
            'email' => null,
        ])->assertRedirect('/admin/pengaturan');

        $this->assertNull(Setting::get('whatsapp'));
        $this->assertNull(Setting::get('email'));
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->patch('/admin/pengaturan', ['email' => 'bukan-email'])
            ->assertSessionHasErrors('email');
    }

    public function test_guest_cannot_access_settings(): void
    {
        $this->get('/admin/pengaturan')->assertRedirect('/admin/login');
    }
}
