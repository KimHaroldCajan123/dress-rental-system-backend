<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'image',
        'group_id',
        'rental_price',
        'available_quantity',
        'capital_price'
    ];


    protected $primaryKey = 'item_id';

    public function history() 
    {
        return $this->hasMany('App\Models\ItemHistory', 'item_id', 'item_id')
            ->orderBy('created_at', 'desc'); // Sorting by the latest records
    }
    
    public function item() 
    {
        return $this->hasMany('App\Models\RentalDetails', 'item_id', 'item_id')
            ->orderBy('created_at', 'desc'); 
    }
    public function packageItem() 
    {
        return $this->hasMany('App\Models\PackagesItem', 'item_id', 'item_id')
            ->orderBy('created_at', 'desc'); 
    }
    public function archive() 
    {
        return $this->hasOne('App\Models\Archive', 'item_id', 'item_id')
            ->orderBy('created_at', 'desc'); 
    }
    public function itemGroup() 
    {
        return $this->belongsTo('App\Models\ItemGroup', 'group_id');
    }
}