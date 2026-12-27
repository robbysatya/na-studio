<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'client_name', 'service', 'location', 'year', 'area_m2', 'link_url', 'description', 'image_path', 'image_width', 'image_height', 'images', 'sort_order', 'is_published'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    public const SERVICES = [
        'Desain 2D/3D',
        'RAB',
        'Interior',
        'PBG-SLF',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
            'year' => 'integer',
            'area_m2' => 'float',
            'images' => 'array',
        ];
    }

    /**
     * @return list<array{path: string, width: ?int, height: ?int}>
     */
    public function gallery(): array
    {
        $images = $this->images;

        if (is_array($images) && $images !== []) {
            return array_values(array_filter(
                $images,
                static fn (mixed $image): bool => is_array($image) && isset($image['path']) && is_string($image['path']),
            ));
        }

        if (! $this->image_path) {
            return [];
        }

        return [[
            'path' => $this->image_path,
            'width' => $this->image_width,
            'height' => $this->image_height,
        ]];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }
}
