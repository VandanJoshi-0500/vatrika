<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purity extends Model
{
    use HasFactory;

    protected $table = 'purities'; // Table name is explicitly defined here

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
    
    public function products()
    {
        return $this->hasMany(Product::class, 'purity_id', 'id');
    }
}
