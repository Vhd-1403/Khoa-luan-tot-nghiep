<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'sku', 'purchase_price', 'price', 'sale_price', 'stock', 'variant_image', 'specifications'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getVariantImageUrlAttribute()
    {
        if (!$this->variant_image) return null;
        if (str_starts_with($this->variant_image, 'http')) return $this->variant_image;
        return asset('storage/' . $this->variant_image);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'variant_attribute_values', 'variant_id', 'attribute_value_id');
    }
}
