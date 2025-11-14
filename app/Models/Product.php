<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // table di database (opsional, biasanya otomatis)
    protected $table = 'products';

    // field yang boleh diisi dari form
    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'image'
    ];

    /**
     * Relasi: Product milik 1 Category
     * Category bisa kosong (nullable)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
