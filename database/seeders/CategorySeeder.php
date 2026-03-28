<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Электроника', 'slug' => 'electronics', 'description' => 'Смартфоны, ноутбуки, планшеты и другие гаджеты'],
            ['name' => 'Одежда', 'slug' => 'clothing', 'description' => 'Мужская, женская и детская одежда'],
            ['name' => 'Дом и сад', 'slug' => 'home-garden', 'description' => 'Товары для дома, интерьера и сада'],
            ['name' => 'Спорт', 'slug' => 'sports', 'description' => 'Спортивный инвентарь и оборудование'],
            ['name' => 'Книги', 'slug' => 'books', 'description' => 'Художественная и учебная литература'],
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}