<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_project_detail_shows_gallery_and_metadata(): void
    {
        $project = Project::factory()->create([
            'title' => 'Rumah Detail',
            'description' => 'Ruang keluarga dengan cahaya alami.',
            'client_name' => 'PT Contoh',
            'service' => 'Interior',
            'location' => 'Bandung',
            'year' => 2025,
            'area_m2' => 85.5,
            'link_url' => 'https://contoh.example/proyek',
            'image_path' => 'projects/satu.jpg',
            'images' => [
                ['path' => 'projects/satu.jpg', 'width' => 800, 'height' => 600],
                ['path' => 'projects/dua.jpg', 'width' => 640, 'height' => 480],
            ],
        ]);

        $response = $this->get(route('projects.show', $project))->assertOk();

        $response->assertSee('Rumah Detail')
            ->assertSee('Ruang keluarga dengan cahaya alami.')
            ->assertSee('PT Contoh')
            ->assertSee('Interior')
            ->assertSee('Bandung')
            ->assertSee('2025')
            ->assertSee('85,5')
            ->assertSee('Buka tautan proyek')
            ->assertSee('Foto 2 proyek Rumah Detail')
            ->assertSee(route('home').'#kontak', false);
    }

    public function test_draft_project_detail_returns_not_found(): void
    {
        $project = Project::factory()->draft()->create();

        $this->get(route('projects.show', $project))->assertNotFound();
    }

    public function test_project_detail_escapes_metadata_and_description(): void
    {
        $project = Project::factory()->create([
            'title' => 'Proyek Aman',
            'description' => '<script>alert(1)</script>',
            'client_name' => '<img src=x onerror=alert(1)>',
        ]);

        $response = $this->get(route('projects.show', $project))->assertOk();

        $response->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_home_links_to_project_detail(): void
    {
        $project = Project::factory()->create(['title' => 'Rumah Tautan']);

        $this->get('/')
            ->assertOk()
            ->assertSee(route('projects.show', $project), false)
            ->assertSee('Lihat proyek');
    }

    public function test_home_featured_project_has_image_slider(): void
    {
        Project::factory()->create([
            'title' => 'Rumah Slide',
            'sort_order' => 0,
            'image_path' => 'projects/satu.jpg',
            'images' => [
                ['path' => 'projects/satu.jpg', 'width' => 800, 'height' => 600],
                ['path' => 'projects/dua.jpg', 'width' => 640, 'height' => 480],
                ['path' => 'projects/tiga.jpg', 'width' => 1024, 'height' => 768],
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-project-slider', false)
            ->assertSee('aria-roledescription="carousel"', false)
            ->assertSee('aria-label="Foto 2 dari 3"', false)
            ->assertSee('1 / 3')
            ->assertSee('3 foto');
    }
}
