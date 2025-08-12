<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalDetails extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'rental_details';
    protected $primaryKey = 'id';
    public function Rental(){
        return $this->belongsTo('App\Models\Rentals','rental_id');
    }
    public function rentedItem(){
        return $this->belongsTo('App\Models\Items','item_id');
    }
    public function rentedPackage(){
        return $this->belongsTo('App\Models\Packages','package_id');
    }

    public function main(){
        return $this->hasMany('App\Models\Maintenance','id');
    }
    
}