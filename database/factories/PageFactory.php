<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    protected $model = Page::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'slug' => fake()->slug(),
            'is_homepage' => false,
            'view' => [
                'sections' => [
                    [
                        'type' => 'hero',
                        'content' => fake()->paragraph()
                    ]
                ]
            ],
            'order' => fake()->numberBetween(1, 100),
        ];
    }

    /**
     * Indicate that the page is the homepage.
     */
    public function homepage(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_homepage' => true,
        ]);
    }
}
