<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CategoryType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (CategoryType $categoryType): void {
            if (empty($categoryType->slug)) {
                $categoryType->slug = Str::slug($categoryType->name);
            }
        });
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }
}
