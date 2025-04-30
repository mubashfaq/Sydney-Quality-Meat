<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'category_id',
        'description',
        'image',
        'weight',
        'stock',
    ];

    public function getStockAttribute($value)
    {
        return strtoupper(str_replace('_', ' ', $value));
        // Converts "in_stock" to "IN STOCK"
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
