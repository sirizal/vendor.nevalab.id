<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'slug',
        'description',
        'logo',
        'address',
        'city',
        'contact_email',
        'contact_name',
        'contact_title',
        'phone',
        'website',
        'is_active',
        'is_preferred',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_preferred' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Vendor $vendor): void {
            if (empty($vendor->slug)) {
                $vendor->slug = Str::slug($vendor->name);
            }
            if (empty($vendor->logo)) {
                $vendor->logo = 'vendor-logo.png';
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(VendorContact::class);
    }

    public function specialities(): HasMany
    {
        return $this->hasMany(VendorSpeciality::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo)) {
            return null;
        }

        if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
            return $this->logo;
        }

        $publicPath = public_path('storage/'.$this->logo);
        if (file_exists($publicPath)) {
            return asset('storage/'.$this->logo);
        }

        $privatePath = public_path('vendor-logos/'.$this->logo);
        if (file_exists($privatePath)) {
            return asset('vendor-logos/'.$this->logo);
        }

        return null;
    }
}
