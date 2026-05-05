<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\Review;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'brand_id', 'name', 'slug', 'thumbnail', 'summary', 'description', 'specifications', 'status'];

    public function category() { return $this->belongsTo(Category::class); }
    public function brand() { return $this->belongsTo(Brand::class); }

    public function gallery()
    {
        return $this->hasMany(ProductImage::class);
    }
    
    public function images()
    {
        return $this->gallery();
    }

    public function getThumbnailUrlAttribute()
    {
        if (!$this->thumbnail) return 'https://placehold.co/600x600/F5F5F7/86868B?text=Product';
        if (str_starts_with($this->thumbnail, 'http')) return $this->thumbnail;
        return asset('storage/' . $this->thumbnail);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getSoldCountAttribute()
    {
        // Simple calculation from order_items
        return \App\Models\OrderItem::whereHas('variant', function($q) {
            $q->where('product_id', $this->id);
        })->sum('quantity');
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: 5.0; // Default to 5.0 if no reviews
    }

    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function getAggregatedAttributesAttribute()
    {
        return $this->variants->flatMap->attributeValues->groupBy(function($av) {
            return $av->attribute->name;
        })->map(function($group) {
            return $group->pluck('value')->unique()->implode(', ');
        });
    }
    public function technicalSpecifications()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_values', 'product_id', 'attribute_value_id')->with('attribute');
    }
}
