<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        Banner::create([
            'title' => 'Banner 1',
            'image_path' => 'https://asset.inaproc.id/govmart/buyer-banner/banner-1.png',
            'link' => null,
            'is_active' => true,
            'order' => 1,
        ]);

        Banner::create([
            'title' => 'Banner 2',
            'image_path' => 'https://asset.inaproc.id/govmart/buyer-banner/banner-lebaran-1.png',
            'link' => null,
            'is_active' => true,
            'order' => 2,
        ]);

        Banner::create([
            'title' => 'Banner 3',
            'image_path' => 'https://asset.inaproc.id/govmart/buyer-banner/non_penyedia_banner_katalog.jpeg',
            'link' => null,
            'is_active' => true,
            'order' => 3,
        ]);

        $categories = Category::factory()->count(5)->create();

        $brands = Brand::factory()->count(5)->create();

        $vendors = Vendor::factory()->count(3)->create();

        $products = Product::factory()
            ->count(15)
            ->create();

        foreach ($products as $index => $product) {
            $numImages = fake()->numberBetween(2, 4);

            for ($i = 0; $i < $numImages; $i++) {
                ProductImage::factory()->create([
                    'product_id' => $product->id,
                    'image_path' => "https://picsum.photos/seed/{$product->id}-{$i}/800/600",
                    'is_primary' => $i === 0,
                    'order' => $i,
                ]);
            }
        }
    }
}
