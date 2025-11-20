<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Occassion extends Model
{
    use HasFactory;

    protected $table = 'occassions';

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'status',
        'active',
    ];


    // public function relatedModel() {
    //     return $this->hasMany(RelatedModel::class);
    // }
    public function relatedModels()
    {
        return $this->hasMany(RelatedModel::class)->onDelete('cascade');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'occassion_id', 'id');
    }
}
