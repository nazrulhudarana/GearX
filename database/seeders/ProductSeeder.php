<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ১. ক্যাটাগরি তৈরি
        $category = Category::create([
            'name' => ['en' => 'Smartwatch', 'bn' => 'স্মার্টওয়াচ'],
            'slug' => 'smartwatch',
            'is_active' => true,
        ]);

        // ২. ডামি প্রোডাক্ট তৈরি
        Product::create([
            'category_id' => $category->id,
            'name' => ['en' => 'Ultra Smartwatch Series 8', 'bn' => 'আল্ট্রা স্মার্টওয়াচ সিরিজ ৮'],
            'slug' => 'ultra-smartwatch-series-8',
            'sku' => 'SW-ULTRA-01',
            'regular_price' => 3500.00,
            'offer_price' => 2499.00,
            'stock' => 15,
            'description' => ['en' => 'High quality smart watch with bluetooth calling.', 'bn' => 'ব্লুটুথ কলিং সুবিধাসহ প্রিমিয়াম কোয়ালিটি স্মার্টওয়াচ।'],
            'thumbnail' => 'https://dummyimage.com/600x600/f8fafc/111827&text=Smartwatch',
            'is_active' => true,
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => ['en' => 'Wireless Bluetooth Earbuds', 'bn' => 'ওয়্যারলেস ব্লুটুথ ইয়ারবাডস'],
            'slug' => 'wireless-bluetooth-earbuds',
            'sku' => 'EB-PRO-02',
            'regular_price' => 2200.00,
            'offer_price' => 1599.00,
            'stock' => 20,
            'description' => ['en' => 'Deep bass wireless earbuds with long battery life.', 'bn' => 'দীর্ঘ ব্যাটারি ব্যাকআপ ও ডিপ বেস যুক্ত ওয়্যারলেস ইয়ারবাডস।'],
            'thumbnail' => 'https://dummyimage.com/600x600/f8fafc/111827&text=Earbuds',
            'is_active' => true,
            'is_featured' => true,
        ]);
    }
}