<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'phone',
        'image',
        'role',
        'password',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = ['image_url'];


    public function farmer()
    {
        return $this->hasOne(Farmer::class);
    }
    public function agent()
    {
        return $this->hasOne(Agent::class);
    }
    public function storeManager()
    {
        return $this->hasOne(StoreManager::class);
    }
    public function mediumBusiness()
    {
        return $this->hasOne(MediumBusiness::class);
    }
    public function smallBusiness() {
        return $this->hasOne(SmallBusiness::class);
    }
    public function consumer() {
        return $this->hasOne(Consumer::class);
    }


    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('icons/default-user.png');
    }
    protected static function booted()
    {
        static::creating(function ($user) {
            if (empty($user->username)) {
                $base = Str::slug($user->name) . '-' . strtolower($user->role ?? 'user') . '-' .
                    ($user->phone ?? now()->format('dmy'));
                $user->username = $base;
            }
        });
    }
}
