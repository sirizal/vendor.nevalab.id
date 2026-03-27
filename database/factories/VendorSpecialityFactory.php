<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\VendorSpeciality;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VendorSpeciality>
 */
class VendorSpecialityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
        ];
    }
}
