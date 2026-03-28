<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'description' => 'Мощный смартфон с улучшенной камерой и процессором A17 Pro. Поддержка 5G, OLED дисплей 120Hz.',
                'price' => 99999.99,
                'stock' => 15,
                'category_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'MacBook Pro 14"',
                'slug' => 'macbook-pro-14',
                'description' => 'Ноутбук для профессионалов с чипом M3 Pro, 18GB RAM, 512GB SSD. Идеален для разработки и дизайна.',
                'price' => 199999.99,
                'stock' => 8,
                'category_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Футболка хлопковая',
                'slug' => 'cotton-t-shirt',
                'description' => 'Удобная хлопковая футболка из 100% хлопка. Дышащая ткань, не выцветает.',
                'price' => 1999.99,
                'stock' => 50,
                'category_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Джинсы классические',
                'slug' => 'classic-jeans',
                'description' => 'Классические джинсы прямого кроя. Высокое качество денима, удобная посадка.',
                'price' => 4999.99,
                'stock' => 30,
                'category_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Набор посуды',
                'slug' => 'dish-set',
                'description' => 'Набор посуды из 24 предметов. Высококачественная керамика, подходит для микроволновой печи.',
                'price' => 8999.99,
                'stock' => 12,
                'category_id' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Беговая дорожка',
                'slug' => 'treadmill',
                'description' => 'Электрическая беговая дорожка для дома. 12 программ тренировок, максимальная скорость 16 км/ч.',
                'price' => 49999.99,
                'stock' => 5,
                'category_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Книга "Изучаем Laravel"',
                'slug' => 'laravel-book',
                'description' => 'Полное руководство по фреймворку Laravel. От основ до продвинутых тем.',
                'price' => 2999.99,
                'stock' => 25,
                'category_id' => 5,
                'is_active' => true,
            ],
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}