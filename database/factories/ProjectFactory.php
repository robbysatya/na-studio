<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'client_name' => fake()->company(),
            'service' => fake()->randomElement(Project::SERVICES),
            'location' => fake()->city(),
            'year' => (int) fake()->year(),
            'area_m2' => fake()->randomFloat(2, 40, 500),
            'link_url' => null,
            'description' => fake()->paragraph(),
            'image_path' => 'projects/'.fake()->uuid().'.jpg',
            'image_width' => 1200,
            'image_height' => 900,
            'sort_order' => fake()->numberBetween(0, 20),
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
