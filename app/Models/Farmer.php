<?php

namespace App\Models;

use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\Union;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use Illuminate\Database\Eloquent\Model;
use App\Models\Subcategory;

class Farmer extends Model
{
    protected $fillable = [
        'user_id',
        'division_id',
        'district_id',
        'upazila_id',
        'union_id',
        'village',
        'nid',
        'subcategories',
        'agent_id',
    ];
    protected $appends = ['subcategory_list'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function agent()
    {
        return $this->belongsTo(Agent::class);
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


    public function getSubcategoryListAttribute()
    {
        $ids = json_decode($this->subcategories ?? '[]', true);
        return Subcategory::whereIn('id', $ids)->get();
    }
}
