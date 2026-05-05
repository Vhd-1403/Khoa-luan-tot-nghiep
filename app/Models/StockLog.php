<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = ['variant_id', 'quantity', 'type', 'remaining_stock', 'note', 'reference_id'];

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
