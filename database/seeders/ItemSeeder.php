<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;
use Illuminate\Support\Facades\Storage;


class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $items = [
            ['Shirt', 'A comfortable cotton shirt for daily wear.', 799.00, 'shirt.jpg'],
            ['Pants', 'Classic slim-fit denim pants.', 1299.00, 'pants.jpg'],
            ['Shoes', 'Durable and stylish running shoes.', 2499.00, 'shoes.jpg'],
            ['Belt', 'Leather belt with elegant metal buckle.', 599.00, 'belt.jpg'],
            ['Glasses', 'UV-protected sunglasses with sleek design.', 999.00, 'glasses.jpg'],
            ['Hat', 'Casual hat to complement your outfit.', 499.00, 'hat.jpg'],
            ['Watch', 'Water-resistant analog wristwatch.', 2999.00, 'watch.jpg'],
            ['Jacket', 'Warm winter jacket with front zipper.', 3499.00, 'jacket.jpg'],
        ];

        // Ensure folder exists
        Storage::disk('public')->makeDirectory('items');

        foreach ($items as [$name, $desc, $price, $imageName]) {
            $path = "storage/items/{$imageName}";

            // Check if the image exists in storage/app/public/items
            if (!Storage::disk('public')->exists("items/{$imageName}")) {
                $this->command->warn("⚠️ Image not found: storage/app/public/items/{$imageName}");
                continue; // skip inserting if image missing
            }

            Item::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $desc,
                    'price' => $price,
                    'image' => $path, // public path for easy display
                    'active' => true,
                ]
            );
        }

        $this->command->info('✅ 8 items inserted successfully (if images were found).');
    }
}
