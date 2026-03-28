<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'products';
    
    protected $fillable = [
        'name', 'slug', 'description', 'price', 
        'stock', 'image', 'is_active', 'category_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): string
    {
        // Если в базе есть путь к изображению
        if ($this->image) {
            // Проверяем, существует ли файл в public/images/products
            $fullPath = public_path($this->image);
            if (file_exists($fullPath)) {
                return asset($this->image);
            }
        }
        
        // Генерируем путь на основе slug товара
        $imagePath = '/images/products/' . $this->slug . '.jpg';
        if (file_exists(public_path($imagePath))) {
            return asset($imagePath);
        }
        
        // Если изображения нет, используем заглушку
        return $this->getPlaceholderImage();
    }
    
    private function getPlaceholderImage(): string
    {
        $placeholders = [
            1 => 'https://via.placeholder.com/300x200/007bff/ffffff?text=' . urlencode($this->name),
            2 => 'https://via.placeholder.com/300x200/28a745/ffffff?text=' . urlencode($this->name),
            3 => 'https://via.placeholder.com/300x200/ffc107/000000?text=' . urlencode($this->name),
            4 => 'https://via.placeholder.com/300x200/dc3545/ffffff?text=' . urlencode($this->name),
            5 => 'https://via.placeholder.com/300x200/6c757d/ffffff?text=' . urlencode($this->name),
        ];
        
        return $placeholders[$this->category_id] ?? 'https://via.placeholder.com/300x200/6c757d/ffffff?text=No+Image';
    }
    
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2, '.', ' ') . ' ₽';
    }
    
    public function getStockStatusAttribute(): array
    {
        if ($this->stock > 10) {
            return ['text' => 'Много', 'class' => 'success'];
        } elseif ($this->stock > 0) {
            return ['text' => 'В наличии', 'class' => 'info'];
        } else {
            return ['text' => 'Нет в наличии', 'class' => 'danger'];
        }
    }
}