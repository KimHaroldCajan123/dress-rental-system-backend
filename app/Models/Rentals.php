<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rentals extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $primaryKey = 'rental_id';
    public function customer()
    {
        return $this->belongsTo('App\Models\Customer', 'customer_id');
    }

    public function details()
    {
        return $this->hasMany('App\Models\RentalDetails', 'rental_id', 'rental_id');
    }
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'id');
    }
}