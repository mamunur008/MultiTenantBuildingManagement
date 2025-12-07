<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Tenant extends Model
{
    protected $fillable = ['name', 'email', 'owner_id', 'flat_id', 'phone', 'move_in_date', 'move_out_date', 'status', 'notes', 'user_id', 'created_by'];


    public function owner()
    {
        return $this->belongsTo(HouseOwner::class, 'owner_id', 'id');
    }
    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}