<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Packages extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_name',
        'package_price',
        'package_image',
        'status',
    ];

    protected $primaryKey = 'package_id';
    public function PackageItem (){
        return $this->hasMany('App\Models\PackagesItem','package_id','package_id');
    }
    public function Package (){
        return $this->hasMany('App\Models\RentalDetails','package_id','package_id');
    }
}