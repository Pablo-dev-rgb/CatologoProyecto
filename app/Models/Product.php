<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    //definimos campos que pueden llenarse masivamente.
    protected $fillable = [
        'name',
        'description',
        'price',
        'urlfoto',
        'stock',
        'brand_id',
    ];

    //relación 1:N con la tabla Brands
    public function brand(){
        return $this->belongsTo(Brand::class);
    }

    //relación N:M con la tabla Categories
    public function categories(){
        return $this->belongsToMany(Category::class, 'product_categories')
        ->using(ProductCategory::class)
        ->withTimestamps();
    }
}
