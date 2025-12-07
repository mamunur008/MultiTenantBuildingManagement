<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    protected $fillable = [
        'owner_id',
        'building_id',
        'floor',
        'status',
        'tenant_id',
        'tenant_id',
        'number',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    /*
    protected $fillable = ['building_id', 'owner_id', 'number', 'floor', 'tenant_id'];
    public function building()
    {
        return $this->belongsTo(Building::class);
    }
    public function bills()
    {
        return $this->hasMany(Bill::class);
    } */
}
