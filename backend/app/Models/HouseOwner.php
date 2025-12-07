<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseOwner extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'created_by'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function flats()
    {
        return $this->hasMany(Flat::class);
    }
    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }
}
