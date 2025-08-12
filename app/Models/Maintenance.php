<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'maintenances';
    protected $primaryKey = 'main_id';

    public function Rent (){
     return $this->belongsTo('App\Models\RentalDetails', 'id');
    }
}