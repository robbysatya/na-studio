<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    private const MAX_IMAGES = 8;

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProject($request, true);
        $gallery = $this->storeImages($request->file('images') ?? []);
        $cover = $gallery[0];

        Project::create(array_merge($this->projectData($validated), [
            'image_path' => $cover['path'],
            'image_width' => $cover['width'],
            'image_height' => $cover['height'],
            'images' => $gallery,
            'is_published' => $request->boolean('is_published', true),
        ]));

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyek ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', [
            'project' => $project,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateProject($request, false, $project);

        $removed = $validated['remove_images'] ?? [];
        $remaining = array_values(array_filter(
            $project->gallery(),
            static fn (array $image): bool => ! in_array($image['path'], $removed, true),
        ));
        $newImages = $this->storeImages($request->file('images') ?? []);

        if (count($remaining) + count($newImages) > self::MAX_IMAGES) {
            $this->deleteImages($newImages);

            return back()->withErrors([
                'images' => 'Sebanyak-banyaknya '.self::MAX_IMAGES.' foto per proyek.',
            ])->withInput();
        }

        $gallery = array_merge($remaining, $newImages);

        if ($gallery === []) {
            return back()->withErrors([
                'remove_images' => 'Proyek harus memiliki minimal satu foto.',
            ])->withInput();
        }

        $cover = $gallery[0];

        $project->update(array_merge($this->projectData($validated), [
            'image_path' => $cover['path'],
            'image_width' => $cover['width'],
            'image_height' => $cover['height'],
            'images' => $gallery,
            'is_published' => $request->boolean('is_published'),
        ]));

        $this->deleteImages(array_map(
            static fn (string $path): array => ['path' => $path],
            $removed,
        ));

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyek diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteImages(array_merge(
            [['path' => $project->image_path]],
            $project->gallery(),
        ));
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyek dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request, bool $requiresImages, ?Project $project = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'client_name' => ['nullable', 'string', 'max:120'],
            'service' => ['nullable', 'string', Rule::in(Project::SERVICES)],
            'location' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'area_m2' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'link_url' => ['nullable', 'string', 'max:255', 'url', 'regex:/^https?:\/\//i'],
            'description' => ['nullable', 'string', 'max:1000'],
            'images' => $requiresImages
                ? ['required', 'array', 'min:1', 'max:'.self::MAX_IMAGES]
                : ['nullable', 'array', 'max:'.self::MAX_IMAGES],
            'images.*' => ['image', 'mimes:jpeg,png,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array', 'max:'.self::MAX_IMAGES],
            'remove_images.*' => ['string', Rule::in($project ? array_column($project->gallery(), 'path') : [])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @param  list<UploadedFile>  $files
     * @return list<array{path: string, width: ?int, height: ?int}>
     */
    private function storeImages(array $files): array
    {
        $gallery = [];

        foreach ($files as $image) {
            $path = $image->store('projects', 'public');
            $dimensions = @getimagesize($image->getRealPath());

            $gallery[] = [
                'path' => $path,
                'width' => $dimensions[0] ?? null,
                'height' => $dimensions[1] ?? null,
            ];
        }

        return $gallery;
    }

    /**
     * @param  list<array{path: string, width: ?int, height: ?int}>  $images
     */
    private function deleteImages(array $images): void
    {
        Storage::disk('public')->delete(array_column($images, 'path'));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function projectData(array $validated): array
    {
        return [
            'title' => $validated['title'],
            'client_name' => $validated['client_name'] ?? null,
            'service' => $validated['service'] ?? null,
            'location' => $validated['location'] ?? null,
            'year' => isset($validated['year']) ? (int) $validated['year'] : null,
            'area_m2' => isset($validated['area_m2']) ? (float) $validated['area_m2'] : null,
            'link_url' => $validated['link_url'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
