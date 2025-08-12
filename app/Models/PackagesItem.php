<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackagesItem extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    protected $table = 'packages_items';
    
    protected $fillable = [
        'package_id',
        'item_id',
        'item_qty'
    ];

    protected $primaryKey = 'packages_item_id';
    
    public function package(){
        return $this->belongsTo('App\Models\Packages','package_id');
    }
    public function item(){
        return $this->belongsTo('App\Models\Items','item_id');
    }
}