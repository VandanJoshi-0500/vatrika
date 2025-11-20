<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'sku',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function categories()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function collections()
    {
        return $this->belongsTo(Collection::class, 'collection_id', 'id');
    }

    public function occassions()
    {
        return $this->belongsTo(Occassion::class, 'occassion_id', 'id');
    }

    public function genders()
    {
        return $this->belongsTo(Gender::class, 'gender_id', 'id');
    }

    public function materials()
    {
        return $this->belongsTo(Material::class, 'material_id', 'id');
    }

    public function purities()
    {
        return $this->belongsTo(Purity::class, 'purity_id', 'id');
    }
}
