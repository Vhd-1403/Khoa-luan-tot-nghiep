<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['parent_id', 'name', 'slug', 'icon'];

    public function products() {
        return $this->hasMany(Product::class);
    }

    public function getIconUrlAttribute() {
        if (!$this->icon) return 'https://placehold.co/100x100/F5F5F7/86868B?text=' . urlencode($this->name);
        if (str_starts_with($this->icon, 'http')) return $this->icon;
        return asset('storage/' . $this->icon);
    }

    public function isFaIcon() {
        if (!$this->icon) return false;
        return str_contains($this->icon, 'fa-') || str_contains($this->icon, 'fab ') || str_contains($this->icon, 'fas ') || str_contains($this->icon, 'far ');
    }

    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children() {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('position');
    }

    public function getAllChildrenIds() {
        $ids = [$this->id];
        foreach ($this->children as $child) {
            $ids = array_merge($ids, $child->getAllChildrenIds());
        }
        return $ids;
    }
}
