<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Bill extends Model
{
    protected $fillable = ['flat_id', 'owner_id', 'bill_category_id', 'amount', 'month', 'type', 'status', 'paid_at'];
    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
    public function category()
    {
        return $this->belongsTo(BillCategory::class, 'bill_category_id');
    }
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}