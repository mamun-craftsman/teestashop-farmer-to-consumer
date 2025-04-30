<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use Devfaysal\BangladeshGeocode\Models\Union;

class StoreManager extends Model
{
    protected $fillable = [
        'user_id',
        'store_id',
        'division_id',
        'district_id',
        'upazila_id',
        'union_id',
        'village',
        'nid',
        'start_time',
        'end_time',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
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

}
