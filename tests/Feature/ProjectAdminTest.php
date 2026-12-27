<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProjectAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guest_cannot_access_project_admin(): void
    {
        $this->get('/admin/proyek')->assertRedirect('/admin/login');
    }

    public function test_project_index_lists_projects(): void
    {
        $project = Project::factory()->create(['title' => 'Rumah Pak Darmo']);

        $this->actingAs($this->admin())
            ->get('/admin/proyek')
            ->assertOk()
            ->assertSee('Rumah Pak Darmo');
    }

    public function test_project_can_be_created_with_images(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/admin/proyek', [
            'title' => 'Rumah Minimalis',
            'description' => 'Dua lantai di Bandung',
            'images' => [UploadedFile::fake()->image('rumah.jpg', 800, 600)],
            'sort_order' => 3,
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek')->assertSessionHas('status');

        $project = Project::sole();
        $this->assertSame('Rumah Minimalis', $project->title);
        $this->assertSame(800, $project->image_width);
        $this->assertSame(600, $project->image_height);
        $this->assertCount(1, $project->gallery());
        $this->assertTrue($project->is_published);
        Storage::disk('public')->assertExists($project->image_path);
    }

    public function test_project_requires_an_image(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/proyek', ['title' => 'Tanpa Foto'])
            ->assertSessionHasErrors('images');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_updating_project_can_remove_and_add_images(): void
    {
        Storage::fake('public');

        $oldPath = UploadedFile::fake()->image('lama.jpg', 400, 300)->store('projects', 'public');
        $project = Project::factory()->create([
            'image_path' => $oldPath,
            'images' => [['path' => $oldPath, 'width' => 400, 'height' => 300]],
        ]);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($this->admin())->put("/admin/proyek/{$project->id}", [
            'title' => 'Judul Baru',
            'images' => [UploadedFile::fake()->image('baru.jpg', 640, 480)],
            'remove_images' => [$oldPath],
            'sort_order' => 0,
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek');

        $project->refresh();
        $this->assertSame('Judul Baru', $project->title);
        $this->assertCount(1, $project->gallery());
        $this->assertNotSame($oldPath, $project->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($project->image_path);
    }

    public function test_updating_without_new_image_keeps_existing_file(): void
    {
        Storage::fake('public');

        $project = Project::factory()->create([
            'image_path' => UploadedFile::fake()->image('tetap.jpg', 400, 300)->store('projects', 'public'),
        ]);
        $path = $project->image_path;

        $this->actingAs($this->admin())->put("/admin/proyek/{$project->id}", [
            'title' => 'Tetap Sama Foto',
            'sort_order' => 0,
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek');

        $this->assertSame($path, $project->refresh()->image_path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_deleting_project_removes_record_and_files(): void
    {
        Storage::fake('public');

        $firstPath = UploadedFile::fake()->image('pertama.jpg', 400, 300)->store('projects', 'public');
        $secondPath = UploadedFile::fake()->image('kedua.jpg', 400, 300)->store('projects', 'public');
        $project = Project::factory()->create([
            'image_path' => $firstPath,
            'images' => [
                ['path' => $firstPath, 'width' => 400, 'height' => 300],
                ['path' => $secondPath, 'width' => 400, 'height' => 300],
            ],
        ]);

        $this->actingAs($this->admin())
            ->delete("/admin/proyek/{$project->id}")
            ->assertRedirect('/admin/proyek');

        $this->assertDatabaseCount('projects', 0);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_create_form_exposes_project_metadata_fields(): void
    {
        $this->actingAs($this->admin())->get('/admin/proyek/create')
            ->assertOk()
            ->assertSee('name="client_name"', false)
            ->assertSee('name="service"', false)
            ->assertSee('name="location"', false)
            ->assertSee('name="year"', false)
            ->assertSee('name="area_m2"', false)
            ->assertSee('name="link_url"', false)
            ->assertSee('name="images[]"', false)
            ->assertSee('data-gallery-input', false)
            ->assertSee('data-gallery-previews', false)
            ->assertSee('Pilih 1 sampai 8 foto', false)
            ->assertSee('Desain 2D/3D')
            ->assertSee('PBG-SLF');
    }

    public function test_project_can_be_created_with_metadata(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/admin/proyek', [
            'title' => 'Rumah Minimalis',
            'client_name' => 'PT Nusantara',
            'service' => 'Desain 2D/3D',
            'location' => 'Bandung',
            'year' => '2025',
            'area_m2' => '85.5',
            'link_url' => 'https://contoh.example/proyek',
            'description' => 'Dua lantai di Bandung',
            'images' => [UploadedFile::fake()->image('rumah.jpg', 800, 600)],
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek');

        $project = Project::sole();
        $this->assertSame('PT Nusantara', $project->client_name);
        $this->assertSame('Desain 2D/3D', $project->service);
        $this->assertSame('Bandung', $project->location);
        $this->assertSame(2025, $project->year);
        $this->assertEquals(85.5, $project->area_m2);
        $this->assertSame('https://contoh.example/proyek', $project->link_url);

        $this->get('/')
            ->assertOk()
            ->assertSee('PT Nusantara')
            ->assertSee('Desain 2D/3D')
            ->assertSee('Bandung')
            ->assertSee('2025')
            ->assertSee('85,5')
            ->assertSee('Lihat proyek');
    }

    public function test_updating_project_updates_metadata(): void
    {
        Storage::fake('public');

        $project = Project::factory()->create();

        $this->actingAs($this->admin())->put("/admin/proyek/{$project->id}", [
            'title' => 'Judul Baru',
            'client_name' => 'Ibu Sari',
            'service' => 'PBG-SLF',
            'location' => 'Bogor',
            'year' => '2026',
            'area_m2' => '120',
            'link_url' => 'https://contoh.example/izin',
            'sort_order' => 0,
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek');

        $project->refresh();
        $this->assertSame('Ibu Sari', $project->client_name);
        $this->assertSame('PBG-SLF', $project->service);
        $this->assertSame('Bogor', $project->location);
        $this->assertSame(2026, $project->year);
        $this->assertEquals(120, $project->area_m2);
        $this->assertSame('https://contoh.example/izin', $project->link_url);
    }

    #[DataProvider('invalidMetadata')]
    public function test_rejects_invalid_metadata(string $field, mixed $value): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/admin/proyek', [
            'title' => 'Proyek Valid',
            'images' => [UploadedFile::fake()->image('rumah.jpg', 800, 600)],
            $field => $value,
        ])->assertSessionHasErrors($field);

        $this->assertDatabaseCount('projects', 0);
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function invalidMetadata(): array
    {
        return [
            'layanan di luar daftar' => ['service', 'Desain Logo'],
            'tahun terlalu lama' => ['year', '1899'],
            'tahun di masa depan' => ['year', (string) (now()->year + 2)],
            'luas negatif' => ['area_m2', '-1'],
            'tautan bukan http' => ['link_url', 'javascript:alert(1)'],
        ];
    }

    public function test_escapes_project_metadata_on_landing_page(): void
    {
        Project::factory()->create([
            'title' => 'Rumah Aman',
            'client_name' => '<script>alert(1)</script>',
            'location' => '<img src=x onerror=alert(1)>',
        ]);

        $response = $this->get('/')->assertOk();

        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_project_can_be_created_with_multiple_images(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/admin/proyek', [
            'title' => 'Rumah Tiga Foto',
            'images' => [
                UploadedFile::fake()->image('satu.jpg', 800, 600),
                UploadedFile::fake()->image('dua.jpg', 640, 480),
                UploadedFile::fake()->image('tiga.jpg', 1024, 768),
            ],
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek');

        $project = Project::sole();
        $gallery = $project->gallery();

        $this->assertCount(3, $gallery);
        $this->assertSame($gallery[0]['path'], $project->image_path);
        $this->assertSame(800, $project->image_width);
        foreach ($gallery as $image) {
            Storage::disk('public')->assertExists($image['path']);
        }

        $this->get('/')->assertOk()->assertSee('3 foto');
        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('Foto 3 proyek Rumah Tiga Foto');
    }

    public function test_removing_cover_promotes_next_image(): void
    {
        Storage::fake('public');

        $firstPath = UploadedFile::fake()->image('pertama.jpg', 400, 300)->store('projects', 'public');
        $secondPath = UploadedFile::fake()->image('kedua.jpg', 640, 480)->store('projects', 'public');
        $project = Project::factory()->create([
            'image_path' => $firstPath,
            'images' => [
                ['path' => $firstPath, 'width' => 400, 'height' => 300],
                ['path' => $secondPath, 'width' => 640, 'height' => 480],
            ],
        ]);

        $this->actingAs($this->admin())->put("/admin/proyek/{$project->id}", [
            'title' => $project->title,
            'remove_images' => [$firstPath],
            'sort_order' => 0,
            'is_published' => '1',
        ])->assertRedirect('/admin/proyek');

        $project->refresh();
        $this->assertCount(1, $project->gallery());
        $this->assertSame($secondPath, $project->image_path);
        $this->assertSame(640, $project->image_width);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    public function test_rejects_more_than_eight_images(): void
    {
        Storage::fake('public');

        $files = array_map(
            static fn (int $number): UploadedFile => UploadedFile::fake()->image("foto{$number}.jpg"),
            range(1, 9),
        );

        $this->actingAs($this->admin())->post('/admin/proyek', [
            'title' => 'Terlalu Banyak Foto',
            'images' => $files,
        ])->assertSessionHasErrors('images');

        $this->assertDatabaseCount('projects', 0);
        Storage::disk('public')->assertDirectoryEmpty('projects');
    }

    public function test_rejects_removing_image_outside_project_gallery(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('milik-sendiri.jpg', 400, 300)->store('projects', 'public');
        $project = Project::factory()->create([
            'image_path' => $path,
            'images' => [['path' => $path, 'width' => 400, 'height' => 300]],
        ]);

        $this->actingAs($this->admin())->put("/admin/proyek/{$project->id}", [
            'title' => $project->title,
            'remove_images' => ['projects/gambar-orang-lain.jpg'],
            'sort_order' => 0,
            'is_published' => '1',
        ])->assertSessionHasErrors('remove_images.0');

        Storage::disk('public')->assertExists($path);
        $this->assertSame($path, $project->refresh()->image_path);
    }

    public function test_cannot_remove_all_images_from_project(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('satu-satunya.jpg', 400, 300)->store('projects', 'public');
        $project = Project::factory()->create([
            'image_path' => $path,
            'images' => [['path' => $path, 'width' => 400, 'height' => 300]],
        ]);

        $this->actingAs($this->admin())->put("/admin/proyek/{$project->id}", [
            'title' => $project->title,
            'remove_images' => [$path],
            'sort_order' => 0,
            'is_published' => '1',
        ])->assertSessionHasErrors('remove_images');

        Storage::disk('public')->assertExists($path);
        $this->assertSame($path, $project->refresh()->image_path);
    }
}
