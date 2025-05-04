<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplementaryProduct extends Model
{
    protected $fillable = ['product_id', 'complementary_product_id', 'compatibility_score', 'created_by'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function complementaryProduct()
    {
        return $this->belongsTo(Product::class, 'complementary_product_id');
    }
}
