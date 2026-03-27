<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

class BannerFactory extends Factory
{
    protected $model = Banner::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'image_path' => fake()->imageUrl(1200, 400, 'banner'),
            'link' => fake()->optional()->url(),
            'is_active' => true,
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}
