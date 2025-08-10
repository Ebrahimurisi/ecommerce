<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductColorSizeQuantity extends Model
{
    use HasFactory;

    protected $table = 'product_color_size_quantity';

    protected $fillable = [
        'product_id',
        'color_id',
        'size_id',
        'quantity',
        'sku',
        'is_quantity_limited',
        'price', // سعر خاص بالتركيبة (اختياري)
        'is_active',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }
}
