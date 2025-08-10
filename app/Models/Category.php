<?php

// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'parent_id', 'is_main', 'supplier_id', 'is_active'];

    // علاقة الأطفال (الفئات الفرعية)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // علاقة الوالد (الفئة الرئيسية)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // علاقة المورد
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}

