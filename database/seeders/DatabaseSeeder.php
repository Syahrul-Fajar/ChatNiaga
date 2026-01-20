<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        $pages = [
//            ['name' => 'blogs', 'slug' => 'blogs', 'template_name' => 'light', 'type' => 1],
//            ['name' => 'blog details', 'slug' => 'blog-details', 'template_name' => 'light', 'type' => 1],
//            ['name' => 'products', 'slug' => 'products', 'template_name' => 'light', 'type' => 1],
//            ['name' => 'product details', 'slug' => 'product-details', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'cart list', 'slug' => 'cart-list', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'checkout', 'slug' => 'checkout', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'order confirmation', 'slug' => 'order-confirmation', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'login', 'slug' => 'login', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'register', 'slug' => 'register', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'product with category subcategory', 'slug' => 'product-with-category-subcategory', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'sms verification', 'slug' => 'sms-verification', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'email verification', 'slug' => 'email-verification', 'template_name' => 'light', 'type' => 2],
//            ['name' => '2FA verification', 'slug' => '2FA-verification', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'Reset Password', 'slug' => 'reset-password', 'template_name' => 'light', 'type' => 2],
//            ['name' => 'Wishlist', 'slug' => 'wishlist', 'template_name' => 'light', 'type' => 2],
            ['name' => 'Order Tracking', 'slug' => 'order_tracking', 'template_name' => 'light', 'type' => 1],

        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['name' => $page['name']],
                [
                    'slug' => $page['slug'],
                    'template_name' => $page['template_name'],
                    'type' => $page['type'],
                ],
                [
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
