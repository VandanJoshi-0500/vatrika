<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // public function products()
    // {
    //     return $this->hasMany(Product::class,'category','id');
    // }
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    public function productDetail()
    {
        return $this->hasOne(Product::class, 'category', 'id')->where('active', 1)->latest();
    }

    // public function subcategories()
    // {
    //     return $this->hasMany(SubCategory::class);
    // }

    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id', 'id');
    }

}
