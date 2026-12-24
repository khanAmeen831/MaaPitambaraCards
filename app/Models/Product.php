<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['category_id', 'subcategory_id', 'sku', 'name', 'description', 'specifications', 'variants', 'options', 'pricing_tiers'])]
class Product extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'variants' => 'array',
            'options' => 'array',
            'pricing_tiers' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id')->withTrashed();
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'subcategory_id')->withTrashed();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('id');
    }
}
