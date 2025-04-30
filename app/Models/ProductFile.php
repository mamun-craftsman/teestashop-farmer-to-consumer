<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFile extends Model
{
    protected $fillable = [
        'product_id',
        'file_path',
        'caption',
        'is_thumbnail',
        'is_public',
        'type'
    ];

    protected $casts = [
        'is_thumbnail' => 'boolean',
        'is_public' => 'boolean',
    ];

    // 🧩 RELATIONSHIP: Belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 🔁 ACCESSOR: Full URL for file
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    // 📸 Is Image?
    public function isImage()
    {
        return $this->type === 'image';
    }

    // 🎥 Is Video?
    public function isVideo()
    {
        return $this->type === 'video';
    }

    // 📦 SCOPE: Only public files
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    // ⭐ SCOPE: Get thumbnail for a product
    public function scopeThumbnail($query)
    {
        return $query->where('is_thumbnail', true)->limit(1);
    }

    // 🔍 To return minimal structure for Alpine.js
    public function toAlpine()
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'caption' => $this->caption,
            'type' => $this->type,
            'is_thumbnail' => $this->is_thumbnail,
            'is_public' => $this->is_public,
        ];
    }
}
