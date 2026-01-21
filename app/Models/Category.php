<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    //relación N:M de la tabla Product.
    public function products (){
        return $this->belongsToMany(Product::class, 'product_categories')
        ->using(ProductCategory::class)
        ->withTimestamps();

    }
}
