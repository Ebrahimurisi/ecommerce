<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand_id',
        'supplier_id',
        'cost_price',
        'sale_price',
        'is_active',
        'main_image_path',
        'main_image_price',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_color');
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_size');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function quantities()
{
    return $this->hasMany(ProductColorSizeQuantity::class);
}

public function variants()
{
    return $this->hasMany(ProductColorSizeQuantity::class, 'product_id');
}

}
