<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Roses',
                'slug' => 'roses',
                'description' => 'Beautiful roses for all occasions',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Tropical Flowers',
                'slug' => 'tropical-flowers',
                'description' => 'Exotic tropical blooms and arrangements',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Wedding Bouquets',
                'slug' => 'wedding-bouquets',
                'description' => 'Elegant bouquets for your special day',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Seasonal Arrangements',
                'slug' => 'seasonal-arrangements',
                'description' => 'Seasonal flower arrangements and decorations',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Potted Plants',
                'slug' => 'potted-plants',
                'description' => 'Live potted plants and indoor greenery',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Funeral Arrangements',
                'slug' => 'funeral-arrangements',
                'description' => 'Respectful arrangements for memorial services',
                'is_active' => true,
                'order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
