<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductCategory extends Pivot
{
    use HasFactory;

    //nombre exato de la tabla.
    protected $table = 'product_categories';

    //por defecto al ser un modelo pivot avisale que es incremental es esencial ya que por defecto este no lo tendra en cuenta.
    public $incrementing = true;
    
}
