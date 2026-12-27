<?php

namespace Tests\Feature;

use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_database_shows_honest_fallbacks(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Foto proyek sedang dikumpulkan')
            ->assertSee('sedang dipastikan')
            ->assertDontSee('id="proses"', false)
            ->assertDontSee('href="#proses"', false);
    }

    public function test_process_section_and_nav_appear_when_steps_exist(): void
    {
        ProcessStep::factory()->create([
            'title' => 'Konsultasi lahan',
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="proses"', false)
            ->assertSee('Konsultasi lahan')
            ->assertSee('href="#proses"', false);
    }

    public function test_published_projects_render_and_drafts_do_not(): void
    {
        Storage::fake('public');

        Project::factory()->create([
            'title' => 'Rumah Terbit',
            'image_path' => UploadedFile::fake()->image('terbit.jpg', 800, 600)->store('projects', 'public'),
            'is_published' => true,
        ]);
        Project::factory()->draft()->create([
            'title' => 'Rumah Draft',
            'image_path' => UploadedFile::fake()->image('draft.jpg', 800, 600)->store('projects', 'public'),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Rumah Terbit')
            ->assertDontSee('Rumah Draft');
    }

    public function test_contact_settings_replace_fallback_copy(): void
    {
        Setting::set('whatsapp', '081234567890');
        Setting::set('email', 'halo@nastudio.local');

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/081234567890', false)
            ->assertSee('mailto:halo@nastudio.local', false)
            ->assertDontSee('sedang dipastikan');
    }

    public function test_contact_form_is_present(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('messages.store'), false)
            ->assertSee('name="body"', false);
    }
}
