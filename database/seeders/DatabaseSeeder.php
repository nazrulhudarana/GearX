<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ডামি ক্যাটাগরি
        $category = Category::create([
            'name' => ['en' => 'Gadgets', 'bn' => 'গ্যাজেট'],
            'slug' => 'gadgets',
            'is_active' => true,
        ]);

        // ডামি প্রোডাক্ট ১
        Product::create([
            'category_id' => $category->id,
            'name' => ['en' => 'A9 Pro Smart Display Earbuds', 'bn' => 'এ৯ প্রো স্মার্ট ইয়ারবাড'],
            'slug' => 'a9-pro',
            'sku' => 'A9-001',
            'regular_price' => 1250,
            'offer_price' => 950,
            'stock' => 50,
            'is_active' => true,
            'thumbnail' => 'https://dummyimage.com/400x400/f3f4f6/111827&text=A9+Pro+Earbuds',
        ]);

        // ডামি প্রোডাক্ট ২
        Product::create([
            'category_id' => $category->id,
            'name' => ['en' => 'HK9 Pro Plus Smartwatch', 'bn' => 'এইচকে৯ প্রো স্মার্টওয়াচ'],
            'slug' => 'hk9-pro',
            'sku' => 'HK9-002',
            'regular_price' => 2500,
            'offer_price' => 2100,
            'stock' => 30,
            'is_active' => true,
            'thumbnail' => 'https://dummyimage.com/400x400/f3f4f6/111827&text=HK9+Pro+Watch',
        ]);
    }
}