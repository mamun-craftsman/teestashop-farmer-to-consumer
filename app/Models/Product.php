<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'subcategory_id',
        'description',
        'returnable',
        'return_cause',
        'tags',
        'origin',
        'special_badge',
        'farmer_id',
        'agent_id',
        'store_manager_id',
        'store_id',
        'stage',
        'status',
        'featured',
        'farmer_price',
        'farmer_unit',
        'sbusiness_price',
        'sbusiness_unit',
        'mbusiness_price',
        'mbusiness_unit',
        'mrp_price',
        'mrp_unit',
        'stock',
        'harvest_date'
    ];

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->slug = Str::slug($product->title) . '-' . time();
        });

        static::updating(function ($product) {
            if ($product->isDirty('title')) {
                $product->slug = Str::slug($product->title) . '-' . time();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function storeManager()
    {
        return $this->belongsTo(StoreManager::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function files()
    {
        return $this->hasMany(ProductFile::class);
    }

    public function thumbnailFile()
    {
        return $this->hasOne(ProductFile::class)->where('is_thumbnail', true);
    }

    public function mrpUnit()
    {
        return $this->belongsTo(Unit::class, 'mrp_unit');
    }

    public function sbusinessUnit()
    {
        return $this->belongsTo(Unit::class, 'sbusiness_unit');
    }

    public function mbusinessUnit()
    {
        return $this->belongsTo(Unit::class, 'mbusiness_unit');
    }

    public function views()
    {
        return $this->hasMany(ProductView::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_product')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    protected function tags(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value ?? '[]', true),
            set: fn($value) => json_encode($value)
        );
    }

    public function getOriginLabelAttribute()
    {
        return $this->origin ? ucfirst($this->origin) : 'Unknown';
    }

    public function getBadgeLabelAttribute()
    {
        return $this->special_badge ? ucfirst(str_replace('_', ' ', $this->special_badge)) : null;
    }

    public function formattedPrice($type = 'mrp')
    {
        $price = $this->{$type . '_price'};
        $unit = $this->{$type . '_unit'};
        return $price ? number_format($price) . ' BDT/' . $unit : 'N/A';
    }

    public function getUnitName($role = 'consumer')
    {
        if ($role == 'small_business') {
            return optional($this->sbusinessUnit)->name ?? 'Unit';
        } elseif ($role == 'medium_business') {
            return optional($this->mbusinessUnit)->name ?? 'Unit';
        }
        return optional($this->mrpUnit)->name ?? 'Unit';
    }
}
