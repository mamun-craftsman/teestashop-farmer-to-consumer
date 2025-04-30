<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use Devfaysal\BangladeshGeocode\Models\Union;

class MediumBusiness extends Model
{
    protected $fillable = [
        'user_id',
        'division_id',
        'district_id',
        'upazila_id',
        'union_id',
        'address',
        'nid',
        'image',
        'trade_certificate',
        'desired_products'
    ];
    protected $appends = ['desired_products_list'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function upazila()
    {
        return $this->belongsTo(Upazila::class);
    }

    public function union()
    {
        return $this->belongsTo(Union::class);
    }

    public function getDesiredProductsListAttribute()
    {
        $ids = json_decode($this->desired_products ?? '[]', true);
        return Subcategory::whereIn('id', $ids)->get();
    }
}
