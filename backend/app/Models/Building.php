<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $fillable = ['owner_id', 'name', 'address'];
    public function flats()
    {
        return $this->hasMany(Flat::class);
    }
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}