<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = ['name'];

    /**
     * Relasi: 1 Category punya banyak Product
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
