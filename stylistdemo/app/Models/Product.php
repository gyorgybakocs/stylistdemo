<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id', 'category_id', 'name', 'description',
        'price', 'sale_price', 'currency', 'product_url',
        'affiliate_url', 'image_url', 'gender', 'available'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tags')
            ->withPivot('relevance_score')
            ->withTimestamps();
    }

    public function complementaryProducts()
    {
        return $this->belongsToMany(Product::class, 'complementary_products', 'product_id', 'complementary_product_id')
            ->withPivot('compatibility_score', 'created_by')
            ->withTimestamps();
    }
}
